<?php
header('Content-Type: text/plain; charset=utf-8');

echo "=== БАЗОВЫЙ ТЕСТ ===\n";
echo "PHP работает: Да\n";
echo "Время: " . date('Y-m-d H:i:s') . "\n";

// Простая проверка записи
$testFile = 'simple_test.txt';
if (file_put_contents($testFile, 'test')) {
    echo "Запись файлов:  Работает\n";
    unlink($testFile);
} else {
    echo "Запись файлов:  Не работает\n";
}

// Проверяем базовые функции
echo "JSON: " . (function_exists('json_encode') ? '' : '') . "\n";
echo "CURL: " . (function_exists('curl_init') ? '' : '') . "\n";

// Проверяем папки
echo "\n=== ПАПКИ ===\n";
$folders = ['config', 'controllers', 'models', 'utils', 'logs', 'web', 'storage'];
foreach ($folders as $folder) {
    echo "$folder: " . (is_dir($folder) ? 'exists' : 'missing') . "\n";
}
