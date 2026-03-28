<?php

// ===== AFFICHER LES ERREURS (IMPORTANT POUR DEBUG) =====
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ===== CORS =====
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

// Pré-requête
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ===== CONNEXION BD =====
require_once __DIR__ . "/../database.php";

try {
    $db = (new Database())->getConnection();
    if (!$db) throw new Exception("Connexion nulle");
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Erreur BD : " . $e->getMessage()
    ]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

/* ============================
   GET
============================ */
if ($method === 'GET') {

    $u1 = $_GET['utilisateur1'] ?? null;
    $u2 = $_GET['utilisateur2'] ?? null;

    if (!$u1) {
        http_response_code(400);
        echo json_encode(["success"=>false,"message"=>"utilisateur1 requis"]);
        exit;
    }

    try {

        if ($u2) {
            $sql = "SELECT m.*, 
                           u1.nom_complet AS nom_expediteur, 
                           u2.nom_complet AS nom_destinataire
                    FROM messages m
                    LEFT JOIN utilisateurs u1 ON m.id_expediteur = u1.id
                    LEFT JOIN utilisateurs u2 ON m.id_destinataire = u2.id
                    WHERE (m.id_expediteur = :u1 AND m.id_destinataire = :u2)
                       OR (m.id_expediteur = :u2 AND m.id_destinataire = :u1)
                    ORDER BY m.date_envoi ASC";

            $stmt = $db->prepare($sql);
            $stmt->execute(['u1'=>$u1,'u2'=>$u2]);

        } else {

            $sql = "SELECT m.*, 
                           u1.nom_complet AS nom_expediteur, 
                           u2.nom_complet AS nom_destinataire
                    FROM messages m
                    LEFT JOIN utilisateurs u1 ON m.id_expediteur = u1.id
                    LEFT JOIN utilisateurs u2 ON m.id_destinataire = u2.id
                    WHERE m.id_destinataire = :u1 OR m.id_expediteur = :u1
                    ORDER BY m.date_envoi DESC";

            $stmt = $db->prepare($sql);
            $stmt->execute(['u1'=>$u1]);
        }

        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            "success"=>true,
            "data"=>$data
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
    }

    exit;
}

/* ============================
   POST
============================ */
if ($method === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['id_expediteur']) || empty($data['id_destinataire']) || empty($data['contenu'])) {
        http_response_code(400);
        echo json_encode(["success"=>false,"message"=>"Données manquantes"]);
        exit;
    }

    try {

        $sql = "INSERT INTO messages 
        (id_expediteur, id_destinataire, contenu, piece_jointe, date_envoi, est_lu)
        VALUES (:e,:d,:c,:p,NOW(),0)";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            'e'=>$data['id_expediteur'],
            'd'=>$data['id_destinataire'],
            'c'=>$data['contenu'],
            'p'=>$data['piece_jointe'] ?? null
        ]);

        echo json_encode([
            "success"=>true,
            "id"=>$db->lastInsertId()
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(["success"=>false,"message"=>$e->getMessage()]);
    }

    exit;
}

/* ============================
   PUT
============================ */
if ($method === 'PUT') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(["success"=>false,"message"=>"ID manquant"]);
        exit;
    }

    $stmt = $db->prepare("UPDATE messages SET est_lu=1 WHERE id=:id");
    $stmt->execute(['id'=>$data['id']]);

    echo json_encode(["success"=>true]);
    exit;
}

/* ============================
   DELETE
============================ */
if ($method === 'DELETE') {

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['id'])) {
        http_response_code(400);
        echo json_encode(["success"=>false,"message"=>"ID manquant"]);
        exit;
    }

    $stmt = $db->prepare("DELETE FROM messages WHERE id=:id");
    $stmt->execute(['id'=>$data['id']]);

    echo json_encode(["success"=>true]);
    exit;
}

// ===== ERREUR =====
http_response_code(405);
echo json_encode(["success"=>false,"message"=>"Méthode non autorisée"]);
exit;