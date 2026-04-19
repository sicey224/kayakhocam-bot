<?php
/**
 * SkiHub – Server-side ZIP Extractor
 * Bu dosyayı yükledikten sonra tarayıcıdan çalıştır, sonra SİL!
 */
if (!isset($_GET['key']) || $_GET['key'] !== 'skihub2026extract') {
    die('Unauthorized');
}

$zipFile = __DIR__ . '/skihub_deploy.zip';
if (!file_exists($zipFile)) {
    die('ZIP bulunamadı: ' . $zipFile);
}

$zip = new ZipArchive();
if ($zip->open($zipFile) === true) {
    $zip->extractTo(__DIR__);
    $zip->close();
    // Zip sil
    unlink($zipFile);
    echo '<h2>✅ Başarıyla çıkarıldı!</h2>';
    echo '<p>Şimdi bu dosyayı (extract.php) ve setup.php\'yi çalıştırın.</p>';
    echo '<p><a href="/setup.php">→ setup.php çalıştır (admin şifresi oluştur)</a></p>';
    // Kendini de sil
    // unlink(__FILE__);
} else {
    echo '❌ ZIP açılamadı!';
}
