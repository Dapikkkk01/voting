<?php
declare(strict_types=1);
require_once __DIR__ . '/../inc/init.php';
$duitku = require __DIR__ . '/../config/duitku.php';
function callback_gagal(int $kode, string $pesan): never { http_response_code($kode); echo $pesan; exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') callback_gagal(405, 'Metode tidak diizinkan');
$merchantCode = (string)($_POST['merchantCode'] ?? '');
$amount = (string)($_POST['amount'] ?? '');
$orderId = (string)($_POST['merchantOrderId'] ?? '');
$resultCode = (string)($_POST['resultCode'] ?? '');
$signature = (string)($_POST['signature'] ?? '');
if (!$merchantCode || !$amount || !$orderId || !$signature) callback_gagal(400, 'Parameter wajib tidak lengkap');
if (!hash_equals((string)$duitku['merchant_code'], $merchantCode)) callback_gagal(403, 'Kode merchant tidak sesuai');
$expected = hash_hmac('sha256', $merchantCode . $amount . $orderId, (string)$duitku['api_key']);
if (!hash_equals($expected, $signature)) callback_gagal(403, 'Tanda tangan tidak valid');
$pdo = db();
try {
    $pdo->beginTransaction();
    $s = $pdo->prepare('SELECT * FROM payment_orders WHERE merchant_order_id=? FOR UPDATE'); $s->execute([$orderId]); $order = $s->fetch();
    if (!$order) { $pdo->rollBack(); callback_gagal(404, 'Transaksi tidak ditemukan'); }
    if ((int)$order['amount'] !== (int)$amount) { $pdo->rollBack(); callback_gagal(400, 'Nominal transaksi tidak sesuai'); }
    // Callback berulang aman: transaksi yang telah diproses tidak dicatat dua kali.
    if ($order['status'] === 'Berhasil') { $pdo->commit(); echo 'SUCCESS'; exit; }
    if ($resultCode === '00') {
        $cek = $pdo->prepare('SELECT id FROM voting WHERE user_id=? AND kategori=?'); $cek->execute([$order['user_id'],$order['kategori']]);
        if ($cek->fetch()) {
            $up = $pdo->prepare("UPDATE payment_orders SET status='Gagal', catatan='Suara kategori ini sudah tercatat sebelumnya.' WHERE id=?"); $up->execute([$order['id']]);
            $pdo->commit(); echo 'SUCCESS'; exit;
        }
        $vote = $pdo->prepare('INSERT INTO voting (user_id,kontestan_id,kategori,payment_order_id) VALUES (?,?,?,?)');
        $vote->execute([$order['user_id'],$order['kontestan_id'],$order['kategori'],$order['id']]);
        $up = $pdo->prepare("UPDATE payment_orders SET status='Berhasil', duitku_reference=COALESCE(?,duitku_reference), paid_at=NOW(), catatan=NULL WHERE id=?");
        $up->execute([$_POST['reference'] ?? null,$order['id']]);
    } elseif (in_array($resultCode, ['01','02'], true)) {
        $up = $pdo->prepare("UPDATE payment_orders SET status='Gagal', catatan='Pembayaran gagal atau dibatalkan.' WHERE id=? AND status='Menunggu'"); $up->execute([$order['id']]);
    }
    $pdo->commit(); echo 'SUCCESS';
} catch (Throwable $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Callback Duitku gagal: ' . $e->getMessage());
    callback_gagal(500, 'Gagal memproses notifikasi');
}
