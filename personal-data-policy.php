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
            <h1 data-aos="fade-up">Политика касаемо обработки персональных данных</h1>

            <h2 data-aos="fade-up">1. Общие положения</h2>
            <p data-aos="fade-up">
                Настоящая политика обработки персональных данных (далее —
                «Политика») определяет порядок и условия обработки персональных
                данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                устанавливает меры по обеспечению безопасности этих данных в соответствии с европейским регламентом GDPR.
            </p>
            <p data-aos="fade-up">
                1.1. Важнейшей целью Оператора является соблюдение прав и свобод человека при
                обработке его персональных данных, включая защиту прав на неприкосновенность частной жизни и профессиональную тайну в рамках предоставления услуг по разработке AI-решений.
            </p>
            <p data-aos="fade-up">
                1.2. Настоящая Политика применяется ко всей информации, которую
                Оператор может получить о посетителях (далее — «Пользователи»)
                веб-сайта <strong><?= $fullDomain ?></strong>.
            </p>

            <h2 data-aos="fade-up">2. Основные понятия</h2>
            <ul data-aos="fade-up">
                <li>
                    <strong>Веб-сайт</strong> — совокупность материалов и программного кода (включая скрипты <strong>Three.js</strong>), 
                    обеспечивающих доступность платформы по адресу <strong><?= $fullDomain ?></strong>.
                </li>
                <li><strong>Пользователь</strong> — любой посетитель веб-сайта.</li>
                <li>
                    <strong>Персональные данные</strong> — любая информация,
                    относящаяся прямо или косвенно к Пользователю.
                </li>
                <li>
                    <strong>Безопасность данных</strong> — защищенность
                    информации от неправомерного доступа, изменения или уничтожения.
                </li>
            </ul>

            <h2 data-aos="fade-up">3. Данные, которые мы обрабатываем</h2>
            <p data-aos="fade-up">Оператор может обрабатывать следующие категории данных:</p>
            <ul data-aos="fade-up">
                <li>
                    <strong>Персональные данные, предоставляемые Пользователем:</strong>
                    <ul>
                        <li>Фамилия, имя, отчество;</li>
                        <li>Адрес электронной почты (Email);</li>
                        <li>Номера телефонов (валидация по стандартам <strong>Франции</strong>).</li>
                    </ul>
                </li>
                <li>
                    <strong>Данные, собираемые автоматически:</strong>
                    <ul>
                        <li>
                            Обезличенные данные о посетителях (файлы «cookie»), собираемые через Google Analytics. 
                            Это включает IP-адрес, тип браузера и параметры устройства для корректного отображения AI-визуализаций.
                        </li>
                    </ul>
                </li>
            </ul>

            <h2 data-aos="fade-up">4. Цели обработки</h2>
            <ul data-aos="fade-up">
                <li>Предоставление доступа к консалтинговым материалам блога про AI-ассистентов.</li>
                <li>Установление обратной связи для обсуждения стратегий роста и внедрения инновационных технологий.</li>
                <li>Заключение договоров на экспертные услуги в рамках юрисдикции <strong>Франции и ЕС</strong>.</li>
                <li>Информирование о новых практиках пассивного дохода через Email-рассылки (с правом отказа в любой момент).</li>
            </ul>

            <h2 data-aos="fade-up">5. Порядок сбора и защиты</h2>
            <p data-aos="fade-up">
                Оператор обеспечивает конфиденциальность данных и принимает технические меры защиты, исключающие доступ третьих лиц. 
                Мы используем современные протоколы шифрования, чтобы ваша переписка по вопросам <strong>инновационной цифровой инфраструктуры</strong> оставалась защищенной.
            </p>

            <h2 data-aos="fade-up">6. Контактная информация</h2>
            <p data-aos="fade-up">
                Для отзыва согласия на обработку данных или получения разъяснений, пожалуйста, свяжитесь с нами:
                <br><br>
                <strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480318">+33 1 89 48 03 18</a><br>
                <strong>Адрес:</strong> 75008, Rue du Faubourg Saint-Honoré, Paris, France
            </p>
            
            <div class="pages-footer" data-aos="fade-up" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255, 154, 68, 0.1);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Актуально на: 4 Марта 2026</p>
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