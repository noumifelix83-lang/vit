<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

/* =======================
   CONFIGURATION BD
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
    echo json_encode(["success" => false, "message" => "Connexion BD échouée"]);
    exit;
}

/* =======================
   FONCTIONS UTILES
======================= */
function repondre($success, $data = null, $message = null) {
    echo json_encode([
        "success" => $success,
        "fichiers" => $data,
        "message" => $message
    ]);
    exit;
}

function lireJson() {
    return json_decode(file_get_contents("php://input"), true) ?? [];
}

/* =======================
   CONFIG DOSSIERS
======================= */
$BASE_UPLOAD = __DIR__ . "/uploads/";
$BASE_PUBLIC = "uploads/";

$DOSSIERS_AUTORISES = ["documents", "resultats_labo", "imagerie", "ordonnances"];

/* =======================
   ROUTAGE
======================= */
$method = $_SERVER['REQUEST_METHOD'];

try {

    /* ========= UPLOAD ========= */
    if ($method === "POST") {

        if (
            empty($_POST['id_utilisateur']) ||
            empty($_POST['dossier']) ||
            empty($_FILES['fichier'])
        ) {
            repondre(false, null, "Paramètres manquants");
        }

        $id_utilisateur = intval($_POST['id_utilisateur']);
        $dossier = $_POST['dossier'];

        if (!in_array($dossier, $DOSSIERS_AUTORISES)) {
            repondre(false, null, "Dossier invalide");
        }

        $fichier = $_FILES['fichier'];

        if ($fichier['error'] !== UPLOAD_ERR_OK) {
            repondre(false, null, "Erreur lors de l'upload");
        }

        $nomSecurise = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $fichier['name']);
        $dossierCible = $BASE_UPLOAD . $dossier . "/";
        $cheminCible = $dossierCible . $nomSecurise;

        if (!is_dir($dossierCible)) {
            mkdir($dossierCible, 0775, true);
        }

        if (!move_uploaded_file($fichier['tmp_name'], $cheminCible)) {
            repondre(false, null, "Impossible d'enregistrer le fichier");
        }

        $stmt = $pdo->prepare("
            INSERT INTO documents
            (titre, type_document, cree_par, chemin_fichier, date_creation)
            VALUES (?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $fichier['name'],
            $dossier,
            $id_utilisateur,
            $BASE_PUBLIC . $dossier . "/" . $nomSecurise
        ]);

        repondre(true, null, "Fichier uploadé avec succès");
    }

    /* ========= LISTE ========= */
    if ($method === "GET") {

        if (empty($_GET['id_utilisateur'])) {
            repondre(false, null, "id_utilisateur requis");
        }

        $conditions = ["cree_par = ?"];
        $params = [$_GET['id_utilisateur']];

        if (!empty($_GET['dossier'])) {
            $conditions[] = "type_document = ?";
            $params[] = $_GET['dossier'];
        }

        $sql = "SELECT * FROM documents 
                WHERE " . implode(" AND ", $conditions) . " 
                ORDER BY date_creation DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        repondre(true, $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    /* ========= SUPPRESSION ========= */
    if ($method === "DELETE") {

        $in = lireJson();

        if (empty($in['id_fichier']) || empty($in['id_utilisateur'])) {
            repondre(false, null, "Paramètres manquants");
        }

        $stmt = $pdo->prepare("
            SELECT chemin_fichier FROM documents
            WHERE id = ? AND cree_par = ?
        ");
        $stmt->execute([$in['id_fichier'], $in['id_utilisateur']]);
        $fichier = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$fichier) {
            repondre(false, null, "Fichier introuvable");
        }

        $cheminReel = __DIR__ . "/" . $fichier['chemin_fichier'];

        if (file_exists($cheminReel)) {
            unlink($cheminReel);
        }

        $del = $pdo->prepare("DELETE FROM documents WHERE id = ?");
        $del->execute([$in['id_fichier']]);

        repondre(true, null, "Fichier supprimé");
    }

    repondre(false, null, "Méthode non supportée");

} catch (Exception $e) {
    http_response_code(500);
    repondre(false, null, $e->getMessage());
}