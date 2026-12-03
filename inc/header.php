<?php
$judulHalaman = $judulHalaman ?? 'Kakang Senduk Ponorogo 2026';
$flashHtml = flash();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#111b2e"><meta name="description" content="Portal informasi finalis dan pemungutan suara Kakang Senduk Ponorogo 2026.">
  <title><?= e($judulHalaman) ?> | Kakang Senduk Ponorogo</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(url('assets/css/gaya.css')) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark navbar-ks sticky-top">
 <div class="container">
  <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>"><span class="brand-mark">KS</span><span class="brand-text">KAKANG <b>SENDUK</b><small>PONOROGO · 2026</small></span></a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama" aria-label="Buka navigasi"><span class="navbar-toggler-icon"></span></button>
  <div class="collapse navbar-collapse" id="navUtama">
   <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
    <li class="nav-item"><a class="nav-link" href="<?= e(url('index.php')) ?>">Beranda</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/kontestan.php')) ?>">Finalis</a></li>
    <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/klasemen.php')) ?>">Klasemen</a></li>
    <?php if (sudah_login() && (pengguna()['role'] ?? '') === 'pemilih'): ?>
      <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/voting.php')) ?>">Voting Saya</a></li>
      <li class="nav-item"><a class="nav-link" href="<?= e(url('pages/riwayat.php')) ?>">Riwayat</a></li>
    <?php endif; ?>
    <?php if (sudah_login() && (pengguna()['role'] ?? '') === 'admin'): ?>
      <li class="nav-item"><a class="nav-link" href="<?= e(url('admin/dashboard.php')) ?>">Panel Admin</a></li>
    <?php endif; ?>
    <?php if (sudah_login()): ?>
      <li class="nav-item"><a class="nav-link" href="<?= e(url('auth/ubah-kata-sandi.php')) ?>">Ganti Kata Sandi</a></li>
      <li class="nav-item ms-lg-2"><a class="btn btn-outline-gold btn-sm rounded-pill px-3" href="<?= e(url('auth/logout.php')) ?>">Keluar</a></li>
    <?php else: ?>
      <li class="nav-item"><a class="nav-link" href="<?= e(url('auth/login.php')) ?>">Masuk</a></li>
      <li class="nav-item ms-lg-2"><a class="btn btn-gold btn-sm rounded-pill px-3" href="<?= e(url('auth/register.php')) ?>">Daftar Pemilih</a></li>
    <?php endif; ?>
   </ul>
  </div>
 </div>
</nav>
<main>
 <div class="container pt-3"> <?= $flashHtml ?? '' ?> </div>
