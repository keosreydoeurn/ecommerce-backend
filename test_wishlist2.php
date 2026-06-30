<?php
// Use the token from previous successful login
$token = "8|G5JZUOcLLbUD3qE0wM0DzJfUQUmXP5bPkzz2E3wH03a58cec";

echo "Testing with token: " . $token . "\n\n";

// Test wishlist GET
$ch = curl_init("http://localhost:8000/api/wishlist");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $token,
    "Accept: application/json"
]);
$response = curl_exec($ch);
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "Wishlist GET HTTP Code: " . $httpcode . "\n";
echo "Wishlist GET Response: " . $response . "\n\n";

// Test wishlist POST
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
$httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);
echo "Wishlist POST HTTP Code: " . $httpcode . "\n";
echo "Wishlist POST Response: " . $response . "\n";
