<?php

// ================= CORS =================
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ================= ERREURS =================
error_reporting(0);
ini_set('display_errors', 0);

// ================= CONNEXION BDD =================
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=vital_db;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Erreur connexion BDD"
    ]);
    exit;
}

// ================= LECTURE PARAM =================
$email = trim($_GET['email'] ?? "");

if ($email === "") {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Email requis"
    ]);
    exit;
}

// ================= CHECK EMAIL =================
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);

$exists = (bool) $stmt->fetch();

echo json_encode([
    "success" => true,
    "exists" => $exists
]);
exit;
