<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?= $domainTitle ?> — Эволюция AI-ботов и ассистентов
    </title>

<link rel="icon" type="image/svg+xml"
    href="data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzIiIGhlaWdodD0iMzIiIHZpZXdCb3g9IjAgMCAzMiAzMiIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48Y2lyY2xlIGN4PSIxNiIgY3k9IjE2IiByPSIxNCIgZmlsbD0idXJsKCNwYWludDBfbGluZWFyKSIvPjxwYXRoIGQ9Ik0xNiA4QzExLjU4MTcgOCA4IDExLjU4MTcgOCAxNkM4IDIwLjQxODMgMTEuNTgxNyAyNCAxNiAyNEMyMC40MTgzIDI0IDI0IDIwLjQxODMgMjQgMTZDMjQgMTEuNTgxNyAyMC40MTgzIDggMTYgOFpNMTYgMjFDMTMuMjM4NiAyMSAxMSAxOC43NjE0IDExIDE2QzExIDEzLjIzODYgMTMuMjM4NiAxMSAxNiAxMUMxOC43NjE0IDExIDIxIDEzLjIzODYgMjEgMTZDMjEgMTguNzYxNCAxOC43NjE0IDIxIDE2IDIxWiIgZmlsbD0id2hpdGUiLz48Y2lyY2xlIGN4PSIxNiIgY3k9IjE2IiByPSIzIiBmaWxsPSJ3aGl0ZSIvPjxkZWZzPjxsaW5lYXJHcmFkaWVudCBpZD0icGFpbnQwX2xpbmVhciIgeDE9IjAiIHkxPSIwIiB4Mj0iMzIiIHkyPSIzMiIgZ3JhZGllbnRVbml0cz0idXNlclNwYWNlT25Vc2UiPjxzdG9wIHN0b3AtY29sb3I9IiNGRjlBNDQiLz48c3RvcCBvZmZzZXQ9IjEiIHN0b3AtY29sb3I9IiNGQkMyRUIiLz48L2xpbmVhckdyYWRpZW50PjwvZGVmcz48L3N2Zz4=">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Syne:wght@600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body>

    <header class="header" id="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <?= $domainTitle ?>
            </a>

            <nav class="nav" id="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#tech" class="nav__link">Технологии</a></li>
                    <li><a href="./#cases" class="nav__link">Кейсы</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                    <li><a href="./#about" class="nav__link">О нас</a></li>
                </ul>
            </nav>

            <div class="header__actions">
                <a href="./#contact" class="btn btn--primary">Связаться</a>
                <button class="burger" id="burger" aria-label="Menu">
                    <span></span>
                </button>
            </div>
        </div>
    </header>

<main>
    <section class="pages">
        <div class="container">
            <h1 data-aos="fade-up">Условия использования</h1>

            <p data-aos="fade-up">
                Добро пожаловать на платформу <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                (далее — «Условия» или «Соглашение») представляют собой юридически
                обязывающий договор между вами (далее — «Пользователь») и <strong><?= $domainTitle ?></strong>
                (далее — «Компания», «мы», «нас»). Пожалуйста, внимательно
                ознакомьтесь с ними. Используя наш сайт и любые связанные с ним
                услуги по разработке AI-ассистентов, вы подтверждаете свое полное и безоговорочное согласие с
                данными Условиями. 
            </p>

            <h2 data-aos="fade-up">1. Предмет Соглашения</h2>
            <p data-aos="fade-up">
                Компания предоставляет Пользователю доступ к использованию сайта
                <strong><?= $fullDomain ?></strong> и его функционала, включая, но не ограничиваясь: доступ к
                <strong>инновационным технологиям</strong>, обучающим материалам блога, экспертным консультациям и инструментам 
                автоматизации (далее — «Услуги»). Настоящее Соглашение регулирует все аспекты
                взаимодействия Пользователя с нашей платформой в рамках законодательства <strong>Франции и ЕС</strong>.
            </p>

            <h2 data-aos="fade-up">2. Обязанности и права Пользователя</h2>
            <p data-aos="fade-up">
                Вы обязуетесь использовать сайт исключительно в законных и личных
                целях. При взаимодействии с <strong><?= $domainTitle ?></strong> 
                <strong>запрещается</strong>:
            </p>
            <ul data-aos="fade-up">
                <li>
                    Предпринимать любые действия, которые могут нарушить нормальную
                    работу сайта или привести к перегрузке <strong>передовой цифровой инфраструктуры</strong> <strong><?= $domainTitle ?></strong>.
                </li>
                <li>
                    Использовать сторонние автоматизированные скрипты для сбора данных или несанкционированного доступа к AI-моделям платформы.
                </li>
                <li>
                    Предоставлять недостоверную информацию при регистрации на бесплатную консультацию.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Интеллектуальная собственность</h2>
            <p data-aos="fade-up">
                Весь контент, размещенный на сайте <strong><?= $fullDomain ?></strong>, включая программный код визуализаций <strong>Three.js</strong>, текстовые стратегии и логотипы, является объектом интеллектуальной собственности Компании. Вам предоставляется ограниченная лицензия на использование Контента в личных целях для оценки перспектив проекта. Любое копирование без письменного разрешения запрещено.
            </p>

            <h2 data-aos="fade-up">4. Ограничение ответственности</h2>
            <p data-aos="fade-up">
                Услуги предоставляются по принципу «как есть». Мы не гарантируем, что внедрение <strong>AI-инструментов</strong> принесет мгновенный результат, так как успех зависит от рыночных условий Франции и индивидуальных параметров вашего бизнеса. Компания не несет ответственности за решения, принятые вами на основе материалов блога о <strong>программах пассивного дохода</strong>.
            </p>

            <h2 data-aos="fade-up">5. Разрешение споров</h2>
            <p data-aos="fade-up">
                Все споры стороны будут стремиться разрешить путем переговоров. В случае невозможности достижения согласия, спор подлежит рассмотрению в судах <strong>Парижа, Франция</strong>, в соответствии с действующим правом Европейского Союза.
            </p>

            <h2 data-aos="fade-up">6. Контактная информация</h2>
            <p data-aos="fade-up">
                Если у вас возникли вопросы, связанные с экспертной поддержкой на всех этапах или данными Условиями:
                <br><br>
                <strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480318">+33 1 89 48 03 18</a><br>
                <strong>Адрес:</strong> 75008, Rue du Faubourg Saint-Honoré, Paris, France
            </p>

            <div class="pages-footer" data-aos="fade-up" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255, 154, 68, 0.1);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Редакция от: 4 Марта 2026</p>
            </div>
        </div>
    </section>
</main>

    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#hero" class="logo footer__logo">
                    <span class="logo__dot"></span>
                    <?= $domainTitle ?>
                </a>
                <p class="footer__description">
                    Создаем интеллект, который вдохновляет. Передовая цифровая инфраструктура для ваших амбиций.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Навигация</h4>
                <ul class="footer__list">
                    <li><a href="./#hero">Главная</a></li>
                    <li><a href="./#tech">Технологии</a></li>
                    <li><a href="./#cases">Кейсы</a></li>
                    <li><a href="./#blog">Блог</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Документы</h4>
                <ul class="footer__list">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contacts">
                    <li>
                        <i data-lucide="phone" class="icon-sm"></i>
                        <a href="tel:+33189480318">+33 1 89 48 03 18</a>
                    </li>
                    <li>
                        <i data-lucide="mail" class="icon-sm"></i>
                        <a href="mailto:hello@<?= $fullDomain ?>">hello@
                            <?= $fullDomain ?>
                        </a>
                    </li>
                    <li>
                        <i data-lucide="map-pin" class="icon-sm"></i>
                        <span>75008, Rue du Faubourg Saint-Honoré, Paris, France</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="container footer__bottom">
            <p>&copy;
                2026
                <?= $domainTitle ?>. Платформа года в сфере AI-инструментов.
            </p>
        </div>
    </footer>
<div class="cookie-popup" id="cookie-popup">
    <div class="cookie-popup__content">
        <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie
                политике</a>.</p>
        <button class="btn btn--primary" id="cookie-accept">Принять</button>
    </div>
</div>

<div class="mobile-menu" id="mobile-menu">
    <ul class="mobile-menu__list">
        <li><a href="./#hero" class="mobile-link">Главная</a></li>
        <li><a href="./#tech" class="mobile-link">Технологии</a></li>
        <li><a href="./#cases" class="mobile-link">Кейсы</a></li>
        <li><a href="./#blog" class="mobile-link">Блог</a></li>
        <li><a href="./#about" class="mobile-link">О нас</a></li>
        <li><a href="./#contact" class="mobile-link btn btn--primary">Связаться</a></li>
    </ul>
</div>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

<script src="script.js"></script>
</body>

</html>