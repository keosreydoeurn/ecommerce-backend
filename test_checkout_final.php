<?php
$token = "24|p6hFrSNhr3hOw141qW8UYWUAFL7eTtVrrJCMFrM6a8579239";
$ch = curl_init("http://localhost:8000/api/checkout");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $token,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "shipping_address" => "123 Main St, New York, Phone: 1234567890",
    "payment_method" => "credit_card"
]));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n";