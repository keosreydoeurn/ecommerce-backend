<?php
// Login
$ch = curl_init("http://localhost:8000/api/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["email" => "admin@example.com", "password" => "password"]));
$response = curl_exec($ch);
curl_close($ch);

// Remove BOM
$response = preg_replace('/^\xEF\xBB\xBF/', '', $response);
$data = json_decode($response, true);

// Debug
echo "Raw Response: " . $response . "\n";
print_r($data);

$token = $data["token"] ?? "";

if (empty($token)) {
    echo "\nLogin failed!\n";
    exit;
}

echo "\nToken: " . $token . "\n\n";

// Test Checkout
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