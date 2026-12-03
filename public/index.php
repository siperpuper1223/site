<?php 
require_once 'db.php'; 

$sql = "SELECT * FROM users";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Главная страница</title>
</head>
<body>
    <nav>
        <a href="index.php">Студенты</a> | 
        <a href="catalog.php"><b>Каталог товаров (Самостоятельная работа)</b></a>
    </nav>
    <hr>

    <h1>Список студентов</h1>
    <a href="add.php"><b>Добавить нового студента</b></a>
    <hr>
    <ul>
        <?php
        while($row = $result->fetch_assoc()) {
            echo "<li>";
            echo "<a href='user.php?id=" . $row['id'] . "'>" . htmlspecialchars($row['name']) . "</a>";
            echo "</li>";
        }
        ?>
    </ul>
</body>
</html>

