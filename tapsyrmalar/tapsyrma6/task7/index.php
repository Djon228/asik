<?php
// 7-TAPSYRMA. PHP + MySQL CRUD
require "db.php";

$employees = $pdo->query("SELECT * FROM employees ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$highSalary = $pdo->query("SELECT * FROM employees WHERE zhalaky > 300000")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>7-tapsyrma</title>
    <style>
        table { border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 8px; }
    </style>
</head>
<body>
    <h2>Қызметкерлер</h2>

    <a href="add.php">Қызметкер қосу</a>

    <h3>Барлық қызметкерлер</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Аты</th>
            <th>Мамандығы</th>
            <th>Жалақы</th>
            <th>Әрекет</th>
        </tr>

        <?php foreach ($employees as $employee): ?>
            <tr>
                <td><?= $employee["id"] ?></td>
                <td><?= htmlspecialchars($employee["aty"]) ?></td>
                <td><?= htmlspecialchars($employee["mamandygy"]) ?></td>
                <td><?= $employee["zhalaky"] ?></td>
                <td>
                    <a href="edit.php?id=<?= $employee["id"] ?>">Өзгерту</a>
                    <a href="delete.php?id=<?= $employee["id"] ?>">Өшіру</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Жалақысы 300000 теңгеден жоғары</h3>
    <ul>
        <?php foreach ($highSalary as $employee): ?>
            <li><?= htmlspecialchars($employee["aty"]) ?> - <?= $employee["zhalaky"] ?> tenge</li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
