<?php
// Настройка ответа в формате JSON
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/config.php';

// Если сайт просит товары (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $stmt = $pdo->query('SELECT * FROM products ORDER BY id');
    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);
    exit;
}

// Если сайт добавляет товар (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $stmt = $pdo->prepare('INSERT INTO products (name, category, description, price) VALUES (?, ?, ?, ?)');
    $stmt->execute([
        $data['name'],
        $data['category'] ?? 'lipsticks',
        $data['description'] ?? '',
        $data['price']
    ]);
    
    echo json_encode(['success' => true]);
    exit;
}
?>