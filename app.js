// ============================================
//   SPA «Lipstick» — интеграция с REST API
// ============================================

const appEl = document.getElementById('app');
const API   = 'api-rest.php';

// ---------- ЗАГРУЗКА ТОВАРОВ ЧЕРЕЗ API ----------

function loadCategory(category) {
    const titleEl = document.getElementById('cat-title');
    const box     = document.getElementById('products');
    if (!box) return;

    if (titleEl) titleEl.textContent = 'Каталог - ' + (catNames[category] || '');

    box.innerHTML = '<div class="loading">Загрузка товаров...</div>';

    fetch(API + '/products')
        .then(response => {
            if (!response.ok) throw new Error('Сервер вернул ' + response.status);
            return response.json();
        })
        .then(data => {
            const items = data.filter(p => p.category === category);

            if (!items.length) {
                box.innerHTML = '<p>Нет товаров в этой категории.</p>';
                return;
            }

            let html = '<div class="grid">';
            items.forEach(p => {
                html += `
                    <div class="product" data-id="${p.id}">
                        <h3>${p.name}</h3>
                        <p class="desc">${p.description || ''}</p>
                        <div class="price">${Number(p.price).toFixed(2)} ₽</div>
                        <div class="product-actions">
                            <button class="btn-edit" onclick="editProduct(${p.id})">Изменить</button>
                            <button class="btn-del"  onclick="deleteProduct(${p.id})">Удалить</button>
                        </div>
                    </div>`;
            });
            html += '</div>';
            box.innerHTML = html;
        })
        .catch(err => {
            console.error('Ошибка загрузки:', err);
            box.innerHTML = '<p class="error">Ошибка загрузки данных. Попробуйте позже.</p>';
        });
}

// ---------- СОЗДАНИЕ ТОВАРА (POST) ----------

function showAddForm() {
    const box = document.getElementById('products');
    box.innerHTML = `
        <div class="form-box">
            <h3>Добавить товар</h3>
            <input type="text"   id="add-name"  placeholder="Название">
            <input type="text"   id="add-desc"  placeholder="Описание">
            <input type="number" id="add-price" placeholder="Цена">
            <button onclick="createProduct()">Сохранить</button>
            <button class="btn-cancel" onclick="loadCategory('lipsticks')">Отмена</button>
            <div id="form-msg"></div>
        </div>
    `;
}

function createProduct() {
    const name  = document.getElementById('add-name').value.trim();
    const desc  = document.getElementById('add-desc').value.trim();
    const price = document.getElementById('add-price').value.trim();
    const msg   = document.getElementById('form-msg');

    if (!name || !price) {
        msg.innerHTML = '<p class="error">Заполните название и цену</p>';
        return;
    }

    msg.innerHTML = '<p>Отправка...</p>';

    fetch(API + '/products', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            category:    'lipsticks',
            name:        name,
            description: desc,
            price:       Number(price)
        })
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) {
            msg.innerHTML = '<p class="error">' + data.error + '</p>';
            return;
        }
        msg.innerHTML = '<p class="success">Товар добавлен (id=' + data.id + ')</p>';
        setTimeout(() => loadCategory('lipsticks'), 1000);
    })
    .catch(err => {
        msg.innerHTML = '<p class="error">Ошибка: ' + err.message + '</p>';
    });
}

// ---------- ИЗМЕНЕНИЕ ТОВАРА (PUT) ----------

function editProduct(id) {
    const newPrice = prompt('Введите новую цену:');
    if (newPrice === null) return;

    const price = Number(newPrice);
    if (!price || price <= 0) {
        alert('Некорректная цена');
        return;
    }

    fetch(API + '/products/' + id, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ price: price })
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) { alert('Ошибка: ' + data.error); return; }
        alert('Цена обновлена: ' + data.price + ' ₽');
        const cat = document.getElementById('cat-title').textContent.replace('Каталог - ', '');
        const map = { 'Помады':'lipsticks', 'Блески':'glosses', 'Тинты':'tints', 'Бальзамы':'balms' };
        loadCategory(map[cat] || 'lipsticks');
    })
    .catch(err => alert('Ошибка: ' + err.message));
}

// ---------- УДАЛЕНИЕ ТОВАРА (DELETE) ----------

