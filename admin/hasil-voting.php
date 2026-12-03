<?php
require_once __DIR__ . '/../inc/init.php'; wajib_admin();
$judulHalaman='Hasil Voting';
$data=db()->query("SELECT k.*,COUNT(v.id) AS total_suara FROM kontestan k LEFT JOIN voting v ON v.kontestan_id=k.id WHERE " . kondisi_finalis_2026('k') . " GROUP BY k.id ORDER BY FIELD(k.kategori,'Kakang','Senduk'),total_suara DESC,k.nomor_peserta")->fetchAll();
if(isset($_GET['unduh'])&&$_GET['unduh']==='csv'){
 header('Content-Type: text/csv; charset=utf-8');header('Content-Disposition: attachment; filename=hasil-voting-kakang-senduk.csv');$out=fopen('php://output','w');fwrite($out,"\xEF\xBB\xBF");fputcsv($out,['Kategori','Peringkat','Nomor Peserta','Nama Finalis','Jumlah Suara']);$ranks=['Kakang'=>0,'Senduk'=>0];foreach($data as $k){$ranks[$k['kategori']]++;fputcsv($out,[$k['kategori'],$ranks[$k['kategori']],$k['nomor_peserta'],$k['nama'],$k['total_suara']]);}fclose($out);exit;
}
require __DIR__ . '/../inc/header.php';
?>
<section class="container py-5"><div class="row g-4"><div class="col-lg-3"><?php require __DIR__ . '/_sidebar.php'; ?></div><div class="col-lg-9"><div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4"><h1 class="admin-content-title mb-0">Hasil Voting</h1><a class="btn btn-gold rounded-pill" href="?unduh=csv"><i class="bi bi-download me-1"></i> Unduh CSV</a></div><div class="surface-card"><div class="table-responsive"><table class="table align-middle"><thead><tr><th>Kategori</th><th>Peringkat</th><th>Finalis</th><th>Jumlah Suara</th></tr></thead><tbody><?php $ranks=['Kakang'=>0,'Senduk'=>0];foreach($data as $k):$ranks[$k['kategori']]++; ?><tr><td><?= e($k['kategori']) ?></td><td><span class="leader-rank"><?= $ranks[$k['kategori']] ?></span></td><td><?= e($k['nama']) ?><div class="small-muted">Nomor <?= e($k['nomor_peserta']) ?></div></td><td class="fw-bold"><?= (int)$k['total_suara'] ?></td></tr><?php endforeach; ?></tbody></table></div></div></div></div></section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
