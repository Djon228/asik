<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aty = trim($_POST["aty"]);
    $mamandygy = trim($_POST["mamandygy"]);
    $zhalaky = (int)$_POST["zhalaky"];

    if ($aty != "" && $mamandygy != "" && $zhalaky > 0) {
        $stmt = $pdo->prepare("INSERT INTO employees (aty, mamandygy, zhalaky) VALUES (?, ?, ?)");
        $stmt->execute([$aty, $mamandygy, $zhalaky]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Qosu</title>
</head>
<body>
    <h2>Қызметкер қосу</h2>

    <form method="post">
        <label>Аты:</label><br>
        <input type="text" name="aty"><br><br>

        <label>Мамандығы:</label><br>
        <input type="text" name="mamandygy"><br><br>

        <label>Жалақы:</label><br>
        <input type="number" name="zhalaky"><br><br>

        <button type="submit">Қосу</button>
    </form>

    <a href="index.php">Aртқа</a>
</body>
</html>
