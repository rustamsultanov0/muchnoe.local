<?php
require_once 'Server.php';

if (!$USER) {
    redir('login.php');
}

$address = trim($_POST['address'] ?? '');
$cart = $_SESSION['cart'] ?? [];

if ($address === '' || empty($cart)) {
    redir('cart.php');
}

$firstCartId = null;

foreach ($cart as $productId => $count) {
    $insert = $pdo->prepare("
        INSERT INTO shopping_cart (ID_Users, ID_Product, Count)
        VALUES (?, ?, ?)
    ");
    $insert->execute([$USER['ID_Users'], $productId, $count]);

    if ($firstCartId === null) {
        $firstCartId = $pdo->lastInsertId();
    }
}

$order = $pdo->prepare("
    INSERT INTO orders (ID_Users, ID_Personal, ID_Shopping_cart, Overriden_address, Order_status)
    VALUES (?, 1, ?, ?, 'Новый')
");
$order->execute([$USER['ID_Users'], $firstCartId, $address]);

unset($_SESSION['cart']);

redir('index.php');
?>