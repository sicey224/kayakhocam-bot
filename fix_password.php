<?php
try {
    $dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
    $pdo = new PDO($dsn, 'kayakh_skihub', 'SkiHub2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    // Doğru (Bcrypt) formattaki hash'i üret
    $hash = password_hash('SkiHub2026!', PASSWORD_BCRYPT, ['cost' => 12]);

    // Kullanıcıya bu şifreyi ata
    $pdo->exec("UPDATE admin_users SET password_hash = '$hash' WHERE email = 'admin@kayakhocam.com'");

    echo "Sifre Guncellendi!\n";

} catch (Exception $e) {
    echo "Hata: " . $e->getMessage();
}
