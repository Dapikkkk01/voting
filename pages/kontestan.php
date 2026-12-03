<?php
require_once __DIR__ . '/../inc/init.php';
$judulHalaman = 'Daftar Finalis';
$kategori = (string)($_GET['kategori'] ?? 'Semua');
$allowed = ['Semua', 'Kakang', 'Senduk'];
if (!in_array($kategori, $allowed, true)) $kategori = 'Semua';
$sql = 'SELECT * FROM kontestan WHERE ' . kondisi_finalis_2026(); $params = [];
if ($kategori !== 'Semua') { $sql .= ' AND kategori = ?'; $params[] = $kategori; }
$sql .= " ORDER BY CAST(nomor_peserta AS UNSIGNED)";
$stmt = db()->prepare($sql); $stmt->execute($params); $kontestan = $stmt->fetchAll();
require __DIR__ . '/../inc/header.php';
?>
<section class="page-heading"><div class="container"><div class="section-kicker">Kakang Senduk Ponorogo 2026</div><h1>Daftar Finalis</h1><p>20 finalis terpilih: 10 Kakang dan 10 Senduk. Nama dan nomor peserta mengikuti poster potret resmi tahun 2026. Foto ditampilkan dari sumber asli, atau dari salinan lokal setelah diunduh administrator.</p></div></section>
<section class="container py-5"><div class="row g-3 mb-4"><div class="col-6 col-md-4"><div class="stat-card"><div class="stat-number"><?= count(array_filter($kontestan, fn($x) => $x['kategori'] === 'Kakang')) ?></div><div class="small-muted">Finalis Kakang</div></div></div><div class="col-6 col-md-4"><div class="stat-card"><div class="stat-number"><?= count(array_filter($kontestan, fn($x) => $x['kategori'] === 'Senduk')) ?></div><div class="small-muted">Finalis Senduk</div></div></div><div class="col-12 col-md-4"><div class="stat-card"><div class="stat-number"><?= count($kontestan) ?>/20</div><div class="small-muted">Total finalis terdaftar</div></div></div></div><div class="filter-bar mb-4"><div class="row g-3 align-items-center"><div class="col-lg-6"><div class="input-group"><span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span><input class="form-control border-start-0" data-pencarian-finalis placeholder="Cari nama atau nomor peserta..."></div></div><div class="col-lg-6"><div class="d-flex gap-2 justify-content-lg-end flex-wrap"><?php foreach ($allowed as $a): ?><a class="btn btn-sm rounded-pill <?= $kategori === $a ? 'btn-dark' : 'btn-outline-dark' ?>" href="?kategori=<?= urlencode($a) ?>"><?= e($a) ?></a><?php endforeach; ?></div></div></div></div>
<div class="row g-4"><?php foreach ($kontestan as $k): ?><div class="col-6 col-md-4 col-xl-3" data-kartu-finalis><article class="candidate-card"><div class="candidate-photo"><img src="<?= e(foto_kontestan($k)) ?>" alt="Foto <?= e($k['nama']) ?>" loading="lazy" onerror="this.onerror=null;this.src='<?= e(url('assets/img/foto-tidak-tersedia.svg')) ?>'"><span class="candidate-no">NO. <?= e($k['nomor_peserta']) ?></span></div><div class="candidate-info"><span class="category-tag"><?= e($k['kategori']) ?></span><h3><?= e($k['nama']) ?></h3><p><?= e($k['asal_instansi'] ?: 'Finalis Kakang Senduk Ponorogo 2026') ?></p><a class="btn btn-sm btn-outline-dark rounded-pill w-100" href="<?= e(url('pages/detail-kontestan.php?id=' . $k['id'])) ?>">Lihat Detail</a></div></article></div><?php endforeach; ?></div>
<?php if (!$kontestan): ?><div class="empty-state"><i class="bi bi-person-x"></i><p>Data finalis belum tersedia.</p></div><?php endif; ?>
</section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
