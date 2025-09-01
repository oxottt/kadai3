<?php
// amo-auth.php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/models/TokenManager.php';

$config = require __DIR__ . '/config/config.php';
$tokenManager = new TokenManager($config['database']['file']);

if (isset($_GET['code'])) {
    $authCode = $_GET['code'];
    
    $data = [
        'client_id' => $config['amoCRM']['client_id'],
        'client_secret' => $config['amoCRM']['client_secret'],
        'grant_type' => 'authorization_code',
        'code' => $authCode,
        'redirect_uri' => $config['amoCRM']['redirect_uri']
    ];
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, "https://{$config['amoCRM']['subdomain']}.amocrm.ru/oauth2/access_token");
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    
    if ($httpCode === 200) {
        $tokens = json_decode($response, true);
        $tokenManager->saveTokens($tokens);
        echo "Аутентификация успешна! Токены сохранены.";
    } else {
        echo "Ошибка аутентификации: HTTP {$httpCode} - {$response}";
    }
} else {
    $authUrl = "https://{$config['amoCRM']['subdomain']}.amocrm.ru/oauth2/access_token";
    header("Location: {$authUrl}");
    exit;
}
