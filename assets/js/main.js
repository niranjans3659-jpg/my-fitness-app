const appBase = window.FITZONE_BASE || '/fitzone';

window.addEventListener('scroll', () => {
    const nav = document.querySelector('.navbar');
    if (!nav) return;

    if (window.scrollY > 50) {
        nav.classList.add('scrolled');
    } else {
        nav.classList.remove('scrolled');
    }
});

async function postJson(url, payload) {
    const response = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
    });
    return response.json();
}

function showFormMessage(message, isSuccess = false) {
    const target = document.getElementById('formMessage');
    if (!target) return;
    target.textContent = message;
    target.classList.toggle('text-success', isSuccess);
    target.classList.toggle('text-orange', !isSuccess);
}

const loginForm = document.getElementById('loginForm');
if (loginForm) {
    loginForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = new FormData(loginForm);
        const data = await postJson(`${appBase}/api/api.php?action=login`, {
            email: form.get('email'),
            password: form.get('password'),
        });

        showFormMessage(data.message, data.success);
        if (data.success) {
            window.location.href = data.redirect || `${appBase}/index.php`;
        }
    });
}

const registerForm = document.getElementById('registerForm');
if (registerForm) {
    registerForm.addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = new FormData(registerForm);
        const data = await postJson(`${appBase}/api/api.php?action=register`, {
            name: form.get('name'),
            email: form.get('email'),
            password: form.get('password'),
        });

        showFormMessage(data.message, data.success);
        if (data.success) {
            window.location.href = data.redirect || `${appBase}/index.php`;
        }
    });
}
