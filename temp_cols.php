<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
$dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
$pdo = new PDO($dsn, "kayakh_skihub", "SkiHub2026!");
$stmt = $pdo->query("SHOW COLUMNS FROM instructors");
$cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
echo json_encode($cols);
