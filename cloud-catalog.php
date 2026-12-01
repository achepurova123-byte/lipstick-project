<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Облачный каталог</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .cloud-box { max-width: 800px; margin: 40px auto; padding: 20px; }
        .cloud-form, .cloud-card { background: #fff; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(194,24,91,.1); margin-bottom: 15px; }
        .cloud-form input { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .cloud-form button { padding: 10px 20px; background: #c2185b; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>

<header>
    <a href="index.php" class="logo">💄 LIPSTICK</a>
</header>

<div class="cloud-box">
    <h1>Облачный каталог (Realtime)</h1>
    
    <div class="cloud-form">
        <h3>Добавить товар</h3>
        <input id="name" placeholder="Название">
        <input id="price" type="number" placeholder="Цена">
        <button onclick="addProduct()">Добавить</button>
        <div id="msg"></div>
    </div>

    <div id="catalog">Загрузка...</div>
</div>

<script>
// 1. Функция загрузки товаров
async function loadProducts() {
    const res = await fetch('cloud-api.php'); // Стучимся к нашему API
    const data = await res.json();
    
    let html = '';
    data.forEach(p => {
        html += `<div class="cloud-card">
            <h3>${p.name}</h3>
            <p>Цена: ${p.price} ₽</p>
        </div>`;
    });
    document.getElementById('catalog').innerHTML = html;
}

// 2. Функция добавления товара
async function addProduct() {
    const name = document.getElementById('name').value;
    const price = document.getElementById('price').value;
    
    if (!name || !price) return alert('Заполните поля');

    await fetch('cloud-api.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name: name, price: price })
    });

    document.getElementById('name').value = '';
    document.getElementById('price').value = '';
    document.getElementById('msg').innerText = 'Товар добавлен!';
    loadProducts(); // Сразу обновляем список
}

// 3. Запускаем загрузку и ставим таймер (обновление каждые 5 сек)
loadProducts();
setInterval(loadProducts, 5000);
</script>

</body>
</html>