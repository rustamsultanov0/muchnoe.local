<?php require_once 'Server.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас - Мучное Счастье</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Шапка -->
    <header class="header">
        <div class="container header__container">
            <a href="index.php" class="header__logo">Мучное Счастье</a>
            <nav class="header__nav">
                <ul class="header__nav-list">
                    <li><a href="index.php#menu">Меню</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <li><a href="index.php#news">Новости</a></li>
                    <li><a href="contact.php">Связаться</a></li>
                </ul>
            </nav>
            <div class="header__icons">
                <button class="header__icon-btn"><img src="img/user-icon.svg"></button>
                <button class="header__icon-btn"><img src="img/cart-icon.svg"></button>
            </div>
        </div>
    </header>

    <!-- Описание -->
    <main class="container">
        <h1 class="page-title">О нас</h1>
        
        <p class="about-text">
            Мучное Счастье - уютная московская пекарня, где каждый день вручную пекут хлеб на закваске, круассаны, пироги и десерты. Мы работаем с 7:00 до 22:00, чтобы свежая выпечка была и к завтраку, и к вечернему чаю.
        </p>

        <div class="about-image-wrapper">
            <img src="img/about-bread.jpg" class="about-image">
        </div>

        <p class="about-text">
            Мы используем натуральные ингредиенты, а тесто подходит без спешки - именно поэтому выпечка получается такой же, как дома. Наши пекари каждый день следят за качеством и обновляют меню по сезонам.
        </p>

        <h2 class="section-title">Почему к нам возвращаются</h2>
        <div class="about__advantages">
            <div class="advantage-card">
                <h3>Свежее каждый день</h3>
                <p>Выпекаем партиями с раннего утра, поэтому хлеб и круассаны всегда горячие.</p>
            </div>
            <div class="advantage-card">
                <h3>Натуральный состав</h3>
                <p>Мука, закваска, масло и начинки - без лишних добавок и красителей.</p>
            </div>
            <div class="advantage-card">
                <h3>Предзаказ</h3>
                <p>Можно оформить заказ на нужное время - к празднику или к завтраку.</p>
            </div>
            <div class="advantage-card">
                <h3>Доставка и самовывоз</h3>
                <p>Привезём по Москве или соберём заказ в удобной точке.</p>
            </div>
        </div>

        <h2 class="section-title">Частые вопросы</h2>
        <div class="faq">
            <details class="faq__item">
                <summary>Как оформить заказ?</summary>
                <p>Добавьте товары в корзину, перейдите на страницу корзины и укажите адрес доставки.</p>
            </details>
            <details class="faq__item">
                <summary>Есть ли доставка по Москве?</summary>
                <p>Да, доставляем по Москве в пределах МКАД. Условия уточняйте на странице Связаться.</p>
            </details>
        </div>
    </main>

    <!-- подвал -->
    <footer class="footer">
        <div class="container footer__container">
            <a href="index.php" class="footer__logo">Мучное Счастье</a>
            <nav class="footer__nav">
                <a href="about.php">О нас</a>
                <a href="contact.php">Связаться</a>
                <a href="index.php">Вверх</a>
            </nav>
            <div class="header__icons">
                <button class="header__icon-btn"><img src="img/search-icon.svg"></button>
                <button class="header__icon-btn"><img src="img/user-icon.svg"></button>
                <button class="header__icon-btn"><img src="img/cart-icon.svg"></button>
            </div>
        </div>
    </footer>
</body>
</html>