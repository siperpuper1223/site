<?php
require_once 'db.php';

$product = null;

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Карточка товара</title>
</head>
<body>
    <a href="catalog.php">Назад в каталог</a>
    <hr>
    <?php if ($product): ?>
        <h1>Карточка товара</h1>
        <p><b>Артикул (ID):</b> <?php echo $product['id']; ?></p>
        <p><b>Наименование:</b> <?php echo htmlspecialchars($product['title']); ?></p>
        <p><b>Стоимость:</b> <?php echo number_format($product['price'], 2, '.', ' '); ?> руб.</p>
    <?php else: ?>
        <p>Товар не найден!</p>
    <?php endif; ?>
</body>
</html>
