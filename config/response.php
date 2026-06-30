<?php
// =========================================================
// Helper: header CORS + JSON, dipakai di semua endpoint
// supaya tidak perlu mengulang header() di tiap file.
// =========================================================

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Browser kadang mengirim preflight OPTIONS request, langsung hentikan.
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

function send_json($data, $code = 200)
{
    http_response_code($code);
    echo json_encode($data);
    exit;
}

function get_json_input()
{
    $raw = file_get_contents("php://input");
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}
