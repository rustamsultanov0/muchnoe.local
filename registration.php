<?php require_once 'Server.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация — Мучное Счастье</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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
    </div>
</header>

<main class="container">
    <h1 class="page-title">Регистрация</h1>
    <form action="registration_handler.php" method="post" class="contact-form">
        <input type="tel" name="phone" placeholder="Номер телефона" class="contact-input" required>
        <input type="password" name="password" placeholder="Пароль" class="contact-input" required>
        <input type="password" name="password2" placeholder="Повтор пароля" class="contact-input" required>
        <button type="submit" class="btn btn--primary">Зарегистрироваться</button>
    </form>
    <p style="margin-top:20px;">Уже есть аккаунт? <a href="login.php">Войти</a></p>
</main>
</body>
</html>