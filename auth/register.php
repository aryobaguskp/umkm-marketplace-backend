<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();

if (
    empty($data['fullname']) ||
    empty($data['email']) ||
    empty($data['password'])
) {
    send_json([
        "success" => false,
        "message" => "Nama, email, dan password wajib diisi"
    ], 400);
}

$fullname = trim($data['fullname']);
$email    = trim($data['email']);
$phone    = isset($data['phone']) ? trim($data['phone']) : null;

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    send_json([
        "success" => false,
        "message" => "Format email tidak valid"
    ], 400);
}

if (strlen($data['password']) < 6) {
    send_json([
        "success" => false,
        "message" => "Password minimal 6 karakter"
    ], 400);
}

$password = password_hash($data['password'], PASSWORD_DEFAULT);

// Cek email sudah terdaftar atau belum
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    send_json([
        "success" => false,
        "message" => "Email sudah terdaftar"
    ], 409);
}
$check->close();

$stmt = $conn->prepare(
    "INSERT INTO users(fullname, email, password, phone) VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $fullname, $email, $password, $phone);

if ($stmt->execute()) {
    $userId = $stmt->insert_id;

    send_json([
        "success" => true,
        "message" => "Register berhasil",
        "data" => [
            "id" => $userId,
            "fullname" => $fullname,
            "email" => $email,
            "phone" => $phone,
            "address" => null,
            "photo" => null
        ]
    ]);
} else {
    send_json([
        "success" => false,
        "message" => "Register gagal, silakan coba lagi"
    ], 500);
}
