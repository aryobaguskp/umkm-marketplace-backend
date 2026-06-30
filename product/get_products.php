<?php
require "../config/response.php";
require "../config/database.php";

$keyword    = isset($_GET['q']) ? trim($_GET['q']) : "";
$categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

$sql = "SELECT p.*, c.name AS category_name
        FROM products p
        LEFT JOIN categories c ON c.id = p.category_id
        WHERE 1=1";

$types = "";
$params = [];

if ($keyword !== "") {
    $sql .= " AND (p.name LIKE ? OR p.seller_name LIKE ?)";
    $like = "%" . $keyword . "%";
    $types .= "ss";
    $params[] = $like;
    $params[] = $like;
}

if ($categoryId > 0) {
    $sql .= " AND p.category_id = ?";
    $types .= "i";
    $params[] = $categoryId;
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);

if ($types !== "") {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

$products = [];
while ($row = $result->fetch_assoc()) {
    $row['id'] = (int) $row['id'];
    $row['price'] = (float) $row['price'];
    $row['stock'] = (int) $row['stock'];
    $products[] = $row;
}

send_json([
    "success" => true,
    "message" => "Daftar produk berhasil diambil",
    "data" => $products
]);
