<?php
require "../config/response.php";
require "../config/database.php";

$userId = isset($_GET['user_id']) ? (int) $_GET['user_id'] : 0;

if ($userId <= 0) {
    send_json([
        "success" => false,
        "message" => "user_id wajib diisi"
    ], 400);
}

$stmt = $conn->prepare(
    "SELECT cart.id AS cart_id, cart.qty, p.id AS product_id, p.name, p.price,
            p.image, p.stock, p.seller_name
     FROM cart
     JOIN products p ON p.id = cart.product_id
     WHERE cart.user_id = ?
     ORDER BY cart.created_at DESC"
);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$items = [];
$total = 0;

while ($row = $result->fetch_assoc()) {
    $row['qty'] = (int) $row['qty'];
    $row['price'] = (float) $row['price'];
    $row['stock'] = (int) $row['stock'];
    $row['subtotal'] = $row['price'] * $row['qty'];
    $total += $row['subtotal'];
    $items[] = $row;
}

send_json([
    "success" => true,
    "message" => "Keranjang berhasil diambil",
    "data" => [
        "items" => $items,
        "total" => $total
    ]
]);
