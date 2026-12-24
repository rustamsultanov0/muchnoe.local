<?php
require_once 'Server.php';

$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

$query = $pdo->prepare("SELECT * FROM users WHERE Phone = ?");
$query->execute([$phone]);
$user = $query->fetch();

if (!$user) {
    echo "Пользователя не существует";
    exit;
}

$ok = false;
if (str_starts_with($user['Password'], '$2y$')) {
    $ok = password_verify($password, $user['Password']);
} else {
    $ok = ($password === $user['Password']);
}

if ($ok) {
    $_SESSION['USER'] = $user;
    redir('index.php');
} else {
    echo "Неверный пароль";
}
?>