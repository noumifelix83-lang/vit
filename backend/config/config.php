<?php
/**
 * Configuration Vital Télémédecine
 * ================================
 */

// =========================================
// Configuration de l'environnement
// =========================================
define('APP_NAME', 'Vital Télémédecine');
define('APP_VERSION', '1.0.0');
define('APP_ENV', 'development'); // 'development' ou 'production'

// =========================================
// Configuration de la base de données
// =========================================
define('DB_HOST', 'localhost');
define('DB_NAME', 'vital_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// =========================================
// Configuration des URLs
// =========================================
define('BASE_URL', 'http://localhost;8080/vital_db/');
define('API_URL', BASE_URL . 'http://127.0.0.1:8080/vital/backend/config/api/');

// =========================================
// Configuration de sécurité
// =========================================
define('SESSION_TIMEOUT', 3600); // 1 heure en secondes
define('PASSWORD_MIN_LENGTH', 6);
define('MAX_UPLOAD_SIZE', 5242880); // 5MB en bytes

// =========================================
// Configuration des emails (optionnel)
// =========================================
define('MAIL_HOST', 'smtp.gmail.com');
define('MAIL_PORT', 587);
define('MAIL_USER', ''); // À configurer
define('MAIL_PASS', ''); // À configurer
define('MAIL_FROM', 'noreply@vital.com');

// =========================================
// Configuration des notifications
// =========================================
define('NOTIFICATIONS_ENABLED', true);
define('SMS_NOTIFICATIONS_ENABLED', false);
define('EMAIL_NOTIFICATIONS_ENABLED', true);

// =========================================
// Configuration de WebRTC
// =========================================
define('WEBRTC_ENABLED', true);
define('STUN_SERVERS', [
    'stun:stun.l.google.com:19302',
    'stun:stun1.l.google.com:19302',
]);

// =========================================
// Fuseau horaire
// =========================================
date_default_timezone_set('Africa/Algiers');

// =========================================
// Affichage des erreurs (développement)
// =========================================
if (APP_ENV === 'development') {
    ini_set('display_errors', 1);
    ini_set('log_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}

// =========================================
// Fichiers journaux
// =========================================
define('LOG_DIR', __DIR__ . '/../../../logs/');
define('ERROR_LOG_FILE', LOG_DIR . 'errors.log');
define('ACCESS_LOG_FILE', LOG_DIR . 'access.log');

// Créer le dossier logs s'il n'existe pas
if (!is_dir(LOG_DIR)) {
    mkdir(LOG_DIR, 0755, true);
}

// =========================================
// Fonction helper pour les logs
// =========================================
function logError($message, $context = []) {
    $logMessage = date('Y-m-d H:i:s') . ' - ' . $message;
    if (!empty($context)) {
        $logMessage .= ' - ' . json_encode($context);
    }
    error_log($logMessage . "\n", 3, ERROR_LOG_FILE);
}

function logAccess($message) {
    $logMessage = date('Y-m-d H:i:s') . ' - ' . $_SERVER['REMOTE_ADDR'] . ' - ' . $message . "\n";
    error_log($logMessage, 3, ACCESS_LOG_FILE);
}

// =========================================
// Configuration des roles
// =========================================
define('ROLES', [
    'admin' => 'Administrateur',
    'doctor' => 'Médecin',
    'patient' => 'Patient',
]);

// =========================================
// Types de rendez-vous
// =========================================
define('APPOINTMENT_TYPES', [
    'consultation' => 'Consultation générale',
    'follow_up' => 'Suivi',
    'check_up' => 'Bilan de santé',
    'emergency' => 'Urgence',
]);

// =========================================
// Statuts des rendez-vous
// =========================================
define('APPOINTMENT_STATUSES', [
    'scheduled' => 'Planifié',
    'completed' => 'Complété',
    'cancelled' => 'Annulé',
    'no-show' => 'Non présenté',
]);

// =========================================
// Types de notifications
// =========================================
define('NOTIFICATION_TYPES', [
    'appointment' => 'Rendez-vous',
    'message' => 'Message',
    'result' => 'Résultat',
    'alert' => 'Alerte',
]);
