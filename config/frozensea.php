<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Daftar Rekening Tujuan Transfer (Simulasi Pembayaran)
    |--------------------------------------------------------------------------
    | Sesuai PRD v1.1 Bagian 5.8, pembayaran menggunakan simulasi transfer
    | tanpa payment gateway. Daftar rekening disimpan di file konfigurasi.
    */
    'bank_accounts' => [
        'Transfer BCA' => [
            'bank' => 'BCA',
            'account_number' => '8800-1234-5678',
            'account_name' => 'PT FrozenSea Nusantara (Simulasi)',
            'code' => '014',
        ],
        'Transfer Mandiri' => [
            'bank' => 'Mandiri',
            'account_number' => '1240-0098-7654-3',
            'account_name' => 'PT FrozenSea Nusantara (Simulasi)',
            'code' => '008',
        ],
        'Transfer BNI' => [
            'bank' => 'BNI',
            'account_number' => '0987-6543-21',
            'account_name' => 'PT FrozenSea Nusantara (Simulasi)',
            'code' => '009',
        ],
        'Transfer BRI' => [
            'bank' => 'BRI',
            'account_number' => '0123-01-004567-50-8',
            'account_name' => 'PT FrozenSea Nusantara (Simulasi)',
            'code' => '002',
        ],
    ],

    'order_statuses' => [
        'Menunggu Pembayaran',
        'Menunggu Verifikasi',
        'Diproses',
        'Dikirim',
        'Selesai',
        'Dibatalkan',
    ],

    'payment_statuses' => [
        'Menunggu Pembayaran',
        'Menunggu Verifikasi',
        'Terverifikasi',
        'Ditolak',
    ],

    'product_units' => [
        'pack',
        'kg',
        'ekor',
        'bungkus',
        'box',
    ],

    'max_upload_kb' => 2048,
];
