<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Каталог';
require_once __DIR__ . '/header.php';
?>

<section class="spa-section">
    <h2 id="spa-title">Выберите категорию</h2>
    <div id="spa-content">
        <div class="spa-loading">Загрузка товаров...</div>
    </div>
</section>

<script src="app.js"></script>

<?php require_once __DIR__ . '/footer.php'; ?>