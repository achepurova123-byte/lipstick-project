<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Портфолио веб-разработчика | Интернет-магазин LIPSTICK</title>
    <meta name="description" content="Пример портфолио: разработка интернет-магазина косметики LIPSTICK. Верстка, PHP, MySQL. Купить помаду, блеск и тинт для губ.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="#/" class="logo">💄 LIPSTICK</a>
    <nav>
        <a href="#/">Главная</a>
        <a href="#/catalog">Каталог</a>
        <a href="#/about">О нас</a>
        <a href="#/delivery">Доставка</a>
        <a href="#" class="cart">🛒 Корзина</a>
    </nav>
</header>

<main id="app"><div class="loading">Загрузка...</div></main>

<footer>
    © 2026 Lipstick. Все права защищены. | Москва, ул. Красивая, д. 1
</footer>

<script src="app.js"></script>
</body>
</html>