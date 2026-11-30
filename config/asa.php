<?php

/*
 * Company data shown on the public site. Values are sample data from the client
 * checklist and must be confirmed by the client before launch.
 */
return [
    'show_preview_notice' => (bool) env('ASA_SHOW_PREVIEW_NOTICE', true),

    'name' => 'PT Aira Sagara Abadi',
    'tagline' => 'Pandeglang, Banten',
    'description' => 'Perusahaan penyedia layanan teknologi informasi dengan tiga lini usaha: kerja sama penyediaan ISP, pengadaan laptop dan komputer, serta IT outsourcing.',
    'domicile' => 'Kabupaten Pandeglang, Banten',
    'address' => 'Jl. Raya Labuan KM 3, Kec. Pandeglang, Kab. Pandeglang 42211',
    'director' => 'Yosua Pratama',
    'nib' => '0220104821934',
    'phone' => '0812-8450-2210',
    'email' => 'halo@airasagaraabadi.co.id',
    'instagram' => '@airasagaraabadi',
    'hours' => 'Senin s.d. Jumat, 08.00 - 17.00 WIB',
    'service_area_short' => 'Kec. Banjarsari, Kab. Lebak',

    'notify_email' => env('ADMIN_NOTIFY_EMAIL'),
    'wa_webhook_url' => env('WA_WEBHOOK_URL'),

    'admin' => [
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],
];
