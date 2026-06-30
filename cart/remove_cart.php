<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();
$cartId = isset($data['cart_id']) ? (int) $data['cart_id'] : 0;

if ($cartId <= 0) {
    send_json([
        "success" => false,
        "message" => "cart_id tidak valid"
    ], 400);
}

$stmt = $conn->prepare("DELETE FROM cart WHERE id = ?");
$stmt->bind_param("i", $cartId);

if ($stmt->execute()) {
    send_json([
        "success" => true,
        "message" => "Produk dihapus dari keranjang"
    ]);
} else {
    send_json([
        "success" => false,
        "message" => "Gagal menghapus produk"
    ], 500);
}
