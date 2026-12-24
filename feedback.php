<?php
require_once 'Server.php';

$phone = trim($_POST['phone'] ?? '');
$name = trim($_POST['name'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($phone === '' || $name === '' || $message === '') {
    echo "Заполните все поля";
    exit;
}

$insert = $pdo->prepare("INSERT INTO feedback (Phone, Name, Message) VALUES (?, ?, ?)");
$insert->execute([$phone, $name, $message]);

redir('contact.php');

?>