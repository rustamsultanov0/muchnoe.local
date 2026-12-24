<?php
require_once 'Server.php';
if (!isAdmin()) {
    redir('index.php');
}

function upload_image($file, $folder) {
    $name = (string)uniqid() . '_' . $file['name'];
    copy($file['tmp_name'], $folder . '/' . $name);
    return $name;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    echo "Ошибка загрузки файла";
    exit;
}

$fileName = upload_image($_FILES['file'], 'img/products');
$title = $_POST['title'];
$description = $_POST['description'];
$price = $_POST['price'];
$weight = $_POST['weight'];
$category = $_POST['category'];

$query = $pdo->prepare("
    INSERT INTO products (ID_Category, Name, Description, Price, Weight, Image)
    VALUES (?, ?, ?, ?, ?, ?)
");
$query->execute([$category, $title, $description, $price, $weight, 'img/products/' . $fileName]);

redir('index.php');
?>