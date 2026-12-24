<?php
require_once 'Server.php';

$id = (int)($_GET['id'] ?? 0);
$count = (int)($_GET['count'] ?? 1);
$count = max(1, min(20, $count));

if ($id > 0) {
    $current = $_SESSION['cart'][$id] ?? 0;
    $_SESSION['cart'][$id] = min(20, $current + $count);
}

$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';
redir($back);
?>