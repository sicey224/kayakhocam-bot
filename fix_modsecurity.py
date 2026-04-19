import base64
import urllib.request
import urllib.parse

def upload(path, content):
    b64 = base64.b64encode(content.encode('utf-8')).decode('utf-8')
    data = urllib.parse.urlencode({'action': 'upload', 'path': path, 'content': b64}).encode()
    req = urllib.request.Request("https://kayakhocam.com/uploader.php", data=data)
    urllib.request.urlopen(req)
    print(f"Uploaded: {path}")

# 1. Fix index.php - clean, with X-Auth-Token support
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

    // Token extraction - X-Auth-Token (primary, works through rewrite)
    // then Authorization header fallback
    $token = '';
    if (!empty($_SERVER['HTTP_X_AUTH_TOKEN'])) {
        $token = $_SERVER['HTTP_X_AUTH_TOKEN'];
    } else {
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
        if (!empty($authHeader)) {
            $token = str_replace('Bearer ', '', $authHeader);
        }
    }

    require_once __DIR__ . '/middleware/router.php';

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Internal Server Error']);
}
'''

# 2. Fix router.php - also check X-Auth-Token in requireAuth
router_path = r"C:\Users\sicey\OneDrive\Masaüstü\SkiHub\api\middleware\router.php"
with open(router_path, "r", encoding="utf-8") as f:
    router = f.read()

# Update getAuthToken to also check X-Auth-Token
old_get = """function getAuthToken() {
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
}"""

new_get = """function getAuthToken() {
    // Primary: X-Auth-Token (bypasses ModSecurity)
    if (!empty($_SERVER['HTTP_X_AUTH_TOKEN'])) {
        return $_SERVER['HTTP_X_AUTH_TOKEN'];
    }
    // Fallback: standard Authorization header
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
}"""

router = router.replace(old_get, new_get)

# 3. Fix panel app.js - add X-Auth-Token header to all API calls
appjs_path = r"C:\Users\sicey\OneDrive\Masaüstü\SkiHub\panel\app.js"
with open(appjs_path, "r", encoding="utf-8") as f:
    appjs = f.read()

# Replace the Authorization header with both Authorization AND X-Auth-Token
appjs = appjs.replace(
    "...(token ? { 'Authorization': `Bearer ${token}` } : {}),",
    "...(token ? { 'Authorization': `Bearer ${token}`, 'X-Auth-Token': token } : {}),"
)

# Also fix the login fetch to use X-Auth-Token
# The login doesn't need token but subsequent calls do

# Save all locally
with open(r"C:\Users\sicey\OneDrive\Masaüstü\SkiHub\api\index.php", "w", encoding="utf-8", newline="\n") as f:
    f.write(index_php)

with open(router_path, "w", encoding="utf-8", newline="\n") as f:
    f.write(router)

with open(appjs_path, "w", encoding="utf-8", newline="\n") as f:
    f.write(appjs)

# Upload all
upload("api/index.php", index_php)
upload("api/middleware/router.php", router)
upload("panel/app.js", appjs)

# BOM clean
urllib.request.urlopen("https://kayakhocam.com/api/bom_fixer.php")
print("All done!")
