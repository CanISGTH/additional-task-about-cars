<?php
require_once 'database.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$id = intval($_GET['id']);
$errors = [];
$success = false;

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    echo "Автомобиль не найден!";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $brand = trim($_POST['brand'] ?? '');
    $model = trim($_POST['model'] ?? '');
    $year = trim($_POST['year'] ?? '');
    $mileage = trim($_POST['mileage'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($brand)) $errors[] = 'Марка обязательна';
    if (empty($model)) $errors[] = 'Модель обязательна';
    if (empty($year) || !is_numeric($year) || $year < 1900) $errors[] = 'Некорректный год';
    
    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE cars SET brand = ?, model = ?, year = ?, mileage = ?, description = ? WHERE id = ?");
            $stmt->execute([$brand, $model, $year, $mileage ?: 0, $description, $id]);
            $success = true;
            
            $car['brand'] = $brand;
            $car['model'] = $model;
            $car['year'] = $year;
            $car['mileage'] = $mileage;
            $car['description'] = $description;
            
        } catch (PDOException $e) {
            $errors[] = 'Ошибка сохранения: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать <?= htmlspecialchars($car['brand'] . ' ' . $car['model']) ?></title>
    <style>
        form{
            display: flex;
            flex-direction: column;
            gap: 10px;
            
        }
    </style>
</head>
<body>
    <h1>Редактировать автомобиль</h1>
    
    <?php if ($success): ?>
        <p style="color: green;">Данные успешно обновлены!</p>
        <p>
            <a href="view.php?id=<?= $id ?>">Просмотреть</a> | 
            <a href="index.php">К списку</a>
        </p>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" action="" class="form">
        <div>
            <label>Марка *:</label><br>
            <input type="text" name="brand" value="<?= htmlspecialchars($car['brand']) ?>" required>
        </div>
        
        <div>
            <label>Модель *:</label><br>
            <input type="text" name="model" value="<?= htmlspecialchars($car['model']) ?>" required>
        </div>
        
        <div>
            <label>Год выпуска *:</label><br>
            <input type="number" name="year" value="<?= htmlspecialchars($car['year']) ?>" min="1900" required>
        </div>
        
        <div>
            <label>Пробег (км):</label><br>
            <input type="number" name="mileage" value="<?= htmlspecialchars($car['mileage']) ?>" min="0">
        </div>
        
        <div>
            <label>Описание:</label><br>
            <textarea name="description" rows="5"><?= htmlspecialchars($car['description']) ?></textarea>
        </div>
        
        <div><button type="submit">Сохранить</button></div>
    </form>
    
    <p>
        <a href="view.php?id=<?= $id ?>">Назад к просмотру</a> | 
        <a href="index.php">К списку</a>
    </p>
</body>
</html>