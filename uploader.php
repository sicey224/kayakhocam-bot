<?php
// Bozuk (içinde backslash olan) dosyaları temizle
$files = scandir(__DIR__);
foreach ($files as $f) {
    if (strpos($f, '\\') !== false) {
        unlink(__DIR__ . '/' . $f);
    }
}

// Dosya yükleme yardımcısı (base64'ten decode edip klasöre yazacak)
if (isset($_POST['action']) && $_POST['action'] === 'upload') {
    $path = __DIR__ . '/' . $_POST['path'];
    $dir = dirname($path);
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    file_put_contents($path, base64_decode($_POST['content']));
    echo "OK: " . $_POST['path'];
    exit;
}
echo "READY";
?>
