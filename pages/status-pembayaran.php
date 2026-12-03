<?php
require_once __DIR__ . '/../inc/init.php';
wajib_login();
$orderId = trim((string)($_GET['order'] ?? ''));
$s = db()->prepare('SELECT p.*,k.nama AS nama_kontestan,k.nomor_peserta FROM payment_orders p JOIN kontestan k ON k.id=p.kontestan_id WHERE p.merchant_order_id=? AND p.user_id=?');
$s->execute([$orderId,pengguna()['id']]); $p = $s->fetch();
if (!$p) { http_response_code(404); exit('Transaksi tidak ditemukan.'); }
$judulHalaman = 'Status Pembayaran'; require __DIR__ . '/../inc/header.php';
?>
<section class="auth-wrap"><div class="auth-card text-center"><div class="section-kicker">Status transaksi</div><div class="display-4 my-3 <?= $p['status']==='Berhasil'?'text-success':($p['status']==='Gagal'?'text-danger':'text-warning') ?>"><i class="bi <?= $p['status']==='Berhasil'?'bi-check-circle-fill':($p['status']==='Gagal'?'bi-x-circle-fill':'bi-hourglass-split') ?>"></i></div><h1 class="mb-2"><?= e($p['status']) ?></h1><p class="text-muted">Nomor transaksi: <strong><?= e($p['merchant_order_id']) ?></strong></p><div class="payment-summary text-start my-4"><div class="d-flex justify-content-between mb-2"><span>Finalis</span><strong><?= e($p['nama_kontestan']) ?></strong></div><div class="d-flex justify-content-between mb-2"><span>Kategori</span><strong><?= e($p['kategori']) ?></strong></div><div class="d-flex justify-content-between mb-2"><span>Nominal</span><strong><?= rupiah((int)$p['amount']) ?></strong></div><div class="d-flex justify-content-between"><span>Metode</span><strong><?= e($p['payment_method']) ?></strong></div></div><p class="small text-muted">Status diperbarui melalui notifikasi server Duitku. Hasil pengalihan halaman tidak digunakan sebagai bukti pembayaran.</p><div class="d-flex gap-2"><a class="btn btn-outline-dark rounded-pill flex-fill" href="<?= e(url('pages/riwayat.php')) ?>">Riwayat</a><a class="btn btn-gold rounded-pill flex-fill" href="<?= e(url('pages/voting.php')) ?>">Voting Saya</a></div></div></section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
