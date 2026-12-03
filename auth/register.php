<?php
require_once __DIR__ . '/../inc/init.php';
if (sudah_login()) redirect('index.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim((string)($_POST['nama'] ?? '')); $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $noHp = trim((string)($_POST['no_hp'] ?? '')); $password = (string)($_POST['password'] ?? ''); $konfirmasi = (string)($_POST['konfirmasi'] ?? '');
    if ($nama === '' || mb_strlen($nama) < 3) $errors[] = 'Nama lengkap minimal 3 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Alamat surel tidak valid.';
    if ($noHp === '' || !preg_match('/^[0-9+() .-]{8,20}$/', $noHp)) $errors[] = 'Nomor HP tidak valid.';
    if (strlen($password) < 8) $errors[] = 'Kata sandi minimal 8 karakter.';
    if ($password !== $konfirmasi) $errors[] = 'Konfirmasi kata sandi tidak sama.';
    $cek = db()->prepare('SELECT id FROM users WHERE email = ?'); $cek->execute([$email]);
    if ($cek->fetch()) $errors[] = 'Alamat surel sudah digunakan.';
    if (!$errors) {
        $s = db()->prepare("INSERT INTO users (nama,email,no_hp,password,role) VALUES (?,?,?,?, 'pemilih')");
        $s->execute([$nama,$email,$noHp,password_hash($password, PASSWORD_DEFAULT)]);
        flash('success', 'Pendaftaran berhasil. Silakan masuk menggunakan akun Anda.'); redirect('auth/login.php');
    }
}
$judulHalaman = 'Pendaftaran Pemilih'; require __DIR__ . '/../inc/header.php';
?>
<section class="auth-wrap"><div class="auth-card"><div class="section-kicker">Buat akun baru</div><h1>Daftar sebagai pemilih</h1><p class="text-muted">Isi data diri untuk mengakses fitur voting.</p><?php foreach ($errors as $err): ?><div class="alert alert-danger py-2 small"><?= e($err) ?></div><?php endforeach; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Nama lengkap</label><input class="form-control" name="nama" value="<?= e($_POST['nama'] ?? '') ?>" required maxlength="100"></div><div class="mb-3"><label class="form-label">Alamat surel</label><input class="form-control" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div><div class="mb-3"><label class="form-label">Nomor HP</label><input class="form-control" name="no_hp" value="<?= e($_POST['no_hp'] ?? '') ?>" required></div><div class="mb-3"><label class="form-label">Kata sandi</label><input class="form-control" type="password" name="password" minlength="8" required></div><div class="mb-4"><label class="form-label">Ulangi kata sandi</label><input class="form-control" type="password" name="konfirmasi" minlength="8" required></div><button class="btn btn-gold w-100 rounded-pill py-3">Buat Akun</button></form><p class="text-center small text-muted mt-4 mb-0">Sudah memiliki akun? <a class="fw-bold" href="<?= e(url('auth/login.php')) ?>">Masuk</a></p></div></section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
