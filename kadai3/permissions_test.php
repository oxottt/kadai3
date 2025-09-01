<?php
header('Content-Type: text/plain; charset=utf-8');

echo "Тест прав доступа:\n";

// Проверим текущую папку
echo "Текущая папка: " . getcwd() . "\n";
echo "Доступна для записи: " . (is_writable('.') ? ' Да' : ' Нет') . "\n";

// Проверим папки
$folders = ['logs', 'storage'];
foreach ($folders as $folder) {
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }
    echo "$folder: " . (is_writable($folder) ? ' Доступна' : ' Недоступна') . "\n";
}

// Попробуем создать файл в разных папках
$testFiles = [
    './test_root.txt',
    './logs/test_logs.txt', 
    './storage/test_storage.txt'
];

foreach ($testFiles as $file) {
    if (file_put_contents($file, 'test')) {
        echo " $file - запись удалась\n";
        unlink($file);
    } else {
        echo " $file - ошибка записи\n";
    }
}
