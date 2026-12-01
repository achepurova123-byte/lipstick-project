<?php
if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/config.php';
}
$pageTitle = $pageTitle ?? 'Lipstick';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> — Lipstick</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="home.php" class="logo">💄 LIPSTICK</a>
    <nav>
        <a href="home.php">Главная</a>
        <a href="home.php#/lipsticks">Каталог</a>
        <a href="#">О нас</a>
        <a href="#">Доставка</a>
        <a href="#" class="cart">🛒 Корзина</a>
    </nav>
</header>