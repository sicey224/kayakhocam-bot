<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    $dsn = 'mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4';
    $pdo = new PDO($dsn, 'kayakh_skihub', 'SkiHub2026!', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $hash = password_hash('SkiHub2026!', PASSWORD_BCRYPT, ['cost' => 12]);

    $pdo->exec("DELETE FROM admin_users WHERE username = 'admin'");

    $stmt = $pdo->prepare(
        "INSERT INTO admin_users (username, email, password_hash, role) VALUES (?,?,?,?)"
    );
    $stmt->execute(['admin', 'admin@kayakhocam.com', $hash, 'admin']);

    echo '<h2>Admin olusturuldu!</h2>';
    echo '<p>Email: admin@kayakhocam.com</p>';
    echo '<p>Sifre: SkiHub2026!</p>';
    echo '<p><a href="/panel/">Panele git</a></p>';
    unlink(__FILE__);
    echo '<p>Bu dosya silindi.</p>';

} catch (Exception $e) {
    echo 'HATA: ' . $e->getMessage();
}
