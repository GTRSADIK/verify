<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$file = "verified_users.json";

// File না থাকলে বানাও
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

$verified = json_decode(file_get_contents($file), true);

if (!is_array($verified)) {
    $verified = [];
}

// ==========================
// CHECK VERIFIED
// ==========================
if (isset($_GET['check'])) {

    $uid = (string) trim($_GET['check']);

    echo json_encode([
        "verified" => in_array($uid, $verified)
    ]);

    exit;
}

// ==========================
// SAVE VERIFIED
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['user_id'])) {
        echo json_encode(["error" => "No user id"]);
        exit;
    }

    $uid = (string) trim($data['user_id']);

    if (!in_array($uid, $verified)) {
        $verified[] = $uid;
        file_put_contents($file, json_encode($verified));
    }

    echo json_encode(["status" => "saved"]);
    exit;
}

echo json_encode(["error" => "Invalid request"]);
