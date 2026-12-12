<?php

return [
    'name'      => 'Aeru Studio',
    // Nomor WhatsApp admin (format internasional tanpa tanda +)
    'whatsapp'  => env('WHATSAPP_NUMBER', '6281234567890'),
    'instagram' => env('SHOP_INSTAGRAM', 'https://www.instagram.com/aeru.studio/'),
    'hours'     => env('SHOP_HOURS', 'SENIN - JUMAT 10.00 - 20.00 DAN SABTU 10.00 - 19.00 WIB'),
    'sizes'     => ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
    'statuses'  => [
        'baru'                 => 'Baru',
        'menunggu_pembayaran'  => 'Menunggu Pembayaran',
        'dibayar'              => 'Sudah Dibayar',
        'diproses'             => 'Diproses',
        'dikirim'              => 'Dikirim',
        'selesai'              => 'Selesai',
        'dibatalkan'           => 'Dibatalkan',
    ],
];
