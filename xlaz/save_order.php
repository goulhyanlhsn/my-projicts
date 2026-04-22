<?php
$conn = new mysqli("localhost", "root", "", "xlaz_db");
if ($conn->connect_error) {
  echo "DB_ERROR";
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  echo "INVALID";
  exit;
}

$customer_name = $_POST['name'] ?? '';
$phone   = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$cartRaw = $_POST['cart_items'] ?? '';

if ($customer_name === '' || $phone === '' || $address === '' || $cartRaw === '') {
  echo "EMPTY";
  exit;
}

$cart = json_decode($cartRaw, true);

if (!is_array($cart) || count($cart) === 0) {
  echo "CART_EMPTY";
  exit;
}

/* 1️⃣ Insert order */
$stmt = $conn->prepare(
  "INSERT INTO orders (name, phone, address) VALUES (?, ?, ?)"
);
$stmt->bind_param("sss", $customer_name, $phone, $address);
$stmt->execute();

$order_id = $conn->insert_id;

/* 2️⃣ Insert items */
$itemStmt = $conn->prepare(
  "INSERT INTO order_items (order_id, product_name, quantity, price, total)
   VALUES (?, ?, ?, ?, ?)"
);

foreach ($cart as $item) {

      $product_name = $item['name'];
  $qty   = (int)$item['qty'];
  $price = (float)$item['price'];
  $total = $qty * $price;

  $itemStmt->bind_param(
    "isidd",
    $order_id,
    $product_name,
    $qty,
    $price,
    $total
  );

  $itemStmt->execute();
}

echo "OK";
