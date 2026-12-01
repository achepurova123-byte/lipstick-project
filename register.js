// Форма регистрации — итоговая версия после проверки AI-кода

function RegisterPage() {
    return `
        <section class="page">
            <h1>Регистрация</h1>

            <div class="register-form">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" id="reg-name" placeholder="Ваше имя">
                    <div class="err" id="err-name"></div>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="reg-email" placeholder="example@mail.ru">
                    <div class="err" id="err-email"></div>
                </div>

                <div class="form-group">
                    <label>Пароль</label>
                    <input type="password" id="reg-pass" placeholder="Минимум 6 символов">
                    <div class="err" id="err-pass"></div>
                </div>

                <div class="form-group">
                    <label>Повторите пароль</label>
                    <input type="password" id="reg-pass2" placeholder="Ещё раз">
                    <div class="err" id="err-pass2"></div>
                </div>

                <div class="form-group checkbox">
                    <label>
                        <input type="checkbox" id="reg-agree">
                        Согласен с условиями обработки данных
                    </label>
                    <div class="err" id="err-agree"></div>
                </div>

                <button class="btn-register" onclick="submitRegister()">Зарегистрироваться</button>
                <div id="reg-result"></div>
            </div>
        </section>
    `;
}

function submitRegister() {
    // Очищаем прошлые ошибки
    ['name','email','pass','pass2','agree'].forEach(k => {
        document.getElementById('err-' + k).textContent = '';
    });
    document.getElementById('reg-result').innerHTML = '';

    const name  = document.getElementById('reg-name').value.trim();
    const email = document.getElementById('reg-email').value.trim();
    const pass  = document.getElementById('reg-pass').value;
    const pass2 = document.getElementById('reg-pass2').value;
    const agree = document.getElementById('reg-agree').checked;

    let ok = true;

    // 1. Имя — минимум 3 символа
    if (name.length < 3) {
        document.getElementById('err-name').textContent = 'Имя должно быть не короче 3 символов';
        ok = false;
    }

    // 2. Email — строгая проверка через регулярное выражение
    const emailRe = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRe.test(email)) {
        document.getElementById('err-email').textContent = 'Введите корректный email';
        ok = false;
    }

    // 3. Пароль — минимум 6 символов
    if (pass.length < 6) {
        document.getElementById('err-pass').textContent = 'Пароль должен быть не короче 6 символов';
        ok = false;
    }

    // 4. Пароли совпадают 
    if (pass !== pass2) {
        document.getElementById('err-pass2').textContent = 'Пароли не совпадают';
        ok = false;
    }

    // 5. Чекбокс согласия
    if (!agree) {
        document.getElementById('err-agree').textContent = 'Нужно согласие на обработку данных';
        ok = false;
    }

    if (ok) {
        document.getElementById('reg-result').innerHTML =
            '<p class="success">Регистрация прошла успешно! Добро пожаловать, ' +
            escapeHtml(name) + '!</p>';
    }
}

// Защита от XSS — экранирование
function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}
