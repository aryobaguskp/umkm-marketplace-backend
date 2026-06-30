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

$orderStmt = $conn->prepare(
    "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC"
);
$orderStmt->bind_param("i", $userId);
$orderStmt->execute();
$orderResult = $orderStmt->get_result();

$orders = [];
while ($order = $orderResult->fetch_assoc()) {
    $order['id'] = (int) $order['id'];
    $order['total'] = (float) $order['total'];

    $itemStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
    $itemStmt->bind_param("i", $order['id']);
    $itemStmt->execute();
    $itemResult = $itemStmt->get_result();

    $items = [];
    while ($item = $itemResult->fetch_assoc()) {
        $item['price'] = (float) $item['price'];
        $item['qty'] = (int) $item['qty'];
        $item['subtotal'] = (float) $item['subtotal'];
        $items[] = $item;
    }

    $order['items'] = $items;
    $orders[] = $order;
}

send_json([
    "success" => true,
    "message" => "Riwayat transaksi berhasil diambil",
    "data" => $orders
]);
