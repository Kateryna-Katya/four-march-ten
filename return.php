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
            <h1 data-aos="fade-up">Политика возврата средств</h1>
            
            <h2 data-aos="fade-up">Условия для оформления возврата</h2>
            <p data-aos="fade-up">
                Вы можете претендовать на полный или частичный возврат средств в
                следующих ситуациях:
            </p>
            <ul data-aos="fade-up">
                <li>
                    <strong>Несоответствие программы описанию:</strong> Если содержание
                    предоставленной консультации или экспертного материала по разработке ботов существенно отличается от программы,
                    заявленной на платформе <strong><?= $domainTitle ?></strong> на момент покупки.
                </li>
                <li>
                    <strong>Технические неисправности с нашей стороны:</strong> При
                    возникновении критических технических проблем на серверах
                    <strong><?= $fullDomain ?></strong>, которые делают доступ к AI-инструментам или сессиям невозможным и не были
                    устранены нашей командой в течение 48 часов.
                </li>
                <li>
                    <strong>Отказ в течение «периода охлаждения»:</strong> В соответствии с законодательством <strong>Франции и ЕС</strong>, вы
                    имеете право отказаться от услуги в течение 14 календарных
                    дней с момента оплаты, при условии, что вы еще не получили доступ
                    к значительному объему материалов.
                </li>
            </ul>

            <h2 data-aos="fade-up">Процедура запроса на возврат</h2>
            <p data-aos="fade-up">
                Чтобы инициировать процедуру возврата на платформе <strong><?= $domainTitle ?></strong>, пожалуйста, выполните
                следующие шаги:
            </p>
            <ol class="custom-list" data-aos="fade-up">
                <li>
                    Отправьте письмо на наш официальный email: 
                    <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a>.
                </li>
                <li>
                    Укажите тему письма: «Запрос на возврат средств — <?= $domainTitle ?>».
                </li>
                <li>
                    Укажите ваши данные: имя, фамилию и email, использованный при оплате.
                </li>
                <li>
                    Опишите причину возврата, основываясь на одном из пунктов наших условий.
                </li>
                <li>
                    Наша экспертная поддержка рассмотрит запрос и свяжется с вами в течение 3-х рабочих дней.
                </li>
            </ol>

            <h2 data-aos="fade-up">Сроки и способ возврата</h2>
            <p data-aos="fade-up">
                После одобрения запроса возврат денежных средств производится в течение 7–14 рабочих дней. 
                Средства возвращаются тем же способом, которым была совершена транзакция. Обратите внимание, что фактический срок зачисления
                зависит от регламента вашего банка в <strong>Париже</strong> или другом регионе вашего пребывания.
            </p>

            <h2 data-aos="fade-up">Исключения и ограничения</h2>
            <p data-aos="fade-up">Возврат не может быть осуществлен, если:</p>
            <ul data-aos="fade-up">
                <li>Запрос подан по истечении 14 дней с момента оплаты.</li>
                <li>Вы изучили или скачали более 50% предоставленных AI-материалов и стратегий.</li>
                <li>Причиной невозможности доступа являются технические проблемы на стороне пользователя.</li>
                <li>Были нарушены правила использования передовой цифровой инфраструктуры <strong><?= $domainTitle ?></strong>.</li>
            </ul>

            <h2 data-aos="fade-up">Свяжитесь с нами</h2>
            <p data-aos="fade-up">
                По вопросам, связанным с возвратом или условиями наших программ:
                <br><br>
                <strong>Email:</strong> <a href="mailto:hello@<?= $fullDomain ?>">hello@<?= $fullDomain ?></a><br>
                <strong>Телефон:</strong> <a href="tel:+33189480318">+33 1 89 48 03 18</a><br>
                <strong>Адрес:</strong> 75008, Rue du Faubourg Saint-Honoré, Paris, France
            </p>

            <div class="pages-footer" data-aos="fade-up" style="margin-top: 50px; padding-top: 30px; border-top: 1px solid rgba(255, 154, 68, 0.1);">
                <p style="font-size: 0.9rem; opacity: 0.7;">Последнее обновление: 4 Марта 2026</p>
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