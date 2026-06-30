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

// Remove BOM if present
$response = preg_replace('/^\xEF\xBB\xBF/', '', $response);

$data = json_decode($response, true);
$token = isset($data["token"]) ? $data["token"] : "";

echo "Raw Response: " . $response . "\n\n";

if (empty($token)) {
    echo "Login failed! Token is empty.\n";
    echo "Data: " . print_r($data, true) . "\n";
    exit;
}

echo "Token: " . $token . "\n\n";

// Step 2: Test GET Wishlist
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

echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n\n";

// Step 3: Test POST Wishlist (Add product)
echo "=== TESTING POST WISHLIST (Add product ID 1) ===\n";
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

echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n";