<?php require_once 'Server.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакт - Мучное Счастье</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Шапка сайта -->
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

    <main class="container">
        <h1 class="page-title">Контакт</h1>

        <div class="contact-layout">
            <div class="contact-map">
                <img src="img/map.jpg">
            </div>

            <div class="contact-info">
                <h2 class="contact-subtitle">Доставка</h2>
                <ul class="contact-delivery-list">
                    <li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
                    <li>Lorem Ipsum is simply dummy text of the printing and typesetting industry.</li>
                </ul>

                <h2 class="contact-subtitle">Обратная связь</h2>
                <form action="feedback.php" method="post" class="contact-form">
                    <input type="tel" name="phone" placeholder="Номер телефона" class="contact-input" required>
                    <input type="text" name="name" placeholder="Имя" class="contact-input" required>
                    <textarea name="message" placeholder="Сообщение" class="contact-input contact-textarea" required></textarea>
                    <button type="submit" class="btn btn--primary">Отправить</button>
                </form>
            </div>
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
<script src="script.js"></script>
</body>
</html>