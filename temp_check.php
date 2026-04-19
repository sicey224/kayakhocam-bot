<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
try {
    $dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
    $pdo = new PDO($dsn, 'kayakh_skihub', 'SkiHub2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $stmt = $pdo->query('SELECT * FROM partners');
    $partners = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(["status" => "success", "count" => count($partners), "data" => $partners]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
