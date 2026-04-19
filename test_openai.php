<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: text/plain; charset=utf-8');
$config = require __DIR__ . '/api/config/app.php';
$apiKey = $config['openai_key'] ?? '';

echo "Testing OpenAI API Key...\n";
echo "Key starts with: " . substr($apiKey, 0, 15) . "...\n\n";

if (empty($apiKey) || $apiKey === 'sk-BURAYA_OPENAI_KEY_YAZ') {
    die("Error: API Key is missing or invalid in config.\n");
}

$data = [
    'model' => 'gpt-4o-mini',
    'messages' => [
        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
        ['role' => 'user', 'content' => 'Say exactly "OPENAI IS WORKING" and nothing else.']
    ],
    'max_tokens' => 10
];

$ch = curl_init('https://api.openai.com/v1/chat/completions');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Bearer ' . $apiKey
]);

$start = microtime(true);
$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$time = round(microtime(true) - $start, 2);
echo "HTTP Status: $http_status\n";
echo "Response Time: {$time}s\n";
echo "Response:\n$response\n";
