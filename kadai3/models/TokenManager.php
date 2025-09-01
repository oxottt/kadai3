<?php
// models/TokenManager.php

class TokenManager
{
    private $storageFile;
    
    public function __construct($storageFile)
    {
        $this->storageFile = $storageFile;
        $this->ensureStorageDirectory();
    }
    
    public function saveTokens($tokens)
    {
        $data = [
            'access_token' => $tokens['access_token'],
            'refresh_token' => $tokens['refresh_token'],
            'expires_in' => $tokens['expires_in'],
            'created_at' => time()
        ];
        
        file_put_contents($this->storageFile, json_encode($data, JSON_PRETTY_PRINT));
    }
    
    public function getAccessToken()
    {
        if (!file_exists($this->storageFile)) {
            return null;
        }
        
        $data = json_decode(file_get_contents($this->storageFile), true);
        
        if (time() > ($data['created_at'] + $data['expires_in'] - 60)) {
            return $this->refreshToken($data['refresh_token']);
        }
        
        return $data['access_token'];
    }
    
    private function refreshToken($refreshToken)
    {
        $config = require __DIR__ . '/../config/config.php';
        
        $data = [
            'client_id' => $config['amoCRM']['client_id'],
            'client_secret' => $config['amoCRM']['client_secret'],
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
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
            $this->saveTokens($tokens);
            return $tokens['access_token'];
        }
        
        throw new Exception("Failed to refresh token: HTTP {$httpCode} - {$response}");
    }
    
    private function ensureStorageDirectory()
    {
        $dir = dirname($this->storageFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}
