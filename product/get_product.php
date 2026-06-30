<?php
require "../config/response.php";
require "../config/database.php";

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    send_json([
        "success" => false,
        "message" => "ID produk tidak valid"
    ], 400);
}

$stmt = $conn->prepare(
    "SELECT p.*, c.name AS category_name
     FROM products p
     LEFT JOIN categories c ON c.id = p.category_id
     WHERE p.id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    send_json([
        "success" => false,
        "message" => "Produk tidak ditemukan"
    ], 404);
}

$product = $result->fetch_assoc();
$product['id'] = (int) $product['id'];
$product['price'] = (float) $product['price'];
$product['stock'] = (int) $product['stock'];

send_json([
    "success" => true,
    "message" => "Detail produk berhasil diambil",
    "data" => $product
]);
