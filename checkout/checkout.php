<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();

$userId         = isset($data['user_id']) ? (int) $data['user_id'] : 0;
$paymentMethod  = isset($data['payment_method']) ? trim($data['payment_method']) : "COD";
$shippingAddr   = isset($data['shipping_address']) ? trim($data['shipping_address']) : "";

if ($userId <= 0 || $shippingAddr === "") {
    send_json([
        "success" => false,
        "message" => "Data checkout tidak lengkap"
    ], 400);
}

// Ambil isi keranjang user
$cartStmt = $conn->prepare(
    "SELECT cart.id AS cart_id, cart.qty, p.id AS product_id, p.name, p.price, p.stock
     FROM cart
     JOIN products p ON p.id = cart.product_id
     WHERE cart.user_id = ?"
);
$cartStmt->bind_param("i", $userId);
$cartStmt->execute();
$cartResult = $cartStmt->get_result();

$items = [];
while ($row = $cartResult->fetch_assoc()) {
    $items[] = $row;
}

if (count($items) == 0) {
    send_json([
        "success" => false,
        "message" => "Keranjang belanja kosong"
    ], 400);
}

// Validasi stok semua item sebelum transaksi
foreach ($items as $item) {
    if ((int) $item['stock'] < (int) $item['qty']) {
        send_json([
            "success" => false,
            "message" => "Stok tidak mencukupi untuk produk: " . $item['name']
        ], 400);
    }
}

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['qty'];
}

$conn->begin_transaction();

try {
    $orderStmt = $conn->prepare(
        "INSERT INTO orders (user_id, total, payment_method, shipping_address, status)
         VALUES (?, ?, ?, ?, 'PENDING')"
    );
    $orderStmt->bind_param("idss", $userId, $total, $paymentMethod, $shippingAddr);
    $orderStmt->execute();
    $orderId = $orderStmt->insert_id;

    $itemStmt = $conn->prepare(
        "INSERT INTO order_items (order_id, product_id, product_name, price, qty, subtotal)
         VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stockStmt = $conn->prepare(
        "UPDATE products SET stock = stock - ? WHERE id = ?"
    );

    foreach ($items as $item) {
        $subtotal = $item['price'] * $item['qty'];

        $itemStmt->bind_param(
            "iisdid",
            $orderId,
            $item['product_id'],
            $item['name'],
            $item['price'],
            $item['qty'],
            $subtotal
        );
        $itemStmt->execute();

        $stockStmt->bind_param("ii", $item['qty'], $item['product_id']);
        $stockStmt->execute();
    }

    // Kosongkan keranjang user setelah checkout berhasil
    $clearStmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $clearStmt->bind_param("i", $userId);
    $clearStmt->execute();

    $conn->commit();

    send_json([
        "success" => true,
        "message" => "Checkout berhasil",
        "data" => [
            "order_id" => $orderId,
            "total" => $total
        ]
    ]);
} catch (Exception $e) {
    $conn->rollback();
    send_json([
        "success" => false,
        "message" => "Checkout gagal, silakan coba lagi",
        "error" => $e->getMessage()
    ], 500);
}
