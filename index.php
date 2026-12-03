<?php session_start(); ?>
<?php 
session_start(); 

// Проверка на несуществующий адрес (если в URL есть "ne-takaya-stranica")
$request_uri = $_SERVER['REQUEST_URI'];
if (strpos($request_uri, 'ne-takaya-stranica') !== false || strpos($request_uri, '404') !== false) {
    http_response_code(404);
    include('404.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портфолио веб-разработчика | Интернет-магазин LIPSTICK</title>
    <link rel="canonical" href="http://localhost/lipstick/index.php" />
    <meta name="description" content="Пример портфолио: разработка интернет-магазина косметики LIPSTICK. Верстка, PHP, MySQL. Купить помаду, блеск и тинт для губ.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <a href="#/" class="logo">💄 LIPSTICK</a>
    <nav>
        <a href="#/">Главная</a>
        <a href="#/catalog">Каталог косметики</a>
        <a href="#/about">О нас</a>
        <a href="#/delivery">Доставка</a>
        <a href="#/register">Регистрация</a>
        <a href="#" class="cart">🛒 Корзина</a>
    </nav>
</header>

<!-- СЛАЙДЕР -->
<section class="slider">
    <div class="slide active">
        <div class="slide-content">
            <!-- Оставляем только один H1 на странице (главный) -->
            <h1>Интернет-магазин косметики LIPSTICK</h1>
            <h2>Скидки до 50%</h2>
            <p>На все матовые помады этой осенью</p>
            <a href="#/catalog" class="btn">Смотреть каталог</a>
        </div>
    </div>
    <div class="slide">
        <div class="slide-content">
            <!-- Остальные заголовки меняем на H2 -->
            <h2>Новая коллекция</h2>
            <p>Увлажняющие бальзамы с витамином E</p>
            <a href="#/catalog" class="btn">Смотреть новинки</a>
        </div>
    </div>
    <div class="slide">
        <div class="slide-content">
            <h2>Бесплатная доставка</h2>
            <p>При заказе от 3000 ₽ по всей России</p>
            <a href="#/delivery" class="btn">Условия доставки</a>
        </div>
    </div>
    <div class="slider-dots">
        <span class="active" onclick="goToSlide(0)"></span>
        <span onclick="goToSlide(1)"></span>
        <span onclick="goToSlide(2)"></span>
    </div>
</section>

<!-- КАТЕГОРИИ -->
<section class="categories">
    <h2>Категории товаров</h2>
    <div class="cat-grid">
        <a href="#/catalog" class="cat-card" onclick="openCategory('lipsticks'); return false;">
            <div class="name">Помады</div><div class="count">124 товара</div>
        </a>
        <a href="#/catalog" class="cat-card" onclick="openCategory('glosses'); return false;">
            <div class="name">Блески</div><div class="count">87 товаров</div>
        </a>
        <a href="#/catalog" class="cat-card" onclick="openCategory('tints'); return false;">
            <div class="name">Тинты</div><div class="count">56 товаров</div>
        </a>
        <a href="#/catalog" class="cat-card" onclick="openCategory('balms'); return false;">
            <div class="name">Бальзамы</div><div class="count">39 товаров</div>
        </a>
    </div>
</section>

<!-- ХИТЫ ПРОДАЖ -->
<section class="hits">
    <h2>Хиты продаж</h2>
    <div class="hits-grid">
        <div class="product-card">
            <div class="img"><img src="img/p1.jpg" alt="Матовая помада Velvet Rose - купить"><span class="badge">-30%</span></div>
            <div class="info">
                <div class="name">Матовая помада Velvet Rose</div>
                <div class="price">899 ₽ <span class="old-price">1290 ₽</span></div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p2.jpg" alt="Увлажняющая помада Pink Glow"></div>
            <div class="info">
                <div class="name">Увлажняющая помада Pink Glow</div>
                <div class="price">750 ₽</div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p3.jpg" alt="Блеск для губ Diamond Shine"><span class="badge">NEW</span></div>
            <div class="info">
                <div class="name">Блеск для губ Diamond Shine</div>
                <div class="price">650 ₽</div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p4.jpg" alt="Тинт для губ Berry Kiss"></div>
            <div class="info">
                <div class="name">Тинт для губ Berry Kiss</div>
                <div class="price">590 ₽</div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p5.jpg" alt="Бальзам для губ с витамином E"><span class="badge">-15%</span></div>
            <div class="info">
                <div class="name">Бальзам с витамином E</div>
                <div class="price">420 ₽ <span class="old-price">490 ₽</span></div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p6.jpg" alt="Помада-карандаш Nude Style"></div>
            <div class="info">
                <div class="name">Помада-карандаш Nude Style</div>
                <div class="price">690 ₽</div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p7.jpg" alt="Стойкая помада Long Last"><span class="badge">ХИТ</span></div>
            <div class="info">
                <div class="name">Стойкая помада Long Last</div>
                <div class="price">990 ₽</div>
                <button>В корзину</button>
            </div>
        </div>
        <div class="product-card">
            <div class="img"><img src="img/p8.jpg" alt="Блеск для губ с блёстками Sparkle"></div>
            <div class="info">
                <div class="name">Блеск с блёстками Sparkle</div>
                <div class="price">580 ₽</div>
                <button>В корзину</button>
            </div>
        </div>
    </div>
</section>
<!-- Это тестовое изменение для проверки Git -->
<!-- Проверка pull -->
<!-- СЮДА ПОДГРУЖАЕТСЯ КАТАЛОГ -->
<main id="app"></main>

<footer>
    <!-- Добавили перелинковку в подвал сайта -->
    <p><a href="#/catalog">Купить косметику в интернет-магазине</a> | <a href="#/about">О нашем портфолио</a></p>
    <p>© 2026 Lipstick. Все права защищены. | Москва, ул. Красивая, д. 1</p>
</footer>

<script src="register.js"></script>
<script src="app.js"></script>
</body>
</html>