<?php
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет — Lipstick</title>
    <style>
        body { font-family: Arial, sans-serif; background: #fdf6f9; margin: 0; }
        header {
            background: #c2185b; color: #fff;
            padding: 18px 50px;
            display: flex; justify-content: space-between; align-items: center;
        }
        header .logo { font-size: 26px; letter-spacing: 3px; font-weight: bold; }
        header nav a { color: #fff; text-decoration: none; margin-left: 25px; }
        .box {
            max-width: 600px; margin: 60px auto;
            background: #fff; padding: 40px; border-radius: 14px;
            box-shadow: 0 6px 30px rgba(194, 24, 91, .18);
        }
        .box h2 { color: #880e4f; margin-bottom: 20px; }
        .box p  { margin-bottom: 10px; color: #555; font-size: 16px; }
        .btn {
            display: inline-block; margin-top: 20px;
            padding: 10px 24px; background: #c2185b; color: #fff;
            border-radius: 8px; text-decoration: none;
        }
        .btn:hover { background: #880e4f; }
    </style>
</head>
<body>

<header>
    <div class="logo">💄 LIPSTICK</div>
    <nav>
        <a href="index.php">Главная</a>
        <a href="logout.php">Выйти</a>
    </nav>
</header>

<div class="box">
    <h2>Личный кабинет</h2>
    <p>Здравствуйте, <b><?= htmlspecialchars($_SESSION['user_name']) ?></b>!</p>
    <p>Логин: <b><?= htmlspecialchars($_SESSION['user_login']) ?></b></p>
    <p>ID: <?= (int)$_SESSION['user_id'] ?></p>
    <a href="index.php" class="btn">На главную</a>
</div>

</body>
</html>