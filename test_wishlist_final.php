<?php
// Step 1: Login to get token
$ch = curl_init("http://localhost:8000/api/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "email" => "admin@example.com",
    "password" => "password"
]));
$response = curl_exec($ch);
curl_close($ch);

// Remove BOM and any hidden characters
$response = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $response);
$response = trim($response);

$data = json_decode($response, true);
$token = $data['token'] ?? '';

echo "Token: " . $token . "\n";

if (empty($token)) {
    echo "Login failed!\n";
    echo "Response: " . $response . "\n";
    exit;
}

echo "=== TESTING GET WISHLIST ===\n";
$ch = curl_init("http://localhost:8000/api/wishlist");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $token,
    "Accept: application/json"
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "GET HTTP Code: " . $httpCode . "\n";
echo "GET Response: " . $response . "\n\n";

echo "=== TESTING POST WISHLIST ===\n";
$ch = curl_init("http://localhost:8000/api/wishlist");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $token,
    "Content-Type: application/json",
    "Accept: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["product_id" => 1]));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "POST HTTP Code: " . $httpCode . "\n";
echo "POST Response: " . $response . "\n";