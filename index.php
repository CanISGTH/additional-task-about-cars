<?php
require_once ('database.php');

// Получаем список автомобилей
$stmt = $pdo->query("SELECT id, brand, model, year, mileage FROM cars ORDER BY created_at DESC");
$cars = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог автомобилей</title>
    <style>
        td,th {padding: 10px;}
    </style>
</head>
<body>
    <div class="container">
        <h1>Каталог автомобилей</h1>
        
        <!-- Форма поиска -->
        <form method="GET" action="search.php" class="search-form">
            <input type="text" name="query" placeholder="Поиск по марке или модели">
            <button type="submit">Найти</button>
            <a href="add.php" class="btn-add">Добавить авто</a>
        </form>
        
        <!-- Таблица автомобилей -->
        <table >
            <thead>
                <tr>
                    <th>Марка</th>
                    <th>Модель</th>
                    <th>Год</th>
                    <th>Пробег</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cars as $car): ?>
                <tr>
                    <td><?= $car['brand'] ?></td>
                    <td><?= $car['model'] ?></td>
                    <td><?= $car['year'] ?></td>
                    <td><?= number_format($car['mileage'], 0, '', ' ') ?> км</td>
                    <td>
                        <a href="view.php?id=<?= $car['id'] ?>">Просмотр</a>
                        <a href="edit.php?id=<?= $car['id'] ?>">Редактировать</a>
                        <a href="delete.php?id=<?= $car['id'] ?>">Удалить</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>