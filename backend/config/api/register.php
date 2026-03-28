<?php

// ===== CORS =====
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// ===== ERREURS =====
error_reporting(0);
ini_set('display_errors', 0);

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
} catch (Exception $e) {
    echo json_encode([
        "success" => false,
        "message" => "Erreur connexion base de données"
    ]);
    exit;
}

// ===== LECTURE JSON =====
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode([
        "success" => false,
        "message" => "Données invalides"
    ]);
    exit;
}

$nom_complet = trim($data["nom_complet"] ?? "");
$email = trim($data["email"] ?? "");
$mot_de_passe = $data["mot_de_passe"] ?? "";
$role = $data["role"] ?? "";
$telephone = trim($data["telephone"] ?? "");
$date_naissance = $data["date_naissance"] ?? null;
$adresse = trim($data["adresse"] ?? "");
$ville = trim($data["ville"] ?? "");
$code_postal = trim($data["code_postal"] ?? "");
$specialisation = trim($data["specialisation"] ?? "");

if ($nom_complet == "" || $email == "" || $mot_de_passe == "" || $role == "") {
    echo json_encode([
        "success" => false,
        "message" => "Les champs obligatoires sont manquants"
    ]);
    exit;
}

// ===== EMAIL EXISTE ? =====
$stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    echo json_encode([
        "success" => false,
        "message" => "Cet email existe déjà"
    ]);
    exit;
}

// ===== HASH PASSWORD =====
$hashedPassword = password_hash($mot_de_passe, PASSWORD_DEFAULT);

// ===== INSERT USER =====
$stmt = $pdo->prepare("
INSERT INTO utilisateurs (
    nom_complet, email, mot_de_passe, role, telephone, date_naissance, 
    adresse, ville, code_postal, specialisation
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->execute([
    $nom_complet, $email, $hashedPassword, $role, $telephone, $date_naissance,
    $adresse, $ville, $code_postal, $specialisation
]);

echo json_encode([
    "success" => true,
    "message" => "Inscription réussie"
]);

exit;