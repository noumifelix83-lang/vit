-- =====================================================
--  BASE DE DONNÉES : VITAL (Plateforme de télémédecine)
-- =====================================================

-- Création de la base de données si elle n'existe pas déjà
CREATE DATABASE IF NOT EXISTS vital_db;

-- Sélection de la base de données à utiliser
USE vital_db;

-- =====================================================
--  TABLE : utilisateurs
--  Contient tous les utilisateurs :
--  patients, médecins et administrateurs
-- =====================================================
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT,      -- Identifiant unique de l'utilisateur
    nom_complet VARCHAR(255) NOT NULL,          -- Nom complet
    email VARCHAR(255) UNIQUE NOT NULL,      -- Email unique (utilisé pour la connexion)
    mot_de_passe VARCHAR(255) NOT NULL,          -- Mot de passe (hashé)
    role ENUM('patient', 'medecin', 'admin') 
         DEFAULT 'patient',                 -- Rôle de l'utilisateur
    telephone VARCHAR(20),                       -- Numéro de téléphone
    date_naissance DATE,                      -- Date de naissance
    adresse TEXT,                            -- Adresse complète
    ville VARCHAR(100),                       -- Ville
    code_postal VARCHAR(10),                 -- Code postal
    chemin_avatar VARCHAR(255),                -- Chemin de la photo de profil
    specialisation VARCHAR(100),             -- Spécialité (pour les médecins)
    numero_licence VARCHAR(50),              -- Numéro de licence médicale
    est_actif BOOLEAN DEFAULT 1,              -- Compte actif ou désactivé
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP, -- Date de création
    mise_a_jour_le   TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
               ON UPDATE CURRENT_TIMESTAMP,  -- Date de mise à jour automatique

    -- Index pour améliorer les performances
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- =====================================================
--  TABLE : rendez_vous
--  Gère les rendez-vous entre patients et médecins
-- =====================================================
CREATE TABLE IF NOT EXISTS rendez_vous (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- Identifiant du rendez-vous
    id_patient INT NOT NULL,                 -- ID du patient
    id_medecin INT NOT NULL,                  -- ID du médecin
    debut DATETIME NOT NULL,         -- Date et heure de début
    fin DATETIME,                   -- Date et heure de fin
    notes TEXT,                              -- Notes supplémentaires
    statut ENUM('planifie', 'termine',    -- Statut du rendez-vous
                'annule', 'absent') 
           DEFAULT 'planifie',              -- Statut du rendez-vous
   type_rdv  VARCHAR(100),            -- Type (visio, présentiel...)
    numero_salle VARCHAR(10),                  -- Numéro de salle
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    mise_a_jour_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
               ON UPDATE CURRENT_TIMESTAMP,

    -- Relations avec la table utilisateurs
    FOREIGN KEY (id_patient) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_medecin) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index pour les recherches rapides
    INDEX idx_patient (id_patient),
    INDEX idx_doctor (id_medecin),
    INDEX idx_status (statut),
    INDEX idx_start_datetime (debut)
);

-- =====================================================
--  TABLE : consultations
--  Détails médicaux d'une consultation
-- =====================================================
CREATE TABLE IF NOT EXISTS consultations (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID de la consultation
 id_rendez_vous    INT,                      -- Rendez-vous associé (optionnel)
    id_medecin INT NOT NULL,                  -- Médecin
    id_patient INT NOT NULL,                 -- Patient
    rapport LONGTEXT,                         -- Rapport médical détaillé
    ordonnance LONGTEXT,                   -- Prescription générale
    diagnostic TEXT,                          -- Diagnostic
    notes TEXT,                              -- Notes privées du médecin
    date_consultation DATETIME 
        DEFAULT CURRENT_TIMESTAMP,           -- Date de la consultation

    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    mise_a_jour_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
               ON UPDATE CURRENT_TIMESTAMP,

    -- Relations
    FOREIGN KEY (id_rendez_vous) REFERENCES rendez_vous(id) ON DELETE SET NULL,
    FOREIGN KEY (id_medecin) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_patient) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index
    INDEX idx_patient (id_patient),
    INDEX idx_doctor (id_medecin),
    INDEX idx_date (date_consultation)
);

-- =====================================================
--  TABLE : signes_vitaux
--  Enregistre les signes vitaux des patients
-- =====================================================
CREATE TABLE IF NOT EXISTS signes_vitaux (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID des signes vitaux
    id_patient INT NOT NULL,                 -- Patient concerné
    tension_arterielle VARCHAR(20),              -- Tension artérielle
    frequence_cardiaque INT,                          -- Fréquence cardiaque
    temperature DECIMAL(5,2),                -- Température corporelle
    saturation_oxygene INT,                   -- Saturation en oxygène
    frequence_respiratoire INT,                    -- Fréquence respiratoire
    poids DECIMAL(5,2),                     -- Poids
    taille DECIMAL(5,2),                     -- Taille
    glycemie INT,                             -- Glycémie
    imc DECIMAL(5,2),                        -- IMC
    notes TEXT,                              -- Observations
    date_mesure DATETIME 
        DEFAULT CURRENT_TIMESTAMP,           -- Date de mesure

    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Relation
    FOREIGN KEY (id_patient) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index
    INDEX idx_patient (id_patient),
    INDEX idx_measured_at (date_mesure)
);

