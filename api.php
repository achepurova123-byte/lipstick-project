<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';

$allowed = ['lipsticks', 'glosses', 'tints', 'balms', 'care', 'accessories'];
$category = $_GET['category'] ?? '';

if (!in_array($category, $allowed, true)) {
    echo json_encode(['error' => 'Неизвестная категория'], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = $pdo->prepare('SELECT id, name, description, price FROM products WHERE category = :c ORDER BY id');
$stmt->execute([':c' => $category]);
echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);