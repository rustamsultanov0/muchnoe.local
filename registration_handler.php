<?php
require_once 'Server.php';

$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

if ($password !== $password2) {
    echo "Пароли не совпадают";
    exit;
}

$check = $pdo->prepare("SELECT * FROM users WHERE Phone = ?");
$check->execute([$phone]);

if ($check->fetch()) {
    echo "Пользователь с таким телефоном уже существует";
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

$insert = $pdo->prepare("INSERT INTO users (ID_Access_rights, Phone, Password) VALUES (2, ?, ?)");
$insert->execute([$phone, $hash]);

redir('login.php');
?>