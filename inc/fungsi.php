<?php
declare(strict_types=1);

function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function rupiah(int|float|string $nilai): string { return 'Rp ' . number_format((float)$nilai, 0, ',', '.'); }
function url(string $path = ''): string {
    $base = rtrim((string)($GLOBALS['APP_URL'] ?? ''), '/');
    if ($base === '') {
        $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
        $root = preg_replace('~/((admin|auth|pages|proses)(/.*)?)$~', '', $dir);
        $base = rtrim(($root === '/' ? '' : $root), '/');
    }
    return $base . '/' . ltrim($path, '/');
}
function redirect(string $path): never { header('Location: ' . url($path)); exit; }
function flash(string $jenis = 'info', ?string $pesan = null): ?string {
    if ($pesan !== null) { $_SESSION['flash'] = ['jenis' => $jenis, 'pesan' => $pesan]; return null; }
    if (!isset($_SESSION['flash'])) return null;
    $data = $_SESSION['flash']; unset($_SESSION['flash']);
    return '<div class="alert alert-' . e($data['jenis']) . ' alert-dismissible fade show" role="alert">' . e($data['pesan']) . '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>';
}
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">'; }
function verify_csrf(): void {
    $token = (string)($_POST['csrf_token'] ?? '');
    if (!hash_equals(csrf_token(), $token)) { http_response_code(419); exit('Permintaan tidak valid. Muat ulang halaman dan coba kembali.'); }
}
function pengguna(): ?array { return $_SESSION['pengguna'] ?? null; }
function sudah_login(): bool { return pengguna() !== null; }
function wajib_login(): void { if (!sudah_login()) { flash('warning', 'Silakan masuk terlebih dahulu.'); redirect('auth/login.php'); } }
function wajib_admin(): void {
    wajib_login();
    if ((pengguna()['role'] ?? '') !== 'admin') { http_response_code(403); exit('Anda tidak memiliki hak akses ke halaman ini.'); }
}
function periode_aktif(): ?array {
    $q = db()->query("SELECT * FROM periode_voting WHERE status = 'Aktif' AND NOW() BETWEEN tanggal_mulai AND tanggal_selesai ORDER BY id DESC LIMIT 1");
    return $q->fetch() ?: null;
}
function kategori_valid(string $kategori): bool { return in_array($kategori, ['Kakang', 'Senduk'], true); }
function kondisi_finalis_2026(string $alias = ''): string {
    // Daftar nomor resmi 20 finalis (10 Kakang dan 10 Senduk).
    $kolom = $alias !== '' ? $alias . '.nomor_peserta' : 'nomor_peserta';
    return $kolom . " IN ('01','02','03','04','05','06','07','08','09','10','11','12','13','14','15','16','17','18','19','20')";
}
function foto_kontestan(array $k): string {
    // Gunakan salinan lokal hanya jika berkas benar-benar ada dan tidak kosong.
    if (!empty($k['foto_file'])) {
        $namaFile = basename((string)$k['foto_file']);
        $lokasiFile = dirname(__DIR__) . '/uploads/' . $namaFile;
        if (is_file($lokasiFile) && filesize($lokasiFile) > 0) {
            return url('uploads/' . rawurlencode($namaFile));
        }
    }
    // Fallback ke potret asli dari sumber penyelenggara jika berkas lokal belum tersedia.
    if (!empty($k['foto_url'])) return (string)$k['foto_url'];
    return url('assets/img/foto-tidak-tersedia.svg');
}
function jumlah_suara(?int $kontestanId = null): int {
    if ($kontestanId) {
        $s = db()->prepare('SELECT COUNT(*) FROM voting WHERE kontestan_id = ?'); $s->execute([$kontestanId]);
        return (int)$s->fetchColumn();
    }
    return (int)db()->query('SELECT COUNT(*) FROM voting')->fetchColumn();
}
function ambil_kontestan(int $id): ?array {
    $s = db()->prepare('SELECT * FROM kontestan WHERE id = ? LIMIT 1'); $s->execute([$id]);
    return $s->fetch() ?: null;
}
