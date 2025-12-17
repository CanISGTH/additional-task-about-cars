<?php
require_once 'database.php';

$query = $_GET['query'] ?? '';
$results = [];

if (!empty($query)) {
    $searchQuery = '%' . $query . '%';
    $stmt = $pdo->prepare("SELECT id, brand, model, year, mileage FROM cars WHERE brand LIKE ? OR model LIKE ? ORDER BY brand, model");
    $stmt->execute([$searchQuery, $searchQuery]);
    $results = $stmt->fetchAll();
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Поиск автомобилей</title>
    <style>
        td,th {padding: 10px;}
    </style>
</head>
<body>
    <h1>Поиск автомобилей</h1>
    
    <form method="GET" action="search.php">
        <input type="text" name="query" value="<?= $query ?>" placeholder="Введите марку или модель" required>
        <button type="submit">Искать</button>
        <a href="index.php">Вернуться к списку</a>
    </form>
    
    <?php if (!empty($query)): ?>
        <h2>Результаты поиска для "<?= $query ?>":</h2>
        
        <?php if (count($results) > 0): ?>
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
                <?php foreach ($results as $car): ?>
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
        <?php else: ?>
        <p>По запросу "<?= $query ?>" ничего не найдено.</p>
        <?php endif; ?>
        
        <p>Найдено автомобилей: <?= count($results) ?></p>
    <?php endif; ?>
    
    <p><a href="index.php">Вернуться к полному списку</a></p>
</body>
</html>