<?php
return [
    'amoCRM' => [
        'subdomain' => '1',
        'client_id' => '2',
        'client_secret' => '3',
        'redirect_uri' => 'http://localhost:8000/amo-auth.php',
        'auth_code' => ''
    ],
    'custom_fields' => [
        'deal' => [
            'vidperevozki' => 123456,
            'otkuda' => 123457,
            'kuda' => 123458,
            'kolichestvo_mest' => 123459,
            'ves' => 123460,
            'poroda' => 123461
        ],
        'contact' => [
            'telefon' => 123462,
            'email' => 123463
        ]
    ],
    'database' => [
        'file' => __DIR__ . '/../storage/tokens.json'
    ]
];
