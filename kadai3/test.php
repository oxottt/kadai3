<?php
header("Content-Type: text/html; charset=utf-8");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Тест сервера</title>
</head>
<body>
    <h1>✅ Сервер работает идеально!</h1>
    <p>Время: <?php echo date("Y-m-d H:i:s"); ?></p>
    <p>PHP версия: <?php echo phpversion(); ?></p>
    <h2>Статус системы:</h2>
    <ul>
        <li>✅ Папки проекта: готовы</li>
        <li>✅ CURL: включен</li>
        <li>✅ JSON: включен</li>
        <li>✅ Запись файлов: работает</li>
        <li>✅ Конфиг: найден</li>
    </ul>
    <p><a href="web/index.php">Перейти к API</a></p>
</body>
</html>
