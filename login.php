<?php
session_start();
require_once __DIR__ . '/config.php';

// Если уже вошёл — перекидываем в кабинет
if (!empty($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login    = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($login) || empty($password)) {
        $error = 'Заполните все поля!';
    } else {
        // Ищем пользователя по логину
        $stmt = $pdo->prepare('SELECT * FROM users WHERE login = ?');
        $stmt->execute([$login]);
        $user = $stmt->fetch();

        // Проверяем пароль через password_verify
        if ($user && password_verify($password, $user['password'])) {
            // Создаём сессию
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['login'];
            header('Location: profile.php');
            exit;
        } else {
            $error = 'Неверный логин или пароль!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход — Lipstick</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-box { max-width: 400px; margin: 60px auto; padding: 30px; background: #fff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .auth-box input { width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .auth-box button { width: 100%; padding: 12px; background: #c2185b; color: #fff; border: none; border-radius: 6px; font-size: 16px; cursor: pointer; }
        .msg.error { background: #ffebee; color: #c62828; padding: 10px; margin-bottom: 15px; border-radius: 6px; text-align: center; }
        .links { text-align: center; margin-top: 15px; font-size: 14px; }
        .links a { color: #c2185b; text-decoration: none; }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">💄 LIPSTICK</a>
</header>

<div class="auth-box">
    <h2 style="text-align:center; color:#880e4f; margin-top:0;">Вход в личный кабинет</h2>

    <?php if ($error): ?>
        <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Войти</button>
    </form>

    <div class="links">
        Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
    </div>
</div>

</body>
</html>