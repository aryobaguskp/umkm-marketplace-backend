<?php
// =========================================================
// Koneksi Database MySQL
// Sesuaikan $host, $username, $password jika berbeda
// dengan environment XAMPP/Laragon Anda.
// =========================================================

$host     = "localhost";
$username = "root";
$password = "";
$database = "umkm_market";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json; charset=UTF-8");
    echo json_encode([
        "success" => false,
        "message" => "Koneksi database gagal",
        "error"   => $conn->connect_error
    ]);
    exit;
}

$conn->set_charset("utf8mb4");
