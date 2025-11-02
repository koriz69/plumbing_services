<?php
require 'bd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $topic = trim($_POST['topic']);
    $message = trim($_POST['message']);

    if (empty($name) || empty($phone) || empty($email)) {
        die('Ошибка: обязательные поля не заполнены.');
    }

    $stmt = $pdo->prepare("INSERT INTO applications (type, name, phone, email, topic, message, created_at) 
                          VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->execute(['consultation', $name, $phone, $email, $topic, $message]);

    header('Location: success.php?name=' . urlencode($name));
    exit;
}
?>