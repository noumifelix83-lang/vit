<?php

header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


// ================= JSON =================
header("Content-Type: application/json");

// ================= DB =================
require_once "../../database.php";

$pdo = (new Database())->getConnection();

// ================= READ DATA =================
$data = json_decode(file_get_contents("php://input"), true);

$email = $data["email"] ?? "";

// ================= CHECK EMAIL =================
$stmt = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
$stmt->execute([$email]);

$user = $stmt->fetch();

if ($user) {

    echo json_encode([
        "exists" => true
    ]);

} else {

    echo json_encode([
        "exists" => false
    ]);

}