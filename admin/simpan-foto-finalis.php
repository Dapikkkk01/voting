<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/init.php';
wajib_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/kontestan.php');
verify_csrf();

if (!function_exists('curl_init')) {
    flash('danger', 'Ekstensi cURL belum aktif. Buka php.ini XAMPP, aktifkan extension=curl, simpan, lalu mulai ulang Apache.');
    redirect('admin/kontestan.php');
}

$rows = db()->query("SELECT id,nomor_peserta,nama,foto_url FROM kontestan WHERE nomor_peserta IN ('01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19','20') ORDER BY CAST(nomor_peserta AS UNSIGNED)")->fetchAll();
$berhasil = 0;
$gagal = [];
$folder = __DIR__ . '/../uploads/';
if (!is_dir($folder) && !mkdir($folder, 0755, true) && !is_dir($folder)) {
    flash('danger', 'Folder uploads tidak dapat dibuat. Periksa izin folder proyek.');
    redirect('admin/kontestan.php');
}
if (!is_writable($folder)) {
    flash('danger', 'Folder uploads tidak dapat ditulis. Periksa izin folder uploads.');
    redirect('admin/kontestan.php');
}

foreach ($rows as $row) {
    $fotoUrl = (string)($row['foto_url'] ?? '');
    $host = strtolower((string)parse_url($fotoUrl, PHP_URL_HOST));
    if (!in_array($host, ['votepoly.com', 'www.votepoly.com'], true)) {
        $gagal[] = $row['nomor_peserta'] . ' ' . $row['nama'] . ': alamat sumber tidak valid';
        continue;
    }

    $daftarUrl = [$fotoUrl];
    // Jika alamat CDN transformasi gagal, coba alamat berkas asli yang ditanam pada URL transformasi.
    if (preg_match('~(https://storage\.votepoly\.com/[^\s]+)$~', $fotoUrl, $cocok)) {
        $daftarUrl[] = $cocok[1];
    }
    $bytes = false; $http = 0; $finalHost = ''; $error = '';
    foreach (array_unique($daftarUrl) as $urlCoba) {
    $ch = curl_init($urlCoba);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_MAXREDIRS => 5,
        CURLOPT_CONNECTTIMEOUT => 15,
        CURLOPT_TIMEOUT => 35,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (compatible; KakangSendukEducationProject/1.1)',
        CURLOPT_HTTPHEADER => [
            'Accept: image/avif,image/webp,image/apng,image/svg+xml,image/*,*/*;q=0.8',
            'Referer: https://votepoly.com/',
        ],
    ]);
    $bytes = curl_exec($ch);
    $error = curl_error($ch);
    $http = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $finalHost = strtolower((string)parse_url((string)curl_getinfo($ch, CURLINFO_EFFECTIVE_URL), PHP_URL_HOST));
    curl_close($ch);
    if (is_string($bytes) && $http === 200 && strlen($bytes) >= 1000 && strlen($bytes) <= 8 * 1024 * 1024 && in_array($finalHost, ['votepoly.com', 'www.votepoly.com', 'storage.votepoly.com'], true)) {
        break;
    }
    $bytes = false;
    }

    if (!is_string($bytes) || $http !== 200 || strlen($bytes) < 1000 || strlen($bytes) > 8 * 1024 * 1024 || !in_array($finalHost, ['votepoly.com', 'www.votepoly.com', 'storage.votepoly.com'], true)) {
        $gagal[] = $row['nomor_peserta'] . ' ' . $row['nama'] . ': gagal mengunduh (HTTP ' . $http . ($error ? ', ' . $error : '') . ')';
        continue;
    }

    $info = @getimagesizefromstring($bytes);
    if (!$info || !in_array($info['mime'] ?? '', ['image/jpeg', 'image/png', 'image/webp'], true)) {
        $gagal[] = $row['nomor_peserta'] . ' ' . $row['nama'] . ': respons bukan berkas foto yang valid';
        continue;
    }
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$info['mime']];
    $file = 'finalis_2026_' . str_pad((string)(int)$row['nomor_peserta'], 2, '0', STR_PAD_LEFT) . '.' . $ext;
    if (file_put_contents($folder . $file, $bytes, LOCK_EX) === false) {
        $gagal[] = $row['nomor_peserta'] . ' ' . $row['nama'] . ': gagal menyimpan ke folder uploads';
        continue;
    }
    $up = db()->prepare('UPDATE kontestan SET foto_file=? WHERE id=?');
    $up->execute([$file, $row['id']]);
    $berhasil++;
}

if ($berhasil === 20 && !$gagal) {
    flash('success', 'Berhasil menyimpan seluruh 20 potret finalis 2026 ke folder uploads. Foto sekarang ditampilkan dari komputer/server lokal.');
} elseif ($berhasil > 0) {
    $detail = implode('; ', array_slice($gagal, 0, 4));
    flash('warning', "Foto berhasil disimpan: {$berhasil}/20. Gagal: " . count($gagal) . '. ' . $detail . (count($gagal) > 4 ? '; dan lainnya.' : ''));
} else {
    $detail = implode('; ', array_slice($gagal, 0, 4));
    flash('danger', 'Belum ada foto yang berhasil disimpan. Periksa koneksi internet Apache/cURL dan izin folder uploads. ' . $detail);
}
redirect('admin/kontestan.php');