function deleteProduct(id) {
    if (!confirm('Удалить товар?')) return;

    fetch(API + '/products/' + id, { method: 'DELETE' })
        .then(r => r.json())
        .then(data => {
            if (data.error) { alert('Ошибка: ' + data.error); return; }
            alert('Товар удалён');
            const cat = document.getElementById('cat-title').textContent.replace('Каталог - ', '');
            const map = { 'Помады':'lipsticks', 'Блески':'glosses', 'Тинты':'tints', 'Бальзамы':'balms' };
            loadCategory(map[cat] || 'lipsticks');
        })
        .catch(err => alert('Ошибка: ' + err.message));
}

// ---------- КАТАЛОГ (страница) ----------

function CatalogPage() {
    return `
        <section class="catalog">
            <h1 id="cat-title">Каталог</h1>
            <div class="toolbar">
                <button class="btn-add" onclick="showAddForm()">+ Добавить товар</button>
            </div>
            <div id="products"><div class="loading">Загрузка товаров...</div></div>
        </section>
    `;
}

// ---------- О НАС / ДОСТАВКА ----------

function AboutPage() {
    return `
        <section class="page">
            <h1>О магазине Lipstick</h1>
            <p>Мы — интернет-магазин премиальной косметики для губ. В нашем каталоге
               вы найдёте продукты от ведущих мировых брендов: матовые и глянцевые
               помады, увлажняющие бальзамы, стойкие тинты и блески.</p>
            <ul>
                <li>Только оригинальная продукция</li>
                <li>Быстрая доставка по всей России</li>
                <li>Бесплатная доставка от 3000 ₽</li>
                <li>Программа лояльности для клиентов</li>
            </ul>
        </section>
    `;
}

function DeliveryPage() {
    return `
        <section class="page">
            <h1>Доставка и оплата</h1>
            <p>Мы доставляем заказы по всей России курьерскими службами и Почтой России.</p>
            <ul>
                <li>Москва - 1-2 дня, 300 ₽</li>
                <li>Россия - 3-7 дней, 400 ₽</li>
                <li>Бесплатно при заказе от 3000 ₽</li>
                <li>Оплата: карта, наличные, онлайн-кошелёк</li>
            </ul>
        </section>
    `;
}

// ---------- НАЗВАНИЯ КАТЕГОРИЙ ----------

const catNames = {
    lipsticks: 'Помады',
    glosses:   'Блески',
    tints:     'Тинты',
    balms:     'Бальзамы'
};

// ---------- СЛАЙДЕР ----------

let currentSlide = 0;
function initSlider() {
    const slides = document.querySelectorAll('.slide');
    const dots   = document.querySelectorAll('.slider-dots span');
    if (!slides.length) return;

    function showSlide(i) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        slides[i].classList.add('active');
        dots[i].classList.add('active');
        currentSlide = i;
    }
    window.goToSlide = showSlide;

    setInterval(() => {
        currentSlide = (currentSlide + 1) % slides.length;
        showSlide(currentSlide);
    }, 5000);
}

// ---------- ОТКРЫТИЕ КАТЕГОРИИ ----------

function openCategory(category) {
    appEl.innerHTML = CatalogPage();
    loadCategory(category);
    if (window.location.hash !== '#/catalog') {
        window.location.hash = '#/catalog';
    }
    setTimeout(() => appEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
}

// ---------- РОУТЕР ----------

function router() {
    const hash = window.location.hash.slice(1) || '/';

    if (hash === '/' || hash === '') {
        appEl.innerHTML = '';
        return;
    }
    if (hash === '/catalog') {
        if (!document.getElementById('cat-title')) {
            appEl.innerHTML = CatalogPage();
            loadCategory('lipsticks');
            setTimeout(() => appEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
        }
    }
    if (hash === '/about') {
        appEl.innerHTML = AboutPage();
        setTimeout(() => appEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
    }
    if (hash === '/delivery') {
        appEl.innerHTML = DeliveryPage();
        setTimeout(() => appEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
    }
    if (hash === '/register') {
        appEl.innerHTML = RegisterPage();
        setTimeout(() => appEl.scrollIntoView({ behavior: 'smooth', block: 'start' }), 100);
    }
}

window.addEventListener('hashchange', router);
window.addEventListener('DOMContentLoaded', () => {
    initSlider();
    router();
});