<?php
header('Content-Type: text/plain; charset=utf-8');

echo "Тест JSON:\n";
if (function_exists('json_encode')) {
    $data = ['test' => 'hello', 'number' => 123];
    $json = json_encode($data);
    echo "✅ JSON работает: $json\n";
} else {
    echo "❌ JSON не доступен\n";
    echo "Доступные функции: \n";
    $functions = get_defined_functions();
    $jsonFunctions = array_filter($functions['internal'], function($func) {
        return strpos($func, 'json_') === 0;
    });
    print_r($jsonFunctions);
}
