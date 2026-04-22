<?php
header('Content-Type: application/json');

$conn = new mysqli("localhost", "root", "", "xlaz_db");
if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(["error" => "DB connection failed"]);
  exit;
}

$name    = $_POST['name']    ?? '';
$phone   = $_POST['phone']   ?? '';
$address = $_POST['address'] ?? '';

if ($name === '' || $phone === '' || $address === '') {
  http_response_code(400);
  echo json_encode(["error" => "Missing data"]);
  exit;
}

$stmt = $conn->prepare(
  "INSERT INTO orders (name, phone, address) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $name, $phone, $address);
$stmt->execute();

echo json_encode(["success" => true]);

$stmt->close();
$conn->close();
