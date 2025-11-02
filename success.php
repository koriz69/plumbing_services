<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Спасибо за заявку!</title>
</head>
<body>
    <h2>Спасибо, <?= htmlspecialchars($_GET['name'] ?? 'Гость') ?>!</h2>
    <p>Мы свяжемся с вами в ближайшее время.</p>
    <a href="index.php">Вернуться на сайт</a>
</body>
</html>