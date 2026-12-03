<?php
require_once __DIR__ . '/../inc/init.php';
if (sudah_login()) redirect((pengguna()['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $email = strtolower(trim((string)($_POST['email'] ?? ''))); $password = (string)($_POST['password'] ?? '');
    $s = db()->prepare('SELECT id,nama,email,password,role,status FROM users WHERE email=? LIMIT 1'); $s->execute([$email]); $u = $s->fetch();
    if (!$u || !password_verify($password, $u['password'])) $error = 'Alamat surel atau kata sandi salah.';
    elseif ($u['status'] !== 'Aktif') $error = 'Akun Anda dinonaktifkan. Hubungi administrator.';
    else { session_regenerate_id(true); $_SESSION['pengguna'] = ['id'=>(int)$u['id'],'nama'=>$u['nama'],'email'=>$u['email'],'role'=>$u['role']]; flash('success', 'Selamat datang, ' . $u['nama'] . '.'); redirect($u['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php'); }
}
$judulHalaman = 'Masuk'; require __DIR__ . '/../inc/header.php';
?>
<section class="auth-wrap"><div class="auth-card"><div class="section-kicker">Selamat datang kembali</div><h1>Masuk ke akun</h1><p class="text-muted">Gunakan akun pemilih atau administrator.</p><?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Alamat surel</label><input class="form-control" type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" required></div><div class="mb-4"><label class="form-label">Kata sandi</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-gold w-100 rounded-pill py-3">Masuk</button></form><p class="text-center small text-muted mt-4 mb-0">Belum memiliki akun? <a class="fw-bold" href="<?= e(url('auth/register.php')) ?>">Daftar pemilih</a></p></div></section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
