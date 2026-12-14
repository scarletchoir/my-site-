<?php
// Устанавливаем заголовок JSON ДО любого вывода
header('Content-Type: application/json; charset=utf-8');

// Отключаем вывод предупреждений PHP в ответ (они ломают JSON)
ini_set('display_errors', '0');

// Подключаем массив новостей (без header.php — там HTML!)
require __DIR__ . '/includes/news-data.php';

// Формируем ответ
$response = [
    'status' => 'ok',
    'count' => count($news),
    'items' => $news
];

// Выводим JSON
echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);