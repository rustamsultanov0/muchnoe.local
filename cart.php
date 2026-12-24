<?php require_once 'Server.php'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Корзина — Мучное Счастье</title>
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
    <h1 class="page-title">Корзина</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <p>Корзина пуста. <a href="index.php#menu">Перейти в меню</a></p>
    <?php else: ?>
        <?php
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM products WHERE ID_Product IN ($placeholders)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        $total = 0;
        ?>

        <div class="menu__grid">
            <?php foreach ($products as $product): ?>
                <?php
                $count = $_SESSION['cart'][$product['ID_Product']];
                $sum = $product['Price'] * $count;
                $total += $sum;
                ?>
                <article class="product-card">
                    <img src="<?= htmlspecialchars($product['Image']) ?>" alt="<?= htmlspecialchars($product['Name']) ?>" class="product-card__img">
                    <div class="product-card__content">
                        <h3 class="product-card__title"><?= htmlspecialchars($product['Name']) ?></h3>
                        <form action="update_cart.php" method="post" class="cart-qty-form">
                            <input type="hidden" name="id" value="<?= $product['ID_Product'] ?>">
                            <button type="submit" name="action" value="minus" class="qty-btn">−</button>
                            <input type="number" name="count" value="<?= $count ?>" min="1" max="20" class="qty-input">
                            <button type="submit" name="action" value="plus" class="qty-btn">+</button>
                            <button type="submit" name="action" value="remove" class="qty-btn qty-btn--remove">Удалить</button>
                        </form>
                        <div class="product-card__bottom">
                            <span class="product-card__price"><?= number_format($sum, 0, '', ' ') ?> руб.</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <h2 class="section-title" style="margin-top:40px;">Итого: <?= number_format($total, 0, '', ' ') ?> руб.</h2>

        <?php if ($USER): ?>
            <form action="create_order.php" method="post" class="contact-form" style="max-width:500px;">
                <input type="text" name="address" placeholder="Адрес доставки" class="contact-input" required>
                <button type="submit" class="btn btn--primary">Оформить заказ</button>
            </form>
        <?php else: ?>
            <p>Чтобы оформить заказ, <a href="login.php">войдите</a> или <a href="registration.php">зарегистрируйтесь</a>.</p>
        <?php endif; ?>
    <?php endif; ?>
</main>
</body>
</html>