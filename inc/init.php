<?php
declare(strict_types=1);

date_default_timezone_set('Asia/Jakarta');
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('ks_vote_session');
    session_set_cookie_params([
        'httponly' => true,
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'samesite' => 'Lax',
    ]);
    session_start();
}
require_once __DIR__ . '/../config/app.php';
$GLOBALS['APP_URL'] = APP_URL;
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/fungsi.php';
