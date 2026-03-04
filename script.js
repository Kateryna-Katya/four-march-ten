document.addEventListener('DOMContentLoaded', () => {
    // --- 1. ИНИЦИАЛИЗАЦИЯ ---
    lucide.createIcons();
    AOS.init({ duration: 1000, once: true });

    // --- 2. THREE.JS (HERO) ---
    const initHero = () => {
        const container = document.getElementById('hero-canvas-container');
        if (!container) return;
        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(75, container.clientWidth / container.clientHeight, 0.1, 1000);
        const renderer = new THREE.WebGLRenderer({ alpha: true, antialias: true });
        renderer.setSize(container.clientWidth, container.clientHeight);
        container.appendChild(renderer.domElement);
        
        const geometry = new THREE.IcosahedronGeometry(2, 2);
        const material = new THREE.MeshPhongMaterial({ color: 0xFF9A44, wireframe: true });
        const sphere = new THREE.Mesh(geometry, material);
        const light = new THREE.PointLight(0xFFFFFF, 1, 100);
        light.position.set(10, 10, 10);
        scene.add(sphere, light, new THREE.AmbientLight(0x404040));
        camera.position.z = 5;

        function animate() {
            requestAnimationFrame(animate);
            sphere.rotation.x += 0.005;
            sphere.rotation.y += 0.005;
            renderer.render(scene, camera);
        }
        animate();
    };
    initHero();

    // --- 3. МОБИЛЬНОЕ МЕНЮ ---
    const burger = document.getElementById('burger');
    const mobileMenu = document.getElementById('mobile-menu');
    const links = document.querySelectorAll('.mobile-link');

    const toggleMenu = () => {
        burger.classList.toggle('active');
        mobileMenu.classList.toggle('active');
        document.body.style.overflow = mobileMenu.classList.contains('active') ? 'hidden' : '';
    };

    burger.addEventListener('click', toggleMenu);
    links.forEach(link => link.addEventListener('click', toggleMenu));

    // --- 4. МАТЕМАТИЧЕСКАЯ КАПЧА ---
    let captchaResult;
    const generateCaptcha = () => {
        const n1 = Math.floor(Math.random() * 10);
        const n2 = Math.floor(Math.random() * 10);
        captchaResult = n1 + n2;
        document.getElementById('captcha-label').innerText = `Сколько будет ${n1} + ${n2}?`;
    };
    generateCaptcha();

    // --- 5. ВАЛИДАЦИЯ ТЕЛЕФОНА ---
    const phoneInput = document.getElementById('phone-input');
    phoneInput.addEventListener('input', (e) => {
        e.target.value = e.target.value.replace(/[^\d]/g, '');
    });

    // --- 6. AJAX ОТПРАВКА ФОРМЫ ---
    const form = document.getElementById('ajax-form');
    const formMsg = document.getElementById('form-message');

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        const userCaptcha = document.getElementById('captcha-input').value;

        if (parseInt(userCaptcha) !== captchaResult) {
            formMsg.innerText = "Ошибка капчи. Попробуйте снова.";
            formMsg.className = "form__message error";
            generateCaptcha();
            return;
        }

        formMsg.innerText = "Отправка...";
        formMsg.className = "form__message success";

        // Имитация AJAX
        setTimeout(() => {
            formMsg.innerText = "Спасибо! Ваша заявка принята. Мы свяжемся с вами в ближайшее время.";
            form.reset();
            generateCaptcha();
        }, 1500);
    });

    // --- 7. COOKIE POPUP ---
    const cookiePopup = document.getElementById('cookie-popup');
    const cookieBtn = document.getElementById('cookie-accept');

    if (!localStorage.getItem('cookies-accepted')) {
        setTimeout(() => cookiePopup.classList.add('active'), 2000);
    }

    cookieBtn.addEventListener('click', () => {
        localStorage.setItem('cookies-accepted', 'true');
        cookiePopup.classList.remove('active');
    });

    // --- 8. ANIME.JS ХОВЕРЫ ---
    const logo = document.querySelector('.logo');
    logo.addEventListener('mouseenter', () => {
        anime({ targets: '.logo__dot', scale: [1, 1.4, 1], rotate: '1turn', duration: 800 });
    });
});