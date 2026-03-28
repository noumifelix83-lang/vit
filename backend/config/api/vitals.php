<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ============================
// Connexion à la base de données
// ============================
require_once __DIR__ . "/../database.php";
$db = (new Database())->getConnection();

// Récupération de la méthode
$method = $_SERVER['REQUEST_METHOD'];

// ============================
// GET - Récupérer les signes vitaux
// ============================
if ($method === 'GET') {
    $pid = $_GET['patient_id'] ?? null;

    if (!$pid) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "patient_id manquant"]);
        exit;
    }

    $sql = "SELECT * FROM vitals WHERE patient_id = :p ORDER BY measured_at DESC LIMIT 100";
    $stmt = $db->prepare($sql);
    $stmt->execute([':p' => $pid]);

    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ============================
// POST - Enregistrer des signes vitaux
// ============================
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['patient_id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "patient_id manquant"]);
        exit;
    }

    $sql = "INSERT INTO vitals (patient_id, blood_pressure, heart_rate, temperature, oxygen_saturation, respiratory_rate, weight, height, measured_at, notes) 
            VALUES (:p, :bp, :hr, :temp, :o2, :rr, :w, :h, NOW(), :n)";
    $stmt = $db->prepare($sql);

    $stmt->execute([
        ':p' => $data['patient_id'],
        ':bp' => $data['blood_pressure'] ?? null,
        ':hr' => $data['heart_rate'] ?? null,
        ':temp' => $data['temperature'] ?? null,
        ':o2' => $data['oxygen_saturation'] ?? null,
        ':rr' => $data['respiratory_rate'] ?? null,
        ':w' => $data['weight'] ?? null,
        ':h' => $data['height'] ?? null,
        ':n' => $data['notes'] ?? null
    ]);

    echo json_encode([
        "success" => true,
        "message" => "Signes vitaux enregistrés",
        "id" => $db->lastInsertId()
    ]);
    exit;
}

// ============================
// PUT - Modifier un enregistrement
// ============================
if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID manquant"]);
        exit;
    }

    $sql = "UPDATE vitals SET ";
    $updates = [];
    $bindings = [':id' => $data['id']];

    $fields = ['blood_pressure','heart_rate','temperature','oxygen_saturation','respiratory_rate','weight','height','notes'];
    foreach ($fields as $f) {
        if (isset($data[$f])) {
            $updates[] = "$f = :$f";
            $bindings[":$f"] = $data[$f];
        }
    }

    if (empty($updates)) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Aucune donnée à mettre à jour"]);
        exit;
    }

    $sql .= implode(", ", $updates) . " WHERE id = :id";
    $stmt = $db->prepare($sql);
    $stmt->execute($bindings);

    echo json_encode(["success" => true, "message" => "Signes vitaux mis à jour"]);
    exit;
}

// ============================
// DELETE - Supprimer un enregistrement
// ============================
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID manquant"]);
        exit;
    }

    $stmt = $db->prepare("DELETE FROM vitals WHERE id = :id");
    $stmt->execute([':id' => $data['id']]);

    echo json_encode(["success" => true, "message" => "Enregistrement supprimé"]);
    exit;
}

// ============================
// Méthode non autorisée
// ============================
http_response_code(405);
echo json_encode(["success" => false, "message" => "Méthode non autorisée"]);