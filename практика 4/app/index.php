<?php
$host = 'db';
$dbname = 'lampdb';
$user = 'root';
$pass = 'secret';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}

// Создание таблицы, если её нет
$pdo->exec("CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price INT DEFAULT 0
)");

// Добавление
if (isset($_POST['add'])) {
    $stmt = $pdo->prepare("INSERT INTO items (name, price) VALUES (?, ?)");
    $stmt->execute([$_POST['name'], (int)$_POST['price']]);
    header("Location: index.php");
    exit;
}

// Удаление
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM items WHERE id = ?");
    $stmt->execute([(int)$_GET['delete']]);
    header("Location: index.php");
    exit;
}

// Обновление (если переданы параметры)
if (isset($_POST['update'])) {
    $stmt = $pdo->prepare("UPDATE items SET name = ?, price = ? WHERE id = ?");
    $stmt->execute([$_POST['name'], (int)$_POST['price'], (int)$_POST['id']]);
    header("Location: index.php");
    exit;
}

// Получение записи для редактирования
$editItem = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([(int)$_GET['edit']]);
    $editItem = $stmt->fetch(PDO::FETCH_ASSOC);
}

// Чтение всех записей
$items = $pdo->query("SELECT * FROM items ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head><title>CRUD LAMP</title></head>
<body>
<h1>Список товаров</h1>

<!-- Форма добавления / редактирования -->
<form method="post">
    <?php if ($editItem): ?>
        <input type="hidden" name="id" value="<?= $editItem['id'] ?>">
        <input type="text" name="name" value="<?= htmlspecialchars($editItem['name']) ?>" required>
        <input type="number" name="price" value="<?= $editItem['price'] ?>">
        <button type="submit" name="update">Сохранить</button>
        <a href="index.php">Отмена</a>
    <?php else: ?>
        <input type="text" name="name" placeholder="Название" required>
        <input type="number" name="price" placeholder="Цена" value="0">
        <button type="submit" name="add">Добавить</button>
    <?php endif; ?>
</form>

<hr>

<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Название</th><th>Цена</th><th>Действия</th>
    </tr>
    <?php foreach ($items as $item): ?>
    <tr>
        <td><?= $item['id'] ?></td>
        <td><?= htmlspecialchars($item['name']) ?></td>
        <td><?= $item['price'] ?></td>
        <td>
            <a href="?edit=<?= $item['id'] ?>">Ред.</a>
            <a href="?delete=<?= $item['id'] ?>" onclick="return confirm('Удалить?')">Уд.</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
</body>
</html>