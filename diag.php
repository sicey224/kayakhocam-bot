<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>SkiHub Diagnostic</h2>\n";

// 1. DB bağlantı testi
echo "<h3>DB Bağlantı Testi</h3>\n";
$configs = [
    ['kayakh_skihub', 'kayakh_skihub', 'SkiHub2026!'],
    ['kayakh_skihub', 'kayakh',        'Ky3!dEfDx'],
    ['kayakh_skihub', 'kayakh_skihub', 'Ky3!dEfDx'],
];

$pdo = null;
foreach ($configs as $cfg) {
    try {
        $dsn = "mysql:host=localhost;dbname={$cfg[0]};charset=utf8mb4";
        $test = new PDO($dsn, $cfg[1], $cfg[2], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        $pdo = $test;
        echo "✅ Bağlandı: DB={$cfg[0]}, User={$cfg[1]}<br>\n";
        break;
    } catch (Exception $e) {
        echo "❌ Başarısız [{$cfg[1]}]: " . $e->getMessage() . "<br>\n";
    }
}

if (!$pdo) {
    echo "<p>Hiçbir bağlantı çalışmadı!</p>";
    exit;
}

// 2. Tabloları listele
echo "<h3>Mevcut Tablolar</h3>\n";
$tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
if ($tables) {
    foreach ($tables as $t) echo "- $t<br>\n";
} else {
    echo "⚠️ Hiç tablo yok — schema import edilmemiş!<br>\n";
}

// 3. Eğer admin_users varsa içeriğini göster
if (in_array('admin_users', $tables)) {
    echo "<h3>Admin Users Tablosu</h3>\n";
    $rows = $pdo->query("SELECT id, username, email, role, last_login FROM admin_users")->fetchAll();
    foreach ($rows as $r) {
        echo "ID:{$r['id']} | {$r['username']} | {$r['email']} | {$r['role']}<br>\n";
    }
}

// 4. PHP bilgisi
echo "<h3>Ortam</h3>\n";
echo "PHP: " . PHP_VERSION . "<br>\n";
echo "Server: " . ($_SERVER['SERVER_SOFTWARE'] ?? 'bilinmiyor') . "<br>\n";
echo "<a href='/panel/'>→ Panel</a> | <a href='/api/v1/stats'>→ API Stats</a>\n";
