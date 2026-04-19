<?php
/**
 * SkiHub – Admin Kurulum Script
 * İlk çalıştırmada admin şifresini hash'ler
 * 
 * KULLANIM: php setup.php
 * Kurulum sonrası bu dosyayı SİL!
 */

// DB bağlantısı
$dbConf = require __DIR__ . '/api/config/database.php';
$dsn    = "mysql:host={$dbConf['host']};dbname={$dbConf['dbname']};charset={$dbConf['charset']}";
$pdo    = new PDO($dsn, $dbConf['username'], $dbConf['password'], $dbConf['options']);

// Şifre belirle
$password = 'SkiHub2026!';  // ← BURAYA DEĞİŞTİR
$hash     = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

// Admin kullanıcısını güncelle
$stmt = $pdo->prepare('UPDATE admin_users SET password_hash = ? WHERE username = ?');
$stmt->execute([$hash, 'admin']);

if ($stmt->rowCount()) {
    echo "✅ Admin şifresi güncellendi!\n";
    echo "📧 E-posta: admin@kayakhocam.com\n";
    echo "🔑 Şifre: $password\n";
    echo "\n⚠️  BU DOSYAYI SUNUCUDAN SİL!\n";
} else {
    // İlk kurulum - admin yoksa ekle
    $stmt2 = $pdo->prepare(
        'INSERT INTO admin_users (username, email, password_hash, role) VALUES (?, ?, ?, ?)'
    );
    $stmt2->execute(['admin', 'admin@kayakhocam.com', $hash, 'admin']);
    echo "✅ Admin oluşturuldu!\n";
    echo "📧 E-posta: admin@kayakhocam.com\n";
    echo "🔑 Şifre: $password\n";
    echo "\n⚠️  BU DOSYAYI SUNUCUDAN SİL!\n";
}
