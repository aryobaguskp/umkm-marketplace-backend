<?php
require "../config/response.php";
require "../config/database.php";

$data = get_json_input();

$userId = isset($data['id']) ? (int) $data['id'] : 0;

if ($userId <= 0) {
    send_json([
        "success" => false,
        "message" => "ID user tidak valid"
    ], 400);
}

$fullname = isset($data['fullname']) ? trim($data['fullname']) : "";
$phone    = isset($data['phone']) ? trim($data['phone']) : "";
$address  = isset($data['address']) ? trim($data['address']) : "";

if ($fullname === "") {
    send_json([
        "success" => false,
        "message" => "Nama tidak boleh kosong"
    ], 400);
}

$stmt = $conn->prepare(
    "UPDATE users SET fullname = ?, phone = ?, address = ? WHERE id = ?"
);
$stmt->bind_param("sssi", $fullname, $phone, $address, $userId);

if ($stmt->execute()) {
    $result = $conn->query("SELECT id, fullname, email, phone, address, photo FROM users WHERE id = $userId");
    $user = $result->fetch_assoc();

    send_json([
        "success" => true,
        "message" => "Profil berhasil diperbarui",
        "data" => $user
    ]);
} else {
    send_json([
        "success" => false,
        "message" => "Gagal memperbarui profil"
    ], 500);
}
