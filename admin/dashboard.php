<?php
require_once __DIR__ . '/../inc/init.php'; wajib_admin();
$judulHalaman='Dashboard Administrator';
$stats=[
 'finalis'=>(int)db()->query('SELECT COUNT(*) FROM kontestan WHERE ' . kondisi_finalis_2026())->fetchColumn(),
 'pemilih'=>(int)db()->query("SELECT COUNT(*) FROM users WHERE role='pemilih'")->fetchColumn(),
 'kakang'=>(int)db()->query("SELECT COUNT(*) FROM voting WHERE kategori='Kakang'")->fetchColumn(),
 'senduk'=>(int)db()->query("SELECT COUNT(*) FROM voting WHERE kategori='Senduk'")->fetchColumn(),
 'transaksi'=>(int)db()->query("SELECT COUNT(*) FROM payment_orders WHERE status='Berhasil'")->fetchColumn(),
 'menunggu'=>(int)db()->query("SELECT COUNT(*) FROM payment_orders WHERE status='Menunggu'")->fetchColumn(),
 'pendapatan'=>(int)db()->query("SELECT COALESCE(SUM(amount),0) FROM payment_orders WHERE status='Berhasil'")->fetchColumn(),
];
$periodeAktif=periode_aktif();
$baru=db()->query('SELECT p.*,u.nama AS nama_pemilih,k.nama AS nama_kontestan FROM payment_orders p JOIN users u ON u.id=p.user_id JOIN kontestan k ON k.id=p.kontestan_id ORDER BY p.id DESC LIMIT 6')->fetchAll();
$chartRows=db()->query("SELECT k.nama,k.nomor_peserta,k.kategori,COUNT(v.id) AS total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id WHERE " . kondisi_finalis_2026('k') . " GROUP BY k.id ORDER BY CAST(k.nomor_peserta AS UNSIGNED)")->fetchAll();
$labels=[];$kakangData=[];$sendukData=[];
foreach($chartRows as $r){$labels[]=$r['nomor_peserta'].' · '.$r['nama'];$kakangData[]=$r['kategori']==='Kakang'?(int)$r['total_suara']:0;$sendukData[]=$r['kategori']==='Senduk'?(int)$r['total_suara']:0;}
require __DIR__ . '/../inc/header.php';
?>
<section class="container py-5"><div class="row g-4"><div class="col-lg-3"><?php require __DIR__ . '/_sidebar.php'; ?></div><div class="col-lg-9">
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><div class="section-kicker">Pusat kendali</div><h1 class="admin-content-title mb-1">Dashboard Administrator</h1><p class="text-muted mb-0">Selamat datang, <?= e(pengguna()['nama']) ?>.</p></div><span class="badge-status <?= $periodeAktif?'badge-aktif':'badge-nonaktif' ?>">Periode <?= $periodeAktif?'Aktif':'Nonaktif' ?></span></div>
<div class="notice-strip mb-4"><i class="bi bi-info-circle me-2"></i>Pastikan alamat situs pada konfigurasi Duitku menggunakan URL publik HTTPS agar notifikasi pembayaran dapat diterima server.</div>
<div class="row g-3 mb-4">
<?php foreach ([['Total Finalis',$stats['finalis'],'bi-person-badge'],['Akun Pemilih',$stats['pemilih'],'bi-people'],['Suara Kakang',$stats['kakang'],'bi-person-standing'],['Suara Senduk',$stats['senduk'],'bi-person-standing-dress'],['Pembayaran Berhasil',$stats['transaksi'],'bi-credit-card'],['Pembayaran Menunggu',$stats['menunggu'],'bi-hourglass-split']] as $x): ?>
 <div class="col-6 col-xl-4"><div class="stat-card h-100"><div class="stat-icon mb-3"><i class="bi <?= e($x[2]) ?>"></i></div><div class="stat-number"><?= (int)$x[1] ?></div><div class="small-muted"><?= e($x[0]) ?></div></div></div>
<?php endforeach; ?>
</div>
<div class="row g-3 mb-4"><div class="col-md-6"><div class="surface-card h-100"><div class="small-muted">Total pendapatan pembayaran berhasil</div><div class="stat-number"><?= rupiah($stats['pendapatan']) ?></div><div class="small-muted mt-2">Berdasarkan nominal transaksi dengan status berhasil.</div></div></div><div class="col-md-6"><div class="surface-card h-100"><div class="small-muted">Status periode saat ini</div><div class="stat-number fs-3"><?= $periodeAktif?'Aktif':'Nonaktif' ?></div><div class="small-muted mt-2"><?= $periodeAktif ? e($periodeAktif['nama_periode']) : 'Belum ada periode yang sedang berlangsung.' ?></div><a class="small fw-bold d-inline-block mt-2" href="<?= e(url('admin/periode.php')) ?>">Atur periode voting</a></div></div></div>
<div class="surface-card mb-4"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3"><div><div class="section-kicker">Statistik suara</div><h4 class="fw-bold mb-0">Grafik Perolehan Suara Finalis</h4></div><a class="small fw-bold" href="<?= e(url('admin/hasil-voting.php')) ?>">Lihat hasil lengkap</a></div><canvas id="grafikSuara" height="115"></canvas><?php if($stats['kakang']+$stats['senduk']===0): ?><p class="small-muted text-center mt-3 mb-0">Belum ada suara berhasil yang masuk.</p><?php endif; ?></div>
<div class="surface-card"><div class="d-flex justify-content-between align-items-center mb-3"><h4 class="fw-bold mb-0">Transaksi terbaru</h4><a class="small fw-bold" href="<?= e(url('admin/transaksi.php')) ?>">Lihat semua</a></div><div class="table-responsive"><table class="table"><thead><tr><th>Pemilih</th><th>Finalis</th><th>Nominal</th><th>Status</th></tr></thead><tbody><?php foreach($baru as $p): ?><tr><td><?= e($p['nama_pemilih']) ?></td><td><?= e($p['nama_kontestan']) ?></td><td><?= rupiah((int)$p['amount']) ?></td><td><span class="badge-status <?= $p['status']==='Berhasil'?'badge-berhasil':($p['status']==='Menunggu'?'badge-menunggu':'badge-gagal') ?>"><?= e($p['status']) ?></span></td></tr><?php endforeach; ?><?php if(!$baru): ?><tr><td colspan="4" class="text-center text-muted py-4">Belum ada transaksi.</td></tr><?php endif; ?></tbody></table></div></div>
</div></div></section>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
const grafik = document.getElementById('grafikSuara');
if (grafik) new Chart(grafik, {
 type: 'bar',
 data: { labels: <?= json_encode($labels, JSON_UNESCAPED_UNICODE) ?>, datasets: [
  { label: 'Kakang', data: <?= json_encode($kakangData) ?>, backgroundColor: '#caa35a', borderRadius: 5 },
  { label: 'Senduk', data: <?= json_encode($sendukData) ?>, backgroundColor: '#263d5c', borderRadius: 5 }
 ]},
 options: { indexAxis: 'y', responsive: true, plugins: { legend: { position: 'bottom' } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } } }
});
</script>
<?php require __DIR__ . '/../inc/footer.php'; ?>
