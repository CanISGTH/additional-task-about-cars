<?php
require_once 'database.php';

$errors = [];
$success = false;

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
            $stmt = $pdo->prepare("INSERT INTO cars (brand, model, year, mileage, description) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$brand, $model, $year, $mileage ?: 0, $description]);
            $success = true;
            $lastId = $pdo->lastInsertId();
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
    <title>Добавить автомобиль</title>
    <style>
        form{
            display: flex;
            flex-direction: column;
            gap: 10px;
        
        }
    </style>
</head>
<body>
    <h1>Добавить новый автомобиль</h1>
    
    <?php if ($success): ?>
        <p style="color: green;">Автомобиль успешно добавлен!</p>
        <p>
            <a href="view.php?id=<?= $lastId ?>">Просмотреть</a> | 
            <a href="index.php">К списку</a> | 
            <a href="add.php">Добавить еще</a>
        </p>
    <?php endif; ?>
    
    <?php if (!empty($errors)): ?>
        <div style="color: red;">
            <?php foreach ($errors as $error): ?>
                <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <?php if (!$success): ?>
    <form method="POST" action="">
        <div>
            <label>Марка *:</label><br>
            <input type="text" name="brand" value="<?= htmlspecialchars($_POST['brand'] ?? '') ?>" required>
        </div>
        
        <div>
            <label>Модель *:</label><br>
            <input type="text" name="model" value="<?= htmlspecialchars($_POST['model'] ?? '') ?>" required>
        </div>
        
        <div>
            <label>Год выпуска *:</label><br>
            <input type="number" name="year" value="<?= htmlspecialchars($_POST['year'] ?? '') ?>" min="1900" required>
        </div>
        
        <div>
            <label>Пробег (км):</label><br>
            <input type="number" name="mileage" value="<?= htmlspecialchars($_POST['mileage'] ?? '') ?>" min="0">
        </div>
        
        <div>
            <label>Описание:</label><br>
            <textarea name="description" rows="5"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        
        <div><button type="submit">Добавить</button></div>
    </form>
    <?php endif; ?>
    
    <p><a href="index.php">Вернуться к списку</a></p>
</body>
</html>