<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        // Lister tous les dossiers avec les noms des patients et médecins
        try {
            $stmt = $pdo->query("
                SELECT dm.*, 
                       p.nom_complet as patient_nom, 
                       m.nom_complet as medecin_nom
                FROM dossiers_medicaux dm
                JOIN utilisateurs p ON dm.id_patient = p.id
                JOIN utilisateurs m ON dm.id_medecin = m.id
                ORDER BY dm.cree_le DESC
            ");
            $dossiers = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($dossiers);
        } catch (PDOException $e) {
            echo json_encode(['error' => 'Erreur lors de la récupération: ' . $e->getMessage()]);
        }
        break;

    case 'POST':
        // Ajouter un nouveau dossier avec upload de fichier
        try {
            $id_consultation = $_POST['id_consultation'] ?? null;
            $type_dossier = $_POST['type_dossier'] ?? '';
            $titre = $_POST['titre'] ?? '';
            $description = $_POST['description'] ?? '';

            if (!$id_consultation || !$type_dossier || !$titre) {
                echo json_encode(['success' => false, 'message' => 'Champs obligatoires manquants']);
                exit;
            }

            // Récupérer les IDs patient et médecin depuis la consultation
            $stmt = $pdo->prepare("SELECT id_patient, id_medecin FROM consultations WHERE id = ?");
            $stmt->execute([$id_consultation]);
            $consultation = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$consultation) {
                echo json_encode(['success' => false, 'message' => 'Consultation introuvable']);
                exit;
            }

            $id_patient = $consultation['id_patient'];
            $id_medecin = $consultation['id_medecin'];

            // Gestion de l'upload de fichier
            $chemin_fichier = '';
            if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] == 0) {
                $upload_dir = 'uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $file_name = uniqid() . '_' . basename($_FILES['fichier']['name']);
                $file_path = $upload_dir . $file_name;
                if (move_uploaded_file($_FILES['fichier']['tmp_name'], $file_path)) {
                    $chemin_fichier = $file_path;
                } else {
                    echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'upload du fichier']);
                    exit;
                }
            }

            // Insérer dans la base
            $stmt = $pdo->prepare("
                INSERT INTO dossiers_medicaux (id_patient, id_medecin, type_dossier, titre, description, chemin_fichier)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([$id_patient, $id_medecin, $type_dossier, $titre, $description, $chemin_fichier]);

            echo json_encode(['success' => true, 'message' => 'Dossier ajouté']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout: ' . $e->getMessage()]);
        }
        break;

    case 'DELETE':
        // Supprimer un dossier
        try {
            $id = $_GET['id'] ?? null;
            if (!$id) {
                echo json_encode(['success' => false, 'message' => 'ID manquant']);
                exit;
            }

            // Récupérer le chemin du fichier pour le supprimer
            $stmt = $pdo->prepare("SELECT chemin_fichier FROM dossiers_medicaux WHERE id = ?");
            $stmt->execute([$id]);
            $dossier = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($dossier && file_exists($dossier['chemin_fichier'])) {
                unlink($dossier['chemin_fichier']);
            }

            $stmt = $pdo->prepare("DELETE FROM dossiers_medicaux WHERE id = ?");
            $stmt->execute([$id]);

            echo json_encode(['success' => true, 'message' => 'Dossier supprimé']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression: ' . $e->getMessage()]);
        }
        break;

    default:
        echo json_encode(['error' => 'Méthode non supportée']);
        break;
}
?>