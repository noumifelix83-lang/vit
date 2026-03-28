<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
/* =======================
   CONFIG DB
======================= */
$host = "localhost";
$db   = "vital_db";
$user = "root";
$pass = "";
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "DB connection failed"]);
    exit;
}

/* =======================
   HELPERS
======================= */
function jsonInput() {
    return json_decode(file_get_contents("php://input"), true) ?? [];
}

function respond($success, $data = null, $message = null) {
    echo json_encode([
        "success" => $success,
        "data" => $data,
        "message" => $message
    ]);
    exit;
}

/* =======================
   ROUTING
======================= */
$method = $_SERVER['REQUEST_METHOD'];

try {

    /* ========= CREATE ========= */
    if ($method === "POST") {
        $in = jsonInput();

        if (empty($in['appointment_id']) || empty($in['user_id'])) {
            respond(false, null, "appointment_id et user_id requis");
        }

        $session_id = bin2hex(random_bytes(16));

        $stmt = $pdo->prepare("
            INSERT INTO sessions_webrtc
            (session_id, appointment_id, initiator_id)
            VALUES (?, ?, ?)
        ");
        $stmt->execute([
            $session_id,
            $in['appointment_id'],
            $in['user_id']
        ]);

        respond(true, [
            "id" => $pdo->lastInsertId(),
            "session_id" => $session_id
        ]);
    }

    /* ========= READ ========= */
    if ($method === "GET") {
        $where = [];
        $params = [];

        if (!empty($_GET['session_id'])) {
            $where[] = "session_id = ?";
            $params[] = $_GET['session_id'];
        }
        if (!empty($_GET['appointment_id'])) {
            $where[] = "appointment_id = ?";
            $params[] = $_GET['appointment_id'];
        }
        if (!empty($_GET['user_id'])) {
            $where[] = "(initiator_id = ?)";
            $params[] = $_GET['user_id'];
        }
        if (!empty($_GET['status'])) {
            $where[] = "status = ?";
            $params[] = $_GET['status'];
        }

        $sql = "SELECT * FROM sessions_webrtc";
        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY id DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        respond(true, $rows);
    }

    /* ========= UPDATE ========= */
    if ($method === "PUT") {
        $in = jsonInput();

        if (empty($in['session_db_id'])) {
            respond(false, null, "session_db_id requis");
        }

        $fields = [];
        $params = [];

        foreach (["status", "duration", "resolution", "video_quality"] as $f) {
            if (isset($in[$f])) {
                $fields[] = "$f = ?";
                $params[] = $in[$f];
            }
        }

        if (!$fields) {
            respond(false, null, "Aucun champ à mettre à jour");
        }

        if (isset($in['status']) && $in['status'] === "ended") {
            $fields[] = "ended_at = NOW()";
        }

        $params[] = $in['session_db_id'];

        $sql = "UPDATE sessions_webrtc SET "
             . implode(", ", $fields)
             . " WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        respond(true, null, "Session mise à jour");
    }

    /* ========= DELETE / END ========= */
    if ($method === "DELETE") {
        $in = jsonInput();

        if (empty($in['session_db_id'])) {
            respond(false, null, "session_db_id requis");
        }

        $stmt = $pdo->prepare("
            UPDATE sessions_webrtc
            SET status = 'ended',
                ended_at = NOW()
            WHERE id = ?
        ");
        $stmt->execute([$in['session_db_id']]);

        respond(true, null, "Session terminée");
    }

    respond(false, null, "Méthode non supportée");

} catch (Exception $e) {
    http_response_code(500);
    respond(false, null, $e->getMessage());
}
