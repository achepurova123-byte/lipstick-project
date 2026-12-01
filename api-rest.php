<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Preflight-запрос (CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/config.php';

// Разбор URL
$method = $_SERVER['REQUEST_METHOD'];
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base   = '/lipstick/api-rest.php';
$route  = str_replace($base, '', $uri);
$route  = trim($route, '/');
$parts  = explode('/', $route);

$resource = $parts[0] ?? '';
$id       = isset($parts[1]) && $parts[1] !== '' ? (int)$parts[1] : null;

// Тело запроса
$input = json_decode(file_get_contents('php://input'), true) ?? [];

// Универсальные функции ответа
function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function error($message, $code = 400) {
    respond(['error' => $message], $code);
}

// Проверка ресурса
if ($resource !== 'products') {
    error('Ресурс не найден', 404);
}

// ---------- МАРШРУТИЗАЦИЯ ----------

try {
    switch ($method) {

        // GET /products — все товары
        // GET /products/1 — один товар
        case 'GET':
            if ($id === null) {
                $stmt = $pdo->query('SELECT * FROM products ORDER BY id');
                respond($stmt->fetchAll(), 200);
            } else {
                $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
                $stmt->execute([':id' => $id]);
                $row = $stmt->fetch();
                if (!$row) error('Товар не найден', 404);
                respond($row, 200);
            }
            break;

        // POST /products — создать товар
        case 'POST':
            if ($id !== null) error('Метод не поддерживается', 405);

            if (empty($input['name']) || empty($input['category']) || !isset($input['price'])) {
                error('Поля name, category, price обязательны', 400);
            }

            $stmt = $pdo->prepare(
                'INSERT INTO products (category, name, description, price)
                 VALUES (:category, :name, :description, :price)'
            );
            $stmt->execute([
                ':category'    => $input['category'],
                ':name'        => $input['name'],
                ':description' => $input['description'] ?? null,
                ':price'       => $input['price'],
            ]);

            $newId = (int)$pdo->lastInsertId();
            $stmt  = $pdo->prepare('SELECT * FROM products WHERE id = :id');
            $stmt->execute([':id' => $newId]);
            respond($stmt->fetch(), 201);
            break;

        // PUT /products/1 — изменить товар
        case 'PUT':
            if ($id === null) error('Укажите id товара', 400);

            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $existing = $stmt->fetch();
            if (!$existing) error('Товар не найден', 404);

            $category    = $input['category']    ?? $existing['category'];
            $name        = $input['name']        ?? $existing['name'];
            $description = $input['description'] ?? $existing['description'];
            $price       = $input['price']       ?? $existing['price'];

            $stmt = $pdo->prepare(
                'UPDATE products
                 SET category = :category, name = :name,
                     description = :description, price = :price
                 WHERE id = :id'
            );
            $stmt->execute([
                ':category'    => $category,
                ':name'        => $name,
                ':description' => $description,
                ':price'       => $price,
                ':id'          => $id,
            ]);

            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
            $stmt->execute([':id' => $id]);
            respond($stmt->fetch(), 200);
            break;

        // DELETE /products/1 — удалить товар
        case 'DELETE':
            if ($id === null) error('Укажите id товара', 400);

            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
            $stmt->execute([':id' => $id]);
            if (!$stmt->fetch()) error('Товар не найден', 404);

            $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
            $stmt->execute([':id' => $id]);

            respond(['message' => 'Товар удалён', 'id' => $id], 200);
            break;

        default:
            error('Метод не поддерживается', 405);
    }

} catch (PDOException $e) {
    error_log('[' . date('Y-m-d H:i:s') . '] API error: ' . $e->getMessage());
    error('Ошибка сервера', 500);
}