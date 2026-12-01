<?php
session_start();
require __DIR__ . '/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$login    = trim($_POST['login']    ?? '');
$password = trim($_POST['password'] ?? '');

if ($login === '' || $password === '') {
    $_SESSION['error'] = 'Заполните логин и пароль';
    header('Location: ../index.php');
    exit;
}

try {
    $pdo  = Database::connect();
    $stmt = $pdo->prepare('SELECT id, login, password, name FROM users WHERE login = :login');
    $stmt->execute([':login' => $login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']    = (int)$user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_name']  = $user['name'];
        header('Location: ../index.php');
        exit;
    }

    $_SESSION['error'] = 'Неверный логин или пароль';
    header('Location: ../index.php');
    exit;

} catch (PDOException $e) {
    error_log('[' . date('Y-m-d H:i:s') . '] Auth error: ' . $e->getMessage());
    $_SESSION['error'] = 'Ошибка сервера. Попробуйте позже.';
    header('Location: ../index.php');
    exit;
}