<?php
session_start();
require_once __DIR__ . '/config.php'; // Подключаем БД

$message = '';
$isSuccess = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Базовая проверка на пустоту
    if (empty($login) || empty($email) || empty($password)) {
        $message = 'Заполните все поля!';
    } elseif (strlen($password) < 6) {
        $message = 'Пароль должен быть не менее 6 символов!';
    } else {
        // 2. Проверка уникальности логина и email
        $stmt = $pdo->prepare('SELECT id FROM users WHERE login = ? OR email = ?');
        $stmt->execute([$login, $email]);
        
        if ($stmt->fetch()) {
            $message = 'Пользователь с таким логином или email уже существует!';
        } else {
            // 3. Хеширование пароля и запись в БД
            $hash = password_hash($password, PASSWORD_DEFAULT);
            
            $stmt = $pdo->prepare('INSERT INTO users (login, email, password) VALUES (?, ?, ?)');
            if ($stmt->execute([$login, $email, $hash])) {
                $message = 'Регистрация прошла успешно! Теперь вы можете войти.';
                $isSuccess = true;
            } else {
                $message = 'Ошибка при сохранении в БД.';
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-box { max-width: 450px; margin: 50px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .auth-box input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 14px; }
        .auth-box button { width: 100%; padding: 12px; background: #c2185b; color: #fff; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 6px; text-align: center; }
        .msg.error { background: #ffebee; color: #c62828; }
        .msg.success { background: #e8f5e9; color: #2e7d32; }
        .links { text-align: center; margin-top: 15px; font-size: 14px; }
        .links a { color: #c2185b; text-decoration: none; }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">💄 LIPSTICK</a>
</header>

<div class="auth-box">
    <h2 style="text-align:center; color:#880e4f; margin-top:0;">Регистрация клиента</h2>

    <?php if ($message): ?>
        <div class="msg <?= $isSuccess ? 'success' : 'error' ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="login" placeholder="Придумайте логин" required>
        <input type="email" name="email" placeholder="Ваш Email" required>
        <input type="password" name="password" placeholder="Пароль (минимум 6 символов)" required>
        <button type="submit">Зарегистрироваться</button>
    </form>

    <div class="links">
        Уже есть аккаунт? <a href="#">Войти</a>
    </div>
</div>

</body>
</html>