<?php
require_once __DIR__ . '/../inc/init.php';
wajib_login();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $lama = (string)($_POST['kata_sandi_lama'] ?? '');
    $baru = (string)($_POST['kata_sandi_baru'] ?? '');
    $ulang = (string)($_POST['ulangi_kata_sandi'] ?? '');
    $s = db()->prepare('SELECT password FROM users WHERE id=?');
    $s->execute([pengguna()['id']]);
    $hash = (string)$s->fetchColumn();
    if (!password_verify($lama, $hash)) $error = 'Kata sandi saat ini tidak sesuai.';
    elseif (strlen($baru) < 10) $error = 'Kata sandi baru minimal 10 karakter.';
    elseif ($baru !== $ulang) $error = 'Ulangan kata sandi baru tidak sama.';
    else {
        $up = db()->prepare('UPDATE users SET password=? WHERE id=?');
        $up->execute([password_hash($baru, PASSWORD_DEFAULT), pengguna()['id']]);
        flash('success', 'Kata sandi berhasil diperbarui.');
        redirect(pengguna()['role'] === 'admin' ? 'admin/dashboard.php' : 'index.php');
    }
}
$judulHalaman = 'Ganti Kata Sandi';
require __DIR__ . '/../inc/header.php';
?>
<section class="auth-wrap"><div class="auth-card"><div class="section-kicker">Keamanan akun</div><h1>Ganti Kata Sandi</h1><p class="text-muted">Gunakan kata sandi kuat yang tidak digunakan pada akun lain.</p><?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?><form method="post"><?= csrf_field() ?><div class="mb-3"><label class="form-label">Kata sandi saat ini</label><input class="form-control" type="password" name="kata_sandi_lama" required></div><div class="mb-3"><label class="form-label">Kata sandi baru</label><input class="form-control" type="password" name="kata_sandi_baru" minlength="10" required></div><div class="mb-4"><label class="form-label">Ulangi kata sandi baru</label><input class="form-control" type="password" name="ulangi_kata_sandi" minlength="10" required></div><button class="btn btn-gold rounded-pill w-100 py-3">Simpan Kata Sandi</button></form></div></section>
<?php require __DIR__ . '/../inc/footer.php'; ?>
