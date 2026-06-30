<?php
// Step 1: Login
$ch = curl_init("http://localhost:8000/api/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["email" => "admin@example.com", "password" => "password"]));
$response = curl_exec($ch);
curl_close($ch);

// Remove BOM
$response = preg_replace('/^\xEF\xBB\xBF/', '', $response);

// Extract token using regex
if (preg_match('/"token":"([^"]+)"/', $response, $matches)) {
    $token = $matches[1];
    echo "✅ Token extracted: " . $token . "\n\n";
} else {
    echo "❌ Failed to extract token\n";
    echo "Response: " . $response . "\n";
    exit;
}

// Step 2: Add to cart
echo "=== Adding to cart ===\n";
$ch = curl_init("http://localhost:8000/api/cart");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $token,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "product_id" => 1,
    "quantity" => 2
]));
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "Add to cart HTTP: " . $httpCode . "\n";
echo "Add to cart Response: " . $response . "\n\n";

// Step 3: Checkout
echo "=== Checking out ===\n";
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

echo "Checkout HTTP: " . $httpCode . "\n";
echo "Checkout Response: " . $response . "\n";