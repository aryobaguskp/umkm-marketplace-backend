<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();

$cartId = isset($data['cart_id']) ? (int) $data['cart_id'] : 0;
$qty    = isset($data['qty']) ? (int) $data['qty'] : 0;

if ($cartId <= 0 || $qty <= 0) {
    send_json([
        "success" => false,
        "message" => "Data tidak lengkap atau tidak valid"
    ], 400);
}

$stmt = $conn->prepare("UPDATE cart SET qty = ? WHERE id = ?");
$stmt->bind_param("ii", $qty, $cartId);

if ($stmt->execute()) {
    send_json([
        "success" => true,
        "message" => "Jumlah produk berhasil diperbarui"
    ]);
} else {
    send_json([
        "success" => false,
        "message" => "Gagal memperbarui keranjang"
    ], 500);
}
