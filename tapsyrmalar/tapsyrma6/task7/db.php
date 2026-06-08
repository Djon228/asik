<?php
// 7-TAPSYRMA. PDO arqyly qosylu

$host = "localhost";
$db = "employees_db";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database qatesi: " . $e->getMessage());
}
?>
