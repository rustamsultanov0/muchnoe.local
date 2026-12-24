<?php
require_once 'Server.php';

$id = (int)($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';
$count = (int)($_POST['count'] ?? 1);
$count = max(1, min(20, $count));

if ($id > 0 && isset($_SESSION['cart'][$id])) {
    if ($action === 'remove') {
        unset($_SESSION['cart'][$id]);
    } elseif ($action === 'plus') {
        $_SESSION['cart'][$id] = min(20, ($_SESSION['cart'][$id] ?? 0) + 1);
    } elseif ($action === 'minus') {
        $_SESSION['cart'][$id] = max(1, ($_SESSION['cart'][$id] ?? 1) - 1);
    } else {
        $_SESSION['cart'][$id] = $count;
    }
}

redir('cart.php');
?>