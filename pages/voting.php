<?php
require_once __DIR__ . '/../inc/init.php';
wajib_login();
if (pengguna()['role'] !== 'pemilih') redirect('admin/dashboard.php');
$judulHalaman = 'Voting Finalis';
$periode = periode_aktif();
$du = require __DIR__ . '/../config/duitku.php';
$expireMinutes = max(5, (int)($du['expiry_period'] ?? 15));
db()->exec("UPDATE payment_orders SET status='Kedaluwarsa', catatan='Waktu pembayaran telah berakhir.' WHERE status='Menunggu' AND created_at < DATE_SUB(NOW(), INTERVAL {$expireMinutes} MINUTE)");
$voteStmt = db()->prepare('SELECT kategori,kontestan_id,created_at FROM voting WHERE user_id=?');
$voteStmt->execute([pengguna()['id']]);
$suaraSaya = [];
foreach ($voteStmt->fetchAll() as $v) $suaraSaya[$v['kategori']] = $v;
$pendingStmt = db()->prepare("SELECT kategori,merchant_order_id FROM payment_orders WHERE user_id=? AND status='Menunggu' ORDER BY id DESC");
$pendingStmt->execute([pengguna()['id']]);
$pending = [];
foreach ($pendingStmt->fetchAll() as $p) $pending[$p['kategori']] = $p;
$kontestan = db()->query("SELECT * FROM kontestan WHERE " . kondisi_finalis_2026() . " ORDER BY CAST(nomor_peserta AS UNSIGNED)")->fetchAll();
require __DIR__ . '/../inc/header.php';
?>
<section class="page-heading"><div class="container"><div class="section-kicker">Partisipasi pemilih</div><h1>Voting Finalis</h1><p>Pilih satu finalis Kakang dan satu finalis Senduk.</p></div></section>
<section class="container py-5">
<div class="notice-strip mb-4"><strong>Aturan voting:</strong> satu akun hanya dapat memberikan satu suara untuk kategori Kakang dan satu suara untuk kategori Senduk. Suara akan dicatat setelah pembayaran Duitku berhasil diverifikasi.</div>
<?php if (!$periode): ?>
 <div class="surface-card text-center py-5"><i class="bi bi-calendar2-x display-5 text-secondary"></i><h3 class="section-title fs-3 mt-3">Periode voting sedang ditutup</h3><p class="text-muted">Administrator belum mengaktifkan periode yang berlaku. Anda tetap dapat melihat profil finalis dan klasemen.</p><a class="btn btn-outline-dark rounded-pill" href="<?= e(url('pages/kontestan.php')) ?>">Jelajahi Finalis</a></div>
<?php else: ?>
 <div class="row g-4">
  <?php foreach (['Kakang','Senduk'] as $kat): ?>
   <div class="col-lg-6">
    <form method="post" action="<?= e(url('proses/buat-pembayaran.php')) ?>" class="surface-card h-100">
     <?= csrf_field() ?>
     <div class="d-flex justify-content-between align-items-center mb-3"><div><div class="section-kicker">Kategori dukungan</div><h3 class="section-title fs-3 mb-0"><?= e($kat) ?></h3></div>
      <?php if (isset($suaraSaya[$kat])): ?><span class="badge-status badge-berhasil">Sudah memilih</span><?php elseif (isset($pending[$kat])): ?><span class="badge-status badge-menunggu">Menunggu</span><?php else: ?><span class="badge-status badge-aktif">Belum memilih</span><?php endif; ?>
     </div>
     <?php if (isset($suaraSaya[$kat])): ?>
      <div class="alert alert-success small mb-0">Suara kategori ini sudah tercatat. Pilihan tidak dapat diubah atau dihapus.</div>
     <?php elseif (isset($pending[$kat])): ?>
      <div class="alert alert-warning small">Anda memiliki transaksi yang belum selesai. Selesaikan atau periksa transaksi tersebut melalui riwayat.</div><a class="btn btn-outline-dark rounded-pill w-100" href="<?= e(url('pages/riwayat.php')) ?>">Lihat Riwayat Transaksi</a>
     <?php else: ?>
      <?php foreach ($kontestan as $k): if ($k['kategori'] !== $kat) continue; ?>
       <label class="vote-choice mb-2"><input type="radio" name="kontestan_id" value="<?= (int)$k['id'] ?>" required><img src="<?= e(foto_kontestan($k)) ?>" alt="Foto <?= e($k['nama']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= e(url('assets/img/foto-tidak-tersedia.svg')) ?>'"><span class="flex-grow-1"><h6><?= e($k['nama']) ?></h6><small>No. <?= e($k['nomor_peserta']) ?> · <?= e($k['kategori']) ?></small></span></label>
      <?php endforeach; ?>
      <label class="form-label fw-bold mt-3">Metode pembayaran Duitku</label>
      <select class="form-select mb-3" name="payment_method" required><?php foreach ($du['payment_methods'] as $kode=>$nama): ?><option value="<?= e($kode) ?>"><?= e($nama) ?></option><?php endforeach; ?></select>
      <div class="payment-summary d-flex justify-content-between align-items-center mb-3"><div><div class="small-muted">Biaya satu suara</div><strong class="fs-4"><?= rupiah((int)$du['vote_price']) ?></strong></div><span class="badge text-bg-light">1 suara</span></div>
      <button class="btn btn-gold rounded-pill w-100 py-3" type="submit" <?= (!$du['merchant_code'] || !$du['api_key']) ? 'disabled' : '' ?>>Lanjutkan Pembayaran <i class="bi bi-arrow-right ms-2"></i></button>
      <?php if (!$du['merchant_code'] || !$du['api_key']): ?><p class="text-danger small mt-2 mb-0">Pembayaran belum dikonfigurasi. Administrator perlu mengisi kredensial Duitku terlebih dahulu.</p><?php endif; ?>
     <?php endif; ?>
    </form>
   </div>
  <?php endforeach; ?>
 </div>
 <div class="surface-card mt-4"><div class="small-muted">Periode berlangsung</div><strong><?= e($periode['nama_periode']) ?></strong><div class="small-muted mt-1">Mulai <?= e(date('d M Y H:i', strtotime($periode['tanggal_mulai']))) ?> WIB · Selesai <?= e(date('d M Y H:i', strtotime($periode['tanggal_selesai']))) ?> WIB</div></div>
<?php endif; ?>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
