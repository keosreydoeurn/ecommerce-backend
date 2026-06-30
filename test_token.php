<?php
$ch = curl_init("http://localhost:8000/api/login");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(["email" => "admin@example.com", "password" => "password"]));
$response = curl_exec($ch);
curl_close($ch);
preg_match('/"token":"([^"]+)"/', $response, $matches);
echo $matches[1] ?? "No token";