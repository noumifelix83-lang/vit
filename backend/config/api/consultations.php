<?php
// =====================================================
// CORS (AUCUN ESPACE AVANT CE FICHIER)
// =====================================================
header("Access-Control-Allow-Origin: http://127.0.0.1:5500");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// =====================================================
// ERREURS : afficher et logger pour debug
// =====================================================
error_reporting(E_ALL);
ini_set('display_errors', 1);  // Active affichage des erreurs pour debug
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_error.log'); // Log dans ce fichier

set_error_handler(function($severity, $message, $file, $line) {
    throw new ErrorException($message, 0, $severity, $file, $line);
});

try {
    // =====================================================
    // INCLUDE DATABASE.PHP (chemin fiable)
    // =====================================================
    $dbPath =  __DIR__ . "/../database.php";

    if (!file_exists($dbPath)) {
        throw new Exception("Database.php introuvable ici : " . $dbPath);
    }

    require_once $dbPath;

    if (!class_exists('Database')) {
        throw new Exception("Classe Database non trouvée dans Database.php");
    }

    $database = new Database();
    $pdo = $database->getConnection();

    if (!$pdo) {
        throw new Exception("Connexion à la base de données échouée");
    }

    // Forcer mode erreur PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // =====================================================
    // GESTION DES METHODES
    // =====================================================

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $id = $_GET['id'] ?? null;
        $patient_id = $_GET['patient_id'] ?? null;
        $doctor_id = $_GET['doctor_id'] ?? null;

        $sql = "SELECT * FROM consultations WHERE 1=1";
        $params = [];

        if (!empty($id)) {
            $sql .= " AND id = ?";
            $params[] = $id;
        }
        if (!empty($patient_id)) {
            $sql .= " AND patient_id = ?";
            $params[] = $patient_id;
        }
        if (!empty($doctor_id)) {
            $sql .= " AND doctor_id = ?";
            $params[] = $doctor_id;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data) {
            throw new Exception("JSON invalide en entrée");
        }
        if (empty($data['patient_id']) || empty($data['doctor_id'])) {
            throw new Exception("patient_id et doctor_id sont requis");
        }

        $sql = "INSERT INTO consultations
                (appointment_id, patient_id, doctor_id, report, prescription)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['appointment_id'] ?? null,
            $data['patient_id'],
            $data['doctor_id'],
            $data['report'] ?? null,
            $data['prescription'] ?? null
        ]);

        echo json_encode([
            "success" => true,
            "id" => $pdo->lastInsertId()
        ]);
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || empty($data['id'])) {
            throw new Exception("ID est requis pour la mise à jour");
        }

        $sql = "UPDATE consultations SET
                appointment_id = ?,
                patient_id = ?,
                doctor_id = ?,
                report = ?,
                prescription = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['appointment_id'] ?? null,
            $data['patient_id'],
            $data['doctor_id'],
            $data['report'] ?? null,
            $data['prescription'] ?? null,
            $data['id']
        ]);

        echo json_encode(["success" => true]);
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!$data || empty($data['id'])) {
            throw new Exception("ID est requis pour la suppression");
        }

        $stmt = $pdo->prepare("DELETE FROM consultations WHERE id = ?");
        $stmt->execute([$data['id']]);

        echo json_encode(["success" => true]);
        exit();
    }

    // METHOD NOT ALLOWED
    http_response_code(405);
    echo json_encode([
        "success" => false,
        "message" => "Méthode non autorisée"
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "error" => $e->getMessage()
    ]);
}