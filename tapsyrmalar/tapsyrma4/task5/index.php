<?php
// 5-TAPSYRMA. HTML + PHP

$name = "";
$result = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["aty"]);
    $baga1 = $_POST["baga1"];
    $baga2 = $_POST["baga2"];
    $baga3 = $_POST["baga3"];

    if ($name == "" || $baga1 == "" || $baga2 == "" || $baga3 == "") {
        $error = "Barlyq oristi toltyrynyz";
    } else {
        $bagalar = [(int)$baga1, (int)$baga2, (int)$baga3];
        $ortasha = array_sum($bagalar) / count($bagalar);
        $enZhogary = max($bagalar);

        $result = "Студент: $name<br>";
        $result .= "Орташа баға: $ortasha<br>";
        $result .= "Ең жоғары баға: $enZhogary";
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>5-tapsyrma</title>
</head>
<body>
    <h2>Студент бағасы</h2>

    <form method="post">
        <label>Аты:</label><br>
        <input type="text" name="aty" value="<?= htmlspecialchars($name) ?>"><br><br>

        <label>1-баға:</label><br>
        <input type="number" name="baga1"><br><br>

        <label>2-баға:</label><br>
        <input type="number" name="baga2"><br><br>

        <label>3-баға:</label><br>
        <input type="number" name="baga3"><br><br>

        <button type="submit">Есептеу</button>
    </form>

    <?php if ($error != ""): ?>
        <p style="color:red;"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($result != ""): ?>
        <p><?= $result ?></p>
    <?php endif; ?>
</body>
</html>
