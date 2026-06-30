<?php
require "../config/response.php";
require "../config/database.php";

$userId = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;

if ($userId <= 0) {
    send_json([
        "success" => false,
        "message" => "user_id wajib diisi"
    ], 400);
}

if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
    send_json([
        "success" => false,
        "message" => "File foto tidak ditemukan"
    ], 400);
}

$allowedExt = ['jpg', 'jpeg', 'png'];
$ext = strtolower(pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION));

if (!in_array($ext, $allowedExt)) {
    send_json([
        "success" => false,
        "message" => "Format file harus jpg, jpeg, atau png"
    ], 400);
}

$targetDir = "../uploads/profile/";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0775, true);
}

$filename = "profile_" . $userId . "_" . time() . "." . $ext;
$targetPath = $targetDir . $filename;

if (!move_uploaded_file($_FILES['photo']['tmp_name'], $targetPath)) {
    send_json([
        "success" => false,
        "message" => "Gagal menyimpan file ke server"
    ], 500);
}

$relativePath = "uploads/profile/" . $filename;

$stmt = $conn->prepare("UPDATE users SET photo = ? WHERE id = ?");
$stmt->bind_param("si", $relativePath, $userId);

if ($stmt->execute()) {
    send_json([
        "success" => true,
        "message" => "Foto profil berhasil diperbarui",
        "data" => [
            "photo" => $relativePath
        ]
    ]);
} else {
    send_json([
        "success" => false,
        "message" => "Gagal memperbarui foto profil"
    ], 500);
}
