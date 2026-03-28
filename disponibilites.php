<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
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
// GET - Lister les disponibilités d'un médecin
// ============================
if ($method === 'GET') {
    $id_medecin = $_GET['id_medecin'] ?? 2; // Par défaut, le Dr. Ahmed Hassan (ID 2) pour démo

    try {
        $stmt = $db->prepare("SELECT * FROM disponibilites WHERE id_medecin = ? ORDER BY jour_semaine, heure_debut");
        $stmt->execute([$id_medecin]);
        $disponibilites = $stmt->fetchAll();

        echo json_encode([
            "success" => true,
            "data" => $disponibilites
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Erreur lors de la récupération des disponibilités",
            "error" => $e->getMessage()
        ]);
    }
    exit();
}

// ============================
// POST - Ajouter une disponibilité
// ============================
if ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Données JSON invalides"
        ]);
        exit();
    }

    $id_medecin = $data['id_medecin'] ?? 2; // Par défaut pour démo
    $jour_semaine = $data['jour_semaine'] ?? null;
    $heure_debut = $data['heure_debut'] ?? null;
    $heure_fin = $data['heure_fin'] ?? null;
    $est_disponible = $data['est_disponible'] ?? 1;

    if (!$jour_semaine || !$heure_debut || !$heure_fin) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "Champs obligatoires manquants : jour_semaine, heure_debut, heure_fin"
        ]);
        exit();
    }

    if ($heure_fin <= $heure_debut) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "L'heure de fin doit être après l'heure de début"
        ]);
        exit();
    }

    try {
        $stmt = $db->prepare("
            INSERT INTO disponibilites (id_medecin, jour_semaine, heure_debut, heure_fin, est_disponible)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$id_medecin, $jour_semaine, $heure_debut, $heure_fin, $est_disponible]);

        echo json_encode([
            "success" => true,
            "message" => "Disponibilité ajoutée avec succès",
            "id" => $db->lastInsertId()
        ]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Erreur lors de l'ajout de la disponibilité",
            "error" => $e->getMessage()
        ]);
    }
    exit();
}

// ============================
// DELETE - Supprimer une disponibilité
// ============================
if ($method === 'DELETE') {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data || !isset($data['id'])) {
        http_response_code(400);
        echo json_encode([
            "success" => false,
            "message" => "ID de la disponibilité manquant"
        ]);
        exit();
    }

    $id = $data['id'];

    try {
        $stmt = $db->prepare("DELETE FROM disponibilites WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo json_encode([
                "success" => true,
                "message" => "Disponibilité supprimée avec succès"
            ]);
        } else {
            http_response_code(404);
            echo json_encode([
                "success" => false,
                "message" => "Disponibilité non trouvée"
            ]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode([
            "success" => false,
            "message" => "Erreur lors de la suppression",
            "error" => $e->getMessage()
        ]);
    }
    exit();
}

// ============================
// Méthode non supportée
// ============================
http_response_code(405);
echo json_encode([
    "success" => false,
    "message" => "Méthode HTTP non supportée"
]);
exit();