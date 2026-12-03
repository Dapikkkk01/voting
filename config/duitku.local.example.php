<?php
// Salin berkas ini menjadi config/duitku.local.php.
// Ambil Merchant Code dan API Key dari proyek Duitku Anda.
return [
    'mode' => 'sandbox', // Ganti menjadi production setelah seluruh uji sandbox lolos.
    'merchant_code' => 'ISI_MERCHANT_CODE_ANDA',
    'api_key' => 'ISI_API_KEY_ANDA',
    'vote_price' => 3500,
    'expiry_period' => 15,
    'payment_methods' => [
        'SP' => 'QRIS (ShopeePay)',
        'DA' => 'DANA',
        'BC' => 'BCA Virtual Account',
        'M2' => 'Mandiri Virtual Account',
        'I1' => 'BNI Virtual Account',
        'BR' => 'BRI Virtual Account',
    ],
];
