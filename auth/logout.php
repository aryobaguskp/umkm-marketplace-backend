<?php
require "../config/response.php";

// Autentikasi aplikasi ini stateless (tanpa session/token server-side),
// jadi proses logout sesungguhnya terjadi di client dengan menghapus
// data sesi di SharedPreferences. Endpoint ini disediakan agar alur
// logout tetap melalui pemanggilan API sesuai spesifikasi tugas.

send_json([
    "success" => true,
    "message" => "Logout berhasil"
]);
