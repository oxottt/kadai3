<?php
// config/config.php

return [
    'amoCRM' => [
        'subdomain' => 'yourdomain', // ваш поддомен amoCRM
        'client_id' => 'your_client_id',
        'client_secret' => 'your_client_secret',
        'redirect_uri' => 'https://your-site.com/amo-auth.php',
        'auth_code' => '' // будет установлен при авторизации
    ],
    
    'custom_fields' => [
        'deal' => [
            'vidperevozki' => 123456, // Вид перевозки
            'otkuda' => 123457,      // Грузоотправитель
            'kuda' => 123458,        // Грузополучатель
            'kolichestvo_mest' => 123459, // Кол-во мест
            'ves' => 123460,         // Вес
            'poroda' => 123461       // Порода (для животных)
        ],
        'contact' => [
            'telefon' => 123462,     // Телефон
            'email' => 123463        // Email
        ]
    ],
    
    'database' => [
        'file' => __DIR__ . '/../storage/tokens.json'
    ]
];
