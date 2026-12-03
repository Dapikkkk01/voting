<?php
require_once __DIR__ . '/../inc/init.php';
wajib_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/kontestan.php');
verify_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
if (!$id) { flash('danger', 'Data finalis tidak valid.'); redirect('admin/kontestan.php'); }
$cek = db()->prepare('SELECT (SELECT COUNT(*) FROM voting WHERE kontestan_id=?) + (SELECT COUNT(*) FROM payment_orders WHERE kontestan_id=?)');
$cek->execute([$id, $id]);
if ((int)$cek->fetchColumn() > 0) {
    flash('warning', 'Finalis tidak dapat dihapus karena sudah memiliki riwayat suara atau transaksi.');
    redirect('admin/kontestan.php');
}
$s = db()->prepare('SELECT foto_file FROM kontestan WHERE id=?'); $s->execute([$id]); $k = $s->fetch();
$del = db()->prepare('DELETE FROM kontestan WHERE id=?'); $del->execute([$id]);
if ($k && !empty($k['foto_file']) && is_file(__DIR__ . '/../uploads/' . $k['foto_file'])) @unlink(__DIR__ . '/../uploads/' . $k['foto_file']);
flash('success', 'Data finalis berhasil dihapus.');
redirect('admin/kontestan.php');
