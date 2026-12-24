<?php require_once 'Server.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Мучное Счастье</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Шапка сайта -->
    <header class="header">
        <div class="container header__container">
            <!-- логотип / текст -->
            <a href="index.php" class="header__logo">
                Мучное Счастье
            </a>
            <!-- Кнопки -->
            <nav class="header__nav">
                <ul class="header__nav-list">
                    <li><a href="index.php#menu">Меню</a></li>
                    <li><a href="about.php">О нас</a></li>
                    <li><a href="index.php#news">Новости</a></li>
                    <li><a href="contact.php">Связаться</a></li>
                    <?php if (isAdmin()): ?>
                        <li><a href="add_product.php">Добавить товар</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
            <!-- Иконки -->
                <div class="header__icons">
                    <?php if ($USER): ?>
                        
                        <a href="logout.php" class="header__icon-btn" title="Выйти">
                            <img src="img/user-icon.svg" alt="Профиль">
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="header__icon-btn">
                            <img src="img/user-icon.svg" alt="Профиль">
                        </a>
                    <?php endif; ?>

                    <a href="cart.php" class="header__icon-btn">
                        <img src="img/cart-icon.svg" alt="Корзина">
                    </a>

                    <a href="#" class="header__icon-btn">
                        <img src="img/search-icon.svg" alt="Поиск">
                    </a>
                </div>
        </div>
    </header>
    <!-- Главное -->
    <main>
        <section class="intro">
            <div class="container intro__container">
                
                <div class="intro__image-wrapper">
                    <img src="img/hero-bg.jpg" class="intro__image">
                    <div class="intro__image-description">
                        <p>Фруктовые тарталетки и шоколадные пирожные в ассортименте</p>
                        <a href="#" class="btn btn--white">Смотреть</a>
                    </div>
                </div>

                <div class="intro__content">
                    <h1 class="intro__title">Московская<br>Уютная пекарня</h1>
                    <p class="intro__subtitle">ВКУС ПИРОГА СДЕЛАЕТ ВАШ<br>ДЕНЬ НЕЗАБЫВАЕМЫМ</p>
                    <p class="intro__hours">Открыты с 7:00 - 22:00</p>

                    <!-- Строка поиска -->
                    <form class="intro__search">
                        <input type="text" class="intro__search-input" placeholder="Введите свой адрес">
                        <button type="submit" class="intro__search-btn">
                            <img src="img/search-icon.svg">
                        </button>
                    </form>
                </div>

            </div>
        </section>
        <!-- Меню -->
        <section class="menu" id="menu">
            <div class="container">
                <h2 class="section-title">Меню</h2>
                
                <!-- Фильтры -->
                <div class="menu__filters">
                    <a href="index.php#menu" class="filter-btn <?= $cat === 0 ? 'active' : '' ?>">Все</a>
                    <a href="index.php?category=1#menu" class="filter-btn <?= $cat === 1 ? 'active' : '' ?>">Хлеб</a>
                    <a href="index.php?category=2#menu" class="filter-btn <?= $cat === 2 ? 'active' : '' ?>">Выпечка</a>
                    <a href="index.php?category=3#menu" class="filter-btn <?= $cat === 3 ? 'active' : '' ?>">Десерты</a>
                </div>

                <!-- Сетка карточек товаров -->
                <div class="menu__grid">
                    <?php
                    $cat = (int)($_GET['category'] ?? 0);
                    $sql = "SELECT p.*, c.Name AS Category
                            FROM products p
                            JOIN category c ON p.ID_Category = c.ID_Category";
                    if ($cat > 0) {
                        $sql .= " WHERE p.ID_Category = " . $cat;
                    }
                    $products = $pdo->query($sql)->fetchAll();

                    foreach ($products as $product): ?>
                        <article class="product-card">
                            <img src="<?= htmlspecialchars($product['Image']) ?>" alt="<?= htmlspecialchars($product['Name']) ?>" class="product-card__img">
                            <div class="product-card__content">
                                <h3 class="product-card__title"><?= htmlspecialchars($product['Name']) ?></h3>
                                <p class="product-card__desc"><?= htmlspecialchars($product['Description']) ?></p>
                                <form action="add_to_cart.php" method="get" class="product-card__form">
                                    <input type="hidden" name="id" value="<?= $product['ID_Product'] ?>">
                                    <input type="number" name="count" min="1" max="20" value="1" class="qty-input" aria-label="Количество">
                                    <button type="submit" class="btn btn--card">В корзину</button>
                                </form>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <!-- Новости -->
        <section class="news" id="news">
            <div class="container">
                <h2 class="section-title">Последние новости</h2>
                
                <div class="news__grid">
                    <article class="news-card">
                        <img src="img/news1.jpg" class="news-card__img">
                        <div class="news-card__content">
                            <h3 class="news-card__month">Декабрь</h3>
                            <p class="news-card__desc">Обновления меню</p>
                            <button class="btn btn--white">Перейти</button>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="img/news2.jpg" class="news-card__img">
                        <div class="news-card__content">
                            <h3 class="news-card__month">Ноябрь</h3>
                            <p class="news-card__desc">Обновления меню</p>
                            <button class="btn btn--white">Перейти</button>
                        </div>
                    </article>

                    <article class="news-card">
                        <img src="img/news3.jpg" class="news-card__img">
                        <div class="news-card__content">
                            <h3 class="news-card__month">Октябрь</h3>
                            <p class="news-card__desc">Обновления меню</p>
                            <button class="btn btn--white">Перейти</button>
                        </div>
                    </article>
                </div>

                <!-- Блок подписки -->
                 <p class="subscribe__text">Присоединяйтесь к нашей рассылке<br>по электронной почте, чтобы<br>получать эксклюзивные<br>предложения и последние новости.</p>
                <form class="subscribe__form" action="subscribe.php" method="post">
                    <input type="email" name="email" placeholder="Введите свой адрес" class="subscribe__input" required>
                    <button type="submit" class="subscribe__btn">&rarr;</button>
                </form>
            </div>
        </section>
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