// SPA «Lipstick» — роутер прямо на главной

const appEl = document.getElementById('app');

// ---------- РАЗДЕЛЫ ----------

function HomePage() {
    return `
        <!-- БАННЕР-СЛАЙДЕР -->
        <section class="slider">
            <div class="slide active">
                <div class="slide-content">
                    <h1>Скидки до 50%</h1>
                    <p>На все матовые помады этой осенью</p>
                    <a href="#/catalog" class="btn">Смотреть каталог</a>
                </div>
            </div>
            <div class="slide">
                <div class="slide-content">
                    <h1>Новая коллекция</h1>
                    <p>Увлажняющие бальзамы с витамином E</p>
                    <a href="#/catalog" class="btn">Смотреть новинки</a>
                </div>
            </div>
            <div class="slide">
                <div class="slide-content">
                    <h1>Бесплатная доставка</h1>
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
                <a href="#/catalog" class="cat-card" onclick="setCategory('lipsticks')"><div class="name">Помады</div><div class="count">124 товара</div></a>
                <a href="#/catalog" class="cat-card" onclick="setCategory('glosses')"><div class="name">Блески</div><div class="count">87 товаров</div></a>
                <a href="#/catalog" class="cat-card" onclick="setCategory('tints')"><div class="name">Тинты</div><div class="count">56 товаров</div></a>
                <a href="#/catalog" class="cat-card" onclick="setCategory('balms')"><div class="name">Бальзамы</div><div class="count">39 товаров</div></a>
            </div>
        </section>
    `;
}

let startCategory = 'lipsticks';
function setCategory(cat) { startCategory = cat; }

function CatalogPage() {
    return `
        <section class="catalog">
            <h1>Каталог товаров</h1>
            <div class="tabs">
                <button class="tab" onclick="loadCategory('lipsticks', this)">Помады</button>
                <button class="tab" onclick="loadCategory('glosses', this)">Блески</button>
                <button class="tab" onclick="loadCategory('tints', this)">Тинты</button>
                <button class="tab" onclick="loadCategory('balms', this)">Бальзамы</button>
                <button class="tab" onclick="loadCategory('care', this)">Уход</button>
                <button class="tab" onclick="loadCategory('accessories', this)">Аксессуары</button>
            </div>
            <div id="products"><div class="loading">Загрузка товаров...</div></div>
        </section>
    `;
}

function AboutPage() {
    return `
        <section class="page">
            <h1>О магазине Lipstick</h1>
            <p>Мы — интернет-магазин премиальной косметики для губ. В нашем каталоге
               вы найдёте продукты от ведущих мировых брендов: матовые и глянцевые
               помады, увлажняющие бальзамы, стойкие тинты и блески.</p>
            <ul>
                <li>✅ Только оригинальная продукция</li>
                <li>✅ Быстрая доставка по всей России</li>
                <li>✅ Бесплатная доставка от 3000 ₽</li>
                <li>✅ Программа лояльности для клиентов</li>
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
                <li>📦 Москва — 1–2 дня, 300 ₽</li>
                <li>🚚 Россия — 3–7 дней, 400 ₽</li>
                <li>🎁 Бесплатно при заказе от 3000 ₽</li>
                <li>💳 Карта, наличные, онлайн-кошелёк</li>
            </ul>
        </section>
    `;
}

function NotFound() {
    return `<section class="page"><h1>404 — Страница не найдена</h1><p><a href="#/">На главную</a></p></section>`;
}

// ---------- ЗАГРУЗКА ТОВАРОВ ----------

function loadCategory(category, btn) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const box = document.getElementById('products');
    if (!box) return;
    box.innerHTML = '<div class="loading">Загрузка товаров...</div>';

    fetch('api.php?category=' + encodeURIComponent(category))
        .then(r => r.json())
        .then(data => {
            if (data.error) { box.innerHTML = '<p>Ошибка: ' + data.error + '</p>'; return; }
            if (!data.length) { box.innerHTML = '<p>Нет товаров.</p>'; return; }
            let html = '<div class="grid">';
            data.forEach(p => {
                html += `
                    <div class="product">
                        <h3>${p.name}</h3>
                        <p class="desc">${p.description || ''}</p>
                        <div class="price">${Number(p.price).toFixed(2)} ₽</div>
                        <button>В корзину</button>
                    </div>`;
            });
            html += '</div>';
            box.innerHTML = html;
        })
        .catch(err => { box.innerHTML = '<p>Ошибка загрузки</p>'; console.error(err); });
}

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

// ---------- РОУТЕР ----------

const routes = {
    '/':         HomePage,
    '/catalog':  CatalogPage,
    '/about':    AboutPage,
    '/delivery': DeliveryPage
};

function router() {
    const hash = window.location.hash.slice(1) || '/';
    const component = routes[hash] || NotFound;
    appEl.innerHTML = component();

    if (hash === '/catalog') {
        const cat = startCategory || 'lipsticks';
        const tabs = document.querySelectorAll('.tab');
        tabs.forEach(t => {
            const map = {lipsticks:'Помады', glosses:'Блески', tints:'Тинты',
                         balms:'Бальзамы', care:'Уход', accessories:'Аксессуары'};
            if (t.textContent === map[cat]) t.classList.add('active');
        });
        loadCategory(cat);
        startCategory = 'lipsticks';
    }
    if (hash === '/') initSlider();

    console.log('Переход на:', hash);
}

window.addEventListener('hashchange', router);
window.addEventListener('DOMContentLoaded', router);