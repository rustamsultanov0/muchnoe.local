<?php require_once 'Server.php';
if (!isAdmin()) {
    redir('index.php');
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить товар</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="container">
    <h1 class="page-title">Добавить товар</h1>
    <form action="create_product.php" method="post" enctype="multipart/form-data" class="contact-form">
        <input type="file" name="file" class="contact-input" required>
        <input type="text" name="title" placeholder="Название" class="contact-input" required>
        <input type="text" name="description" placeholder="Описание" class="contact-input" required>
        <input type="number" name="price" placeholder="Цена" class="contact-input" required>
        <input type="number" name="weight" placeholder="Вес" class="contact-input" required>
        <select name="category" class="contact-input">
            <option value="1">Хлеб</option>
            <option value="2">Выпечка</option>
            <option value="3">Десерты</option>
        </select>
        <button type="submit" class="btn btn--primary">Создать</button>
    </form>
</main>
</body>
</html>