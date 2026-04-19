import base64
import urllib.request
import urllib.parse

# 1. Clean index.php
index_php = '''<?php
error_reporting(0);
ini_set('display_errors', 0);
header('Content-Type: application/json; charset=utf-8');

$config = require __DIR__ . '/config/app.php';
require_once __DIR__ . '/middleware/cors.php';

try {
    $dsn = "mysql:host=localhost;dbname=kayakh_skihub;charset=utf8mb4";
    $pdo = new PDO($dsn, 'kayakh_skihub', 'SkiHub2026!', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    
    $method = $_SERVER['REQUEST_METHOD'];
    $route = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $route = str_replace('/api/v1', '', $route);
    $route = str_replace('/api', '', $route);

    $body = json_decode(file_get_contents('php://input'), true);
    if ($body === null) $body = [];

    require_once __DIR__ . '/middleware/router.php';

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error']);
}
'''

# 2. Updated router.php - token extraction inside requireAuth
with open(r"C:\\Users\\sicey\\OneDrive\\Masaüstü\\SkiHub\\api\\middleware\\router.php", "r", encoding="utf-8") as f:
    router_content = f.read()

# Replace the requireAuth function to extract token itself
old_require_auth = '''function requireAuth($token, $config, $pdo) {
    if (empty($token)) {
        respond(401, ['error' => 'Unauthorized']);
    }
    require_once __DIR__ . '/../auth/JwtHelper.php';
    $payload = JwtHelper::verify($token, $config['jwt_secret']);
    if (!$payload) {
        respond(401, ['error' => 'Invalid or expired token']);
    }
    return $payload;
}'''

new_require_auth = '''function getAuthToken() {
    $authHeader = '';
    if (function_exists('getallheaders')) {
        $hdrs = getallheaders();
        if (isset($hdrs['Authorization'])) $authHeader = $hdrs['Authorization'];
    }
    if (empty($authHeader) && !empty($_SERVER['HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['HTTP_AUTHORIZATION'];
    }
    if (empty($authHeader) && !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
        $authHeader = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    }
    return str_replace('Bearer ', '', $authHeader);
}

function requireAuth($token, $config, $pdo) {
    // Re-extract token from headers (rewrite may lose $token from index.php)
    if (empty($token)) {
        $token = getAuthToken();
    }
    if (empty($token)) {
        respond(401, ['error' => 'Unauthorized']);
    }
    require_once __DIR__ . '/../auth/JwtHelper.php';
    $payload = JwtHelper::verify($token, $config['jwt_secret']);
    if (!$payload) {
        respond(401, ['error' => 'Invalid or expired token']);
    }
    return $payload;
}'''

router_content = router_content.replace(old_require_auth, new_require_auth)

# Save and upload both files
def upload(path, content):
    b64 = base64.b64encode(content.encode('utf-8')).decode('utf-8')
    data = urllib.parse.urlencode({'action': 'upload', 'path': path, 'content': b64}).encode()
    req = urllib.request.Request("https://kayakhocam.com/uploader.php", data=data)
    urllib.request.urlopen(req)
    print(f"Uploaded: {path}")

# Save locally
with open(r"C:\\Users\\sicey\\OneDrive\\Masaüstü\\SkiHub\\api\\index.php", "w", encoding="utf-8", newline="\n") as f:
    f.write(index_php)

with open(r"C:\\Users\\sicey\\OneDrive\\Masaüstü\\SkiHub\\api\\middleware\\router.php", "w", encoding="utf-8", newline="\n") as f:
    f.write(router_content)

upload("api/index.php", index_php)
upload("api/middleware/router.php", router_content)

# Run BOM fixer
urllib.request.urlopen("https://kayakhocam.com/api/bom_fixer.php")
print("BOM cleaned. Done!")
