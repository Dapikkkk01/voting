<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/init.php';
wajib_login();
if (pengguna()['role'] !== 'pemilih' || $_SERVER['REQUEST_METHOD'] !== 'POST') redirect('pages/voting.php');
verify_csrf();
$kontestanId = filter_input(INPUT_POST, 'kontestan_id', FILTER_VALIDATE_INT) ?: 0;
$metode = strtoupper(trim((string)($_POST['payment_method'] ?? '')));
$duitku = require __DIR__ . '/../config/duitku.php';
$expireMinutes = max(5, (int)($duitku['expiry_period'] ?? 15));
db()->exec("UPDATE payment_orders SET status='Kedaluwarsa', catatan='Waktu pembayaran telah berakhir.' WHERE status='Menunggu' AND created_at < DATE_SUB(NOW(), INTERVAL {$expireMinutes} MINUTE)");
if (empty($duitku['merchant_code']) || empty($duitku['api_key']) || str_contains($duitku['merchant_code'], 'ISI_') || str_contains($duitku['api_key'], 'ISI_')) {
    flash('danger', 'Kredensial Duitku belum diisi.'); redirect('pages/voting.php');
}
if (!array_key_exists($metode, $duitku['payment_methods'])) { flash('danger', 'Metode pembayaran tidak dikenal.'); redirect('pages/voting.php'); }
$k = ambil_kontestan($kontestanId);
if (!$k) { flash('danger', 'Finalis tidak ditemukan.'); redirect('pages/voting.php'); }
$periode = periode_aktif();
if (!$periode) { flash('warning', 'Periode voting sudah ditutup.'); redirect('pages/voting.php'); }
$userId = (int)pengguna()['id'];
$pdo = db();

// Kunci baris akun selama pemeriksaan dan pembuatan pesanan agar dua tab/perangkat
// tidak dapat membuat dua pesanan aktif untuk kategori yang sama secara bersamaan.
$pdo->beginTransaction();
$lock = $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE');
$lock->execute([$userId]);
$check = $pdo->prepare('SELECT id FROM voting WHERE user_id=? AND kategori=?');
$check->execute([$userId, $k['kategori']]);
if ($check->fetch()) {
    $pdo->rollBack(); flash('warning', 'Anda sudah memberikan suara untuk kategori ' . $k['kategori'] . '.'); redirect('pages/voting.php');
}
$pending = $pdo->prepare("SELECT id FROM payment_orders WHERE user_id=? AND kategori=? AND status='Menunggu' LIMIT 1");
$pending->execute([$userId, $k['kategori']]);
if ($pending->fetch()) {
    $pdo->rollBack(); flash('warning', 'Masih ada pembayaran yang menunggu untuk kategori ini.'); redirect('pages/riwayat.php');
}
$userQ = $pdo->prepare('SELECT nama,email,no_hp FROM users WHERE id=?');
$userQ->execute([$userId]);
$u = $userQ->fetch();
$amount = (int)$duitku['vote_price'];
$orderId = 'KS' . date('ymdHis') . strtoupper(bin2hex(random_bytes(3)));
$ins = $pdo->prepare("INSERT INTO payment_orders (merchant_order_id,user_id,kontestan_id,kategori,amount,status,payment_method) VALUES (?,?,?,?,?,'Menunggu',?)");
$ins->execute([$orderId,$userId,$kontestanId,$k['kategori'],$amount,$metode]);
$pdo->commit();

$signature = hash_hmac('sha256', $duitku['merchant_code'] . $orderId . $amount, $duitku['api_key']);
$baseUrl = rtrim((string)($GLOBALS['APP_URL'] ?? ''), '/');
if ($baseUrl === '') {
    $script = str_replace('\\','/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    $basePath = rtrim(preg_replace('~/proses$~', '', $script), '/');
    $baseUrl = (!empty($_SERVER['HTTP_HOST']) ? ((($_SERVER['HTTPS'] ?? '') === 'on') ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] : '') . $basePath;
}
$payload = [
    'merchantCode' => $duitku['merchant_code'],
    'paymentAmount' => $amount,
    'paymentMethod' => $metode,
    'merchantOrderId' => $orderId,
    'productDetails' => 'Dukungan Voting ' . $k['kategori'] . ' - ' . $k['nama'],
    'email' => $u['email'],
    'phoneNumber' => $u['no_hp'],
    'merchantUserInfo' => $u['email'],
    'customerVaName' => mb_substr($u['nama'], 0, 20),
    'callbackUrl' => $baseUrl . '/proses/callback-duitku.php',
    'returnUrl' => $baseUrl . '/pages/status-pembayaran.php?order=' . urlencode($orderId),
    'signature' => $signature,
    'expiryPeriod' => (int)$duitku['expiry_period'],
];
$endpoint = $duitku['mode'] === 'production' ? 'https://passport.duitku.com/webapi/api/merchant/v2/inquiry' : 'https://sandbox.duitku.com/webapi/api/merchant/v2/inquiry';
if (!function_exists('curl_init')) {
    $fail = $pdo->prepare("UPDATE payment_orders SET status='Gagal', catatan='Ekstensi cURL PHP belum aktif.' WHERE merchant_order_id=?");
    $fail->execute([$orderId]);
    flash('danger', 'Ekstensi cURL PHP belum aktif pada XAMPP.'); redirect('pages/voting.php');
}
$ch = curl_init($endpoint);
curl_setopt_array($ch, [CURLOPT_POST=>true, CURLOPT_POSTFIELDS=>json_encode($payload), CURLOPT_RETURNTRANSFER=>true, CURLOPT_HTTPHEADER=>['Content-Type: application/json'], CURLOPT_CONNECTTIMEOUT=>15, CURLOPT_TIMEOUT=>30]);
$response = curl_exec($ch);
$httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);
$data = is_string($response) ? json_decode($response, true) : null;
if ($httpCode !== 200 || !is_array($data) || ($data['statusCode'] ?? '') !== '00' || empty($data['paymentUrl'])) {
    $msg = is_array($data) ? (string)($data['statusMessage'] ?? 'Permintaan pembayaran ditolak Duitku.') : 'Tidak dapat terhubung ke Duitku: ' . $curlError;
    $fail = $pdo->prepare("UPDATE payment_orders SET status='Gagal', catatan=? WHERE merchant_order_id=?");
    $fail->execute([mb_substr($msg,0,250),$orderId]);
    flash('danger', 'Pembayaran tidak berhasil dibuat. ' . $msg); redirect('pages/voting.php');
}
$upd = $pdo->prepare('UPDATE payment_orders SET duitku_reference=?, payment_url=?, response_json=? WHERE merchant_order_id=?');
$upd->execute([$data['reference'] ?? null,$data['paymentUrl'],json_encode($data, JSON_UNESCAPED_SLASHES),$orderId]);
header('Location: ' . $data['paymentUrl']); exit;
