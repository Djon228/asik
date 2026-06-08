<?php
// 6-TAPSYRMA. PHP + Array

$tauarlar = [
    ["atauy" => "Компьютер", "bagasy" => 350000, "sany" => 5],
    ["atauy" => "Пернетақта", "bagasy" => 5000, "sany" => 20],
    ["atauy" => "Құлаққап", "bagasy" => 12000, "sany" => 0],
    ["atauy" => "Тінтуір", "bagasy" => 90000, "sany" => 3]
];

$zhalpySoma = 0;
$enQymbat = $tauarlar[0];

foreach ($tauarlar as $tauar) {
    $zhalpySoma = $zhalpySoma + ($tauar["bagasy"] * $tauar["sany"]);

    if ($tauar["bagasy"] > $enQymbat["bagasy"]) {
        $enQymbat = $tauar;
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>6-tapsyrma</title>
    <style>
        table { border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; }
    </style>
</head>
<body>
    <h2>Дүкен</h2>

    <table>
        <tr>
            <th>Аты</th>
            <th>Бағасы</th>
            <th>Саны</th>
        </tr>

        <?php foreach ($tauarlar as $tauar): ?>
            <tr>
                <td><?= $tauar["atauy"] ?></td>
                <td><?= $tauar["bagasy"] ?></td>
                <td><?= $tauar["sany"] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Саны 0-ден жоғары тауарларr</h3>
    <ul>
        <?php foreach ($tauarlar as $tauar): ?>
            <?php if ($tauar["sany"] > 0): ?>
                <li><?= $tauar["atauy"] ?> - <?= $tauar["sany"] ?> dana</li>
            <?php endif; ?>
        <?php endforeach; ?>
    </ul>

    <p>Жалпы сома: <?= $zhalpySoma ?> tenge</p>
    <p>Eң қымбат тауар: <?= $enQymbat["atauy"] ?>, bagasy <?= $enQymbat["bagasy"] ?> tenge</p>
</body>
</html>
