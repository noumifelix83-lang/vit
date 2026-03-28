<?php

// ===== CORS =====
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");


if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "JSON invalide"
    ]);
    exit;
}


// Pré-requête CORS
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ===== ACTIVER ERREURS (DEBUG) =====
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== CONNEXION BDD =====
try {
    $pdo = new PDO(
        "mysql:host=localhost;dbname=vital_db;charset=utf8mb4",
        "root",
        "",
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Erreur connexion BDD"
    ]);
    exit;
}

// ===== LECTURE JSON =====
$data = json_decode(file_get_contents("php://input"), true);



// ===== RECUPERATION DONNEES =====
$email = trim($data["email"] ?? "");
$password = $data["password"] ?? "";

// ===== VALIDATION =====
if (empty($email) || empty($password)) {
    http_response_code(400);
    echo json_encode([
        "success" => false,
        "message" => "Email et mot de passe requis"
    ]);
    exit;
}

// ===== REQUETE UTILISATEUR =====
$stmt = $pdo->prepare("
    SELECT id, nom_complet, email, mot_de_passe, role
    FROM utilisateurs
    WHERE email = :email
    LIMIT 1
");

$stmt->execute([
    ":email" => $email
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

// ===== VERIFICATION MOT DE PASSE =====
if (!$user || !password_verify($password, $user["mot_de_passe"])) {
    http_response_code(401);
    echo json_encode([
        "success" => false,
        "message" => "Email ou mot de passe incorrect"
    ]);
    exit;
}

// ===== SUCCES =====
echo json_encode([
    "success" => true,
    "message" => "Connexion réussie",
    "user" => [
        "id" => $user["id"],
        "nom_complet" => $user["nom_complet"],
        "email" => $user["email"],
        "role" => $user["role"]
    ]
]);

exit;