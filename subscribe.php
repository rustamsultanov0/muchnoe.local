<?php
require_once 'Server.php';

$email = trim($_POST['email'] ?? '');

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Некорректный email";
    exit;
}

$check = $pdo->prepare("SELECT * FROM subscribers WHERE Email = ?");
$check->execute([$email]);

if ($check->fetch()) {
    echo "Вы уже подписаны";
    exit;
}

$insert = $pdo->prepare("INSERT INTO subscribers (Email) VALUES (?)");
$insert->execute([$email]);

redir('index.php');

?>