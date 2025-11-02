<?php
require 'bd.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($name) || empty($phone)) {
        die('Ошибка: все поля обязательны.');
    }

    $stmt = $pdo->prepare("INSERT INTO applications (type, name, phone, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->execute(['order', $name, $phone]);

    header('Location: success.php?name=' . urlencode($name));
}
?>