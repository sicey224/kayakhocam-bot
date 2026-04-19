<?php
// Simulate the POST request locally to see what happens
$data = [
    'name' => 'Demo Test',
    'email' => 'demo@test.com',
    'phone' => '12345',
    'referral_code' => 'DEMO2026',
    'commission_rate' => 15
];

$ch = curl_init('https://kayakhocam.com/api/v1/partners');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json'
]);

$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$headers = curl_getinfo($ch);
echo "HTTP Status: $http_status\n";
echo "Redirect URL: " . $headers['redirect_url'] . "\n";
echo "Response: $response\n";
curl_close($ch);
