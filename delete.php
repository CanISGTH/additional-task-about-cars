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
    header('Location: index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirm'])) {
        try {
            $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: index.php?deleted=1');
            exit();
        } catch (PDOException $e) {
            $error = 'Ошибка при удалении: ' . $e->getMessage();
        }
    } else {
        header('Location: view.php?id=' . $id);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Удалить автомобиль</title>
    
</head>
<body>
    <h1 style="color: red;">Удаление автомобиля</h1>
    <p>Марка: <?= $car['brand'] ?></p>
    <p>Модель: <?= $car['model'] ?></p>
    <p>Год выпуска: <?= $car['year'] ?></p>
    <p>Пробег: <?= number_format($car['mileage'], 0, '', ' ') ?> км</p>
    
    <p>Внимание! Это действие нельзя отменить.</p>
    
    <form method="POST" action="">
        <button type="submit" name="confirm" value="1">
            Удалить автомобиль
        </button>
        <button type="submit" name="cancel" value="1">
            Отмена
        </button>
    </form>
</body>
</html>