<?php

return [
    'nombre' => env('APP_NAME', 'Rar Store Online'),
    'whatsapp' => env('WHATSAPP_NUMBER', '+51999999999'),
    'direccion' => env('DIRECCION', 'Av. Principal 123, Lima'),
    'email' => env('EMAIL_CONTACTO', 'info@rarstore.com'),
    'horario' => env('HORARIO', 'Lun - Sáb: 9:00 AM - 8:00 PM'),

    'redes' => [
        'facebook' => env('FACEBOOK_URL', '#'),
        'instagram' => env('INSTAGRAM_URL', '#'),
        'tiktok' => env('TIKTOK_URL', '#'),
        'youtube' => env('YOUTUBE_URL', '#'),
    ],

    'seo' => [
        'descripcion' => 'Rar Store Online - Tu tienda de confianza. Encuentra los mejores productos en ropa, accesorios, calzado y más.',
        'keywords' => 'tienda online, ropa, accesorios, calzado, ofertas, lima, perú',
        'logo' => null,
    ],
];