-- =====================================================
--  TABLE : messages
--  Messagerie interne entre utilisateurs
-- =====================================================
CREATE TABLE IF NOT EXISTS messages (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID du message
    id_expediteur INT NOT NULL,                  -- Expéditeur
    id_destinataire INT NOT NULL,                -- Destinataire
    contenu LONGTEXT NOT NULL,               -- Contenu du message
    chemin_piece_jointe VARCHAR(255),            -- Pièce jointe (optionnelle)
    est_lu BOOLEAN DEFAULT 0,                -- Message lu ou non
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP, -- Date d'envoi
    date_lecture DATETIME,                        -- Date de lecture

    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Relations
    FOREIGN KEY (id_expediteur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_destinataire) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index
    INDEX idx_sender (id_expediteur),
    INDEX idx_receiver (id_destinataire),
    INDEX idx_is_read (est_lu),
    INDEX idx_sent_at (date_envoi)
);

-- =====================================================
--  TABLE : dossiers_medicaux
--  Dossiers médicaux et documents des patients
-- =====================================================
CREATE TABLE IF NOT EXISTS dossiers_medicaux (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID du dossier
    id_patient INT NOT NULL,                 -- Patient concerné
    id_medecin INT NOT NULL,                  -- Médecin responsable
    type_dossier VARCHAR(100),                -- Type (radio, analyse...)
    titre VARCHAR(255),                      -- Titre du document
    description LONGTEXT,                    -- Description
    chemin_fichier VARCHAR(255),                  -- Fichier stocké
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    mise_a_jour_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP 
               ON UPDATE CURRENT_TIMESTAMP,

    -- Relations
    FOREIGN KEY (id_patient) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_medecin) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index
    INDEX idx_patient (id_patient),
    INDEX idx_doctor (id_medecin)
);

-- =====================================================
--  TABLE : ordonnances
--  Détails des ordonnances médicales
-- =====================================================
CREATE TABLE IF NOT EXISTS ordonnances (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID de l'ordonnance
    id_consultation INT NOT NULL,            -- Consultation associée
    id_patient INT NOT NULL,                 -- Patient
    id_medecin INT NOT NULL,                  -- Médecin
    nom_medicament VARCHAR(255) NOT NULL,   -- Nom du médicament
    dosage VARCHAR(100),                     -- Dosage
    frequence VARCHAR(100),                  -- Fréquence
    duree VARCHAR(100),                   -- Durée du traitement
    instructions TEXT,                       -- Instructions spécifiques
    date_debut DATE,                         -- Date de début
    date_fin DATE,                           -- Date de fin

    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    -- Relations
    FOREIGN KEY (id_consultation) REFERENCES consultations(id) ON DELETE CASCADE,
    FOREIGN KEY (id_patient) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_medecin) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index
    INDEX idx_patient (id_patient),
    INDEX idx_doctor (id_medecin)
);

    -- Relations
    FOREIGN KEY (id_consultation) REFERENCES consultations(id) ON DELETE CASCADE,
    FOREIGN KEY (id_patient) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_medecin) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    -- Index
    INDEX idx_patient (id_patient),
    INDEX idx_doctor (id_medecin)
);

-- =====================================================
--  TABLE : notifications
--  Notifications système pour les utilisateurs
-- =====================================================
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID de la notification
    id_utilisateur INT NOT NULL,                    -- Utilisateur concerné
    titre VARCHAR(255),                      -- Titre
    message TEXT,                            -- Message
    type VARCHAR(50),                        -- Type de notification
    est_lu BOOLEAN DEFAULT 0,                -- Lue ou non
    url_action VARCHAR(255),                 -- Lien d'action
    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    date_lecture DATETIME,                        -- Date de lecture

    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    INDEX idx_user (id_utilisateur),
    INDEX idx_is_read (est_lu)
);

-- =====================================================
--  TABLE : disponibilites
--  Disponibilités des médecins
-- =====================================================
CREATE TABLE IF NOT EXISTS disponibilites (
    id INT PRIMARY KEY AUTO_INCREMENT,       -- ID de disponibilité
    id_medecin INT NOT NULL,                  -- Médecin concerné
    jour_semaine INT,                         -- Jour (0=Dimanche, 6=Samedi)
    heure_debut TIME,                         -- Heure de début
    heure_fin TIME,                           -- Heure de fin
    est_disponible BOOLEAN DEFAULT 1,           -- Disponible ou non

    cree_le TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (id_medecin) REFERENCES utilisateurs(id) ON DELETE CASCADE,

    INDEX idx_doctor (id_medecin)
);
CREATE TABLE sessions_webrtc (
id INT AUTO_INCREMENT PRIMARY KEY,
id_session VARCHAR(255) NOT NULL,
id_rendez_vous INT NOT NULL,
id_initiateur INT NOT NULL,
statut ENUM('active','terminee') DEFAULT 'active',
debut TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
fin TIMESTAMP NULL,
duree INT NULL,
resolution VARCHAR(50),
qualite_video VARCHAR(50)
);
-- =====================================================
--  INSERTION DE DONNÉES DE DÉMONSTRATION
-- =====================================================
INSERT INTO utilisateurs (nom_complet, email, mot_de_passe, role, telephone, specialisation) VALUES
('Utilisateur Admin', 'admin@vital.com', 'mot_de_passe_hashé', 'admin', '0600000001', NULL),
('Dr. Ahmed Hassan', 'dr.hassan@vital.com', 'mot_de_passe_hashé', 'medecin', '0611111111', 'Cardiologie'),
('Dr. Fatima Saad', 'dr.fatima@vital.com', 'mot_de_passe_hashé', 'medecin', '0622222222', 'Pédiatrie'),
('Mohamed Ali', 'patient1@vital.com', 'mot_de_passe_hashé', 'patient', '0633333333', NULL),
('Leila Bennabi', 'patient2@vital.com', 'mot_de_passe_hashé', 'patient', '0644444444', NULL);
