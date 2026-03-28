<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

/* ================= CORS ===================== */
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

/* ============== PREFLIGHT =================== */
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . "/../database.php";
$db = (new Database())->getConnection();
$method = $_SERVER['REQUEST_METHOD'];

// ============================
// GET - Récupérer les rendez-vous
// ============================
if ($method === 'GET') {
    $params = $_GET;
    $sql = "SELECT r.*, u1.nom_complet as patient_nom, u2.nom_complet as medecin_nom
            FROM rendez_vous r
            JOIN utilisateurs u1 ON r.patient_id = u1.id
            JOIN utilisateurs u2 ON r.medecin_id = u2.id
            WHERE 1=1";
    $bindings = [];
    
    if (!empty($params['medecin_id'])) {
        $sql .= " AND r.medecin_id = :medecin_id";
        $bindings[':medecin_id'] = $params['medecin_id'];
    }
    if (!empty($params['patient_id'])) {
        $sql .= " AND r.patient_id = :patient_id";
        $bindings[':patient_id'] = $params['patient_id'];
    }
    if (!empty($params['statut'])) {
        $sql .= " AND r.statut = :statut";
        $bindings[':statut'] = $params['statut'];
    }

    $sql .= " ORDER BY r.date_heure_debut DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($bindings);
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ============================
// POST - Créer un rendez-vous
// ============================
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['patient_id'], $data['medecin_id'], $data['date_heure_debut'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Données manquantes"]);
        exit;
    }

    $sql = "INSERT INTO rendez_vous (patient_id, medecin_id, date_heure_debut, date_heure_fin, notes, statut, date_creation) 
            VALUES (:p, :m, :d, :f, :n, 'prévu', NOW())";
    $stmt = $db->prepare($sql);
    $stmt->execute([
        ':p' => $data['patient_id'],
        ':m' => $data['medecin_id'],
        ':d' => $data['date_heure_debut'],
        ':f' => $data['date_heure_fin'] ?? null,
        ':n' => $data['notes'] ?? null
    ]);

    echo json_encode(["success" => true, "message" => "Rendez-vous créé", "id" => $db->lastInsertId()]);
    exit;
}

// ============================
// PUT - Modifier un rendez-vous
// ============================
if ($method === 'PUT') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID manquant"]);
        exit;
    }

    $sql = "UPDATE rendez_vous SET ";
    $updates = [];
    $bindings = [':id' => $data['id']];

    foreach (['date_heure_debut', 'date_heure_fin', 'statut', 'notes'] as $champ) {
        if (isset($data[$champ])) {
            $updates[] = "$champ = :$champ";
            $bindings[":$champ"] = $data[$champ];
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

    echo json_encode(["success" => true, "message" => "Rendez-vous mis à jour"]);
    exit;
}

// ============================
// DELETE - Annuler un rendez-vous
// ============================
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID manquant"]);
        exit;
    }

    $stmt = $db->prepare("UPDATE rendez_vous SET statut='annulé' WHERE id = :id");
    $stmt->execute([':id' => $data['id']]);

    echo json_encode(["success" => true, "message" => "Rendez-vous annulé"]);
    exit;
}

http_response_code(405);
echo json_encode(["success" => false, "message" => "Méthode non autorisée"]);
