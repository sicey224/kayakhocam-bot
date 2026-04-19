<?php
try {
    $dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
    $pdo = new PDO($dsn, 'kayakh_skihub', 'SkiHub2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    $sql = "
    CREATE TABLE IF NOT EXISTS accounts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(100) NOT NULL,
        password VARCHAR(255),
        status ENUM('active', 'restricted', 'banned') DEFAULT 'active',
        daily_dm_count INT DEFAULT 0,
        is_banned BOOLEAN DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ";
    
    $pdo->exec($sql);
    echo "Accounts tablosu basariyla olusturuldu!\n";

} catch (Exception $e) {
    echo "HATA: " . $e->getMessage();
}
