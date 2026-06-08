<?php
require "db.php";

$id = (int)$_GET["id"];

$stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
$stmt->execute([$id]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$employee) {
    die("Qyzmetker tabylmady");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $aty = trim($_POST["aty"]);
    $mamandygy = trim($_POST["mamandygy"]);
    $zhalaky = (int)$_POST["zhalaky"];

    if ($aty != "" && $mamandygy != "" && $zhalaky > 0) {
        $stmt = $pdo->prepare("UPDATE employees SET aty = ?, mamandygy = ?, zhalaky = ? WHERE id = ?");
        $stmt->execute([$aty, $mamandygy, $zhalaky, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Ozgertu</title>
</head>
<body>
    <h2>Қызметкерді өшіру</h2>

    <form method="post">
        <label>Aty:</label><br>
        <input type="text" name="aty" value="<?= htmlspecialchars($employee["aty"]) ?>"><br><br>

        <label>Mamandygy:</label><br>
        <input type="text" name="mamandygy" value="<?= htmlspecialchars($employee["mamandygy"]) ?>"><br><br>

        <label>Zhalaky:</label><br>
        <input type="number" name="zhalaky" value="<?= $employee["zhalaky"] ?>"><br><br>

        <button type="submit">Saqtau</button>
    </form>

    <a href="index.php">Artqa</a>
</body>
</html>
