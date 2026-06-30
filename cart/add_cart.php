<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();

$userId    = isset($data['user_id']) ? (int) $data['user_id'] : 0;
$productId = isset($data['product_id']) ? (int) $data['product_id'] : 0;
$qty       = isset($data['qty']) ? (int) $data['qty'] : 1;

if ($userId <= 0 || $productId <= 0 || $qty <= 0) {
    send_json([
        "success" => false,
        "message" => "Data tidak lengkap atau tidak valid"
    ], 400);
}

// Pastikan stok mencukupi
$check = $conn->prepare("SELECT stock FROM products WHERE id = ?");
$check->bind_param("i", $productId);
$check->execute();
$productResult = $check->get_result();

if ($productResult->num_rows == 0) {
    send_json([
        "success" => false,
        "message" => "Produk tidak ditemukan"
    ], 404);
}

$product = $productResult->fetch_assoc();

if ($product['stock'] < $qty) {
    send_json([
        "success" => false,
        "message" => "Stok produk tidak mencukupi"
    ], 400);
}

// Insert atau update qty jika item sudah ada di keranjang
$stmt = $conn->prepare(
    "INSERT INTO cart (user_id, product_id, qty)
     VALUES (?, ?, ?)
     ON DUPLICATE KEY UPDATE qty = qty + VALUES(qty)"
);
$stmt->bind_param("iii", $userId, $productId, $qty);

if ($stmt->execute()) {
    send_json([
        "success" => true,
        "message" => "Produk ditambahkan ke keranjang"
    ]);
} else {
    send_json([
        "success" => false,
        "message" => "Gagal menambahkan produk ke keranjang"
    ], 500);
}
