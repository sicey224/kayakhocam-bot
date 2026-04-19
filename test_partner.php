<?php
$data = ['email' => 'admin@kayakhocam.com', 'password' => 'Admin123!'];
$ch = curl_init('https://kayakhocam.com/api/v1/auth/login');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
$resp = json_decode(curl_exec($ch), true);
$token = $resp['token'];
curl_close($ch);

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
    'Content-Type: application/json',
    'X-Auth-Token: ' . $token
]);

$response = curl_exec($ch);
$http_status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
echo "HTTP: $http_status\n";
echo "Response: $response\n";
curl_close($ch);
