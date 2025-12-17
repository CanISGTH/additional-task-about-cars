<?php
require_once 'database.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    echo "Автомобиль не найден!";
    exit();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $car['brand'] . ' ' . $car['model'] ?></title>
</head>
<body>
    <h1><?= $car['brand'] . ' ' . $car['model'] ?></h1>
    
    <p><strong>Марка:</strong> <?= $car['brand'] ?></p>
    <p><strong>Модель:</strong> <?= $car['model'] ?></p>
    <p><strong>Год выпуска:</strong> <?= $car['year'] ?></p>
    <p><strong>Пробег:</strong> <?= number_format($car['mileage'], 0, '', ' ') ?> км</p>
    <p><strong>Дата добавления:</strong> <?= date('d.m.Y H:i', strtotime($car['created_at'])) ?></p>
    
    <?php if (!empty($car['description'])): ?>
    <p><strong>Описание:</strong><br><?= nl2br($car['description']) ?></p>
    <?php endif; ?>
    
    <p>
        <a href="edit.php?id=<?= $car['id'] ?>">Редактировать</a> | 
        <a href="delete.php?id=<?= $car['id'] ?>">Удалить</a> | 
        <a href="index.php">Назад к списку</a>
    </p>
</body>
</html>