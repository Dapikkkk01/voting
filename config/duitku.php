<?php
declare(strict_types=1);

// Konfigurasi lokal berisi kunci rahasia. Buat dengan menyalin
// duitku.local.example.php menjadi duitku.local.php, lalu isi kredensial Anda.
$localFile = __DIR__ . '/duitku.local.php';
$local = is_file($localFile) ? require $localFile : [];
$defaults = [
    'mode' => 'sandbox', // sandbox atau production
    'merchant_code' => '',
    'api_key' => '',
    'vote_price' => 3500,
    'expiry_period' => 15,
    // Hapus metode yang belum diaktifkan pada panel merchant Duitku.
    'payment_methods' => [
        'SP' => 'QRIS (ShopeePay)',
        'DA' => 'DANA',
        'BC' => 'BCA Virtual Account',
        'M2' => 'Mandiri Virtual Account',
        'I1' => 'BNI Virtual Account',
        'BR' => 'BRI Virtual Account',
    ],
];
return array_replace_recursive($defaults, is_array($local) ? $local : []);
