<?php
return [
    'amoCRM' => [
        'subdomain' => 'testdevop',
        'client_id' => 'edd82ac7-3aec-40f1-a412-61f785aa46df',
        'client_secret' => 'Sf6CJ0iWMGHsh70n4Y52MUoyfXSYVpsZ3WxNU4mpWSvWpmqi4loqvVxfdvJXdTIw',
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
