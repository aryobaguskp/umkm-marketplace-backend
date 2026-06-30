<?php
require "../config/response.php";
require "../config/database.php";

$result = $conn->query("SELECT id, name FROM categories ORDER BY name ASC");

$categories = [];
while ($row = $result->fetch_assoc()) {
    $row['id'] = (int) $row['id'];
    $categories[] = $row;
}

send_json([
    "success" => true,
    "message" => "Daftar kategori berhasil diambil",
    "data" => $categories
]);
