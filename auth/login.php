<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();

if (empty($data['email']) || empty($data['password'])) {
    send_json([
        "success" => false,
        "message" => "Email dan Password wajib diisi"
    ], 400);
}

$email    = trim($data['email']);
$password = $data['password'];

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    send_json([
        "success" => false,
        "message" => "Email tidak ditemukan"
    ], 404);
}

$user = $result->fetch_assoc();

if (!password_verify($password, $user['password'])) {
    send_json([
        "success" => false,
        "message" => "Password salah"
    ], 401);
}

unset($user['password']);

send_json([
    "success" => true,
    "message" => "Login berhasil",
    "data" => $user
]);
