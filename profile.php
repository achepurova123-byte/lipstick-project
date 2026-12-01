<?php
session_start();

// ЗАЩИТА: Если нет сессии — отправляем на страницу входа
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет — Lipstick</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="index.php" class="logo">💄 LIPSTICK</a>
    <nav>
        <a href="index.php">Главная</a>
        <a href="logout.php" style="color: #fce4ec; margin-left: 20px;">Выйти</a>
    </nav>
</header>

<div style="max-width: 600px; margin: 60px auto; background: #fff; padding: 40px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <h1 style="color: #880e4f;">Личный кабинет</h1>
    <p>Здравствуйте, <b><?= htmlspecialchars($_SESSION['user_name']) ?></b>!</p>
    <p>Вы успешно авторизованы. Это защищённая страница, доступная только после входа.</p>
    
    <a href="logout.php" style="display:inline-block; margin-top:20px; padding:10px 20px; background:#c2185b; color:#fff; text-decoration:none; border-radius:6px;">Выйти из системы</a>
</div>

</body>
</html>