<?php
// utils/helpers.php

function normalizePhone($phone)
{
    $phone = preg_replace('/[^0-9]/', '', $phone);
    
    if (strlen($phone) === 11 && $phone[0] === '8') {
        $phone = '7' . substr($phone, 1);
    }
    
    return $phone;
}

function isValidEmail($email)
{
    return filter_var($email, FILTER_VALVALIDATE_EMAIL) !== false;
}

function logMessage($message, $level = 'INFO')
{
    $logFile = __DIR__ . '/../logs/app.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[{$timestamp}] [{$level}] {$message}\n", FILE_APPEND);
}
