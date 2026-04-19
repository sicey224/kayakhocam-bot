<?php
error_reporting(E_ALL); ini_set('display_errors', 1);
$dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
$pdo = new PDO($dsn, "kayakh_skihub", "SkiHub2026!", [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

try {
    $pdo->prepare('DELETE FROM instructors WHERE id = ?')->execute([$_GET['id'] ?? 0]);
    echo "DELETED";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage();
}
