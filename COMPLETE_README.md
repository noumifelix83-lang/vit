#  Vital - Plateforme de Télémédecine

##  Description

Vital est une plateforme complète de télémédecine permettant aux patients et médecins d'interagir de manière sécurisée pour des consultations à distance, la gestion des rendez-vous, le suivi des signes vitaux et bien plus encore.

# Fonctionnalités Principales

### 👤 Pour les Patients
-  **Gestion des rendez-vous** - Prendre et gérer des rendez-vous avec les médecins
- **Suivi des signes vitaux** - Enregistrer et suivre sa santé
- **Consultations vidéo** - Consultation sécurisée avec les médecins via WebRTC
-  **Messagerie** - Communication directe avec les médecins
- **Dossier médical** - Accès à l'historique médical et aux ordonnances
-  **Avis** - Évaluer les médecins après consultation

###  Pour les Médecins
-  **Gestion des patients** - Voir la liste de leurs patients
-  **Calendrier des rendez-vous** - Gérer les consultations
-  **Consultations** - Rédiger des rapports et prescriptions
-  **Messagerie** - Communiquer avec les patients
-  **Suivi** - Voir l'historique des signes vitaux des patients

## Technologies Utilisées

### Frontend
- **HTML5** - Structure
- **CSS3** - Style et responsive design
- **JavaScript (Vanilla)** - Interactivité
- **Font Awesome** - Icônes
- **Chart.js** - Visualisation de données

### Backend
- **PHP** - Langage serveur
- **MySQL** - Base de données
- **PDO** - Accès à la base de données sécurisé
- **WebRTC** - Consultations vidéo
- **CORS** - Cross-Origin Resource Sharing

## Structure du Projet

```
vital_db/
├── backend/
│   └── config/
│       ├── api/
│       │   ├── login.php
│       │   ├── register.php
│       │   ├── appointments.php
│       │   ├── consultations.php
│       │   ├── vitals.php
│       │   ├── messages.php
│       │   └── webrtc.php
│       ├── database.php
│       └── config.php
├── styles/
│   ├── dashboard.css
│   └── ... (autres styles)
├── js/
│   ├── api-utils.js
│   ├── dashboard.js
│   └── ... (autres scripts)
├── images/
├── dashboard.html
├── login.html
├── register.html
├── database.sql
└── ...
```

##  Installation et Configuration

### Prérequis
- XAMPP ou similaire (Apache + MySQL + PHP)
- PHP 7.4+
- MySQL 5.7+
- Navigateur moderne

### Étapes d'installation

#### 1. Cloner le projet
```bash
git clone <repo_url>
cd vital_db
```

#### 2. Configurer la base de données

Copier le fichier SQL dans phpMyAdmin ou exécuter:
```bash
mysql -u root < database.sql
```

#### 3. Configurer les identifiants de base de données

Éditer `backend/config/database.php`:
```php
private $host = "localhost";
private $db_name = "vital_db";
private $username = "root";
private $password = ""; // Votre mot de passe MySQL
```

#### 4. Démarrer XAMPP
- Lancer Apache
- Lancer MySQL

#### 5. Accéder à l'application
```
http://localhost/vital_db/
```

##  Sécurité

-  Hash des mots de passe avec bcrypt
-  Protection CORS
- Validation des entrées
-  Requêtes préparées (PDO)
- HTTPS recommandé en production

##  API Endpoints

### Authentification
- `POST /api/login.php` - Connexion
- `POST /api/register.php` - Inscription

### Rendez-vous
- `GET /api/appointments.php` - Récupérer les rendez-vous
- `POST /api/appointments.php` - Créer un rendez-vous
- `PUT /api/appointments.php` - Modifier un rendez-vous
- `DELETE /api/appointments.php` - Annuler un rendez-vous

### Consultations
- `GET /api/consultations.php` - Récupérer les consultations
- `POST /api/consultations.php` - Créer une consultation
- `PUT /api/consultations.php` - Modifier une consultation
- `DELETE /api/consultations.php` - Supprimer une consultation

### Signes Vitaux
- `GET /api/vitals.php?patient_id=X` - Récupérer les signes vitaux
- `POST /api/vitals.php` - Enregistrer des signes vitaux
- `PUT /api/vitals.php` - Modifier les signes vitaux
- `DELETE /api/vitals.php` - Supprimer un enregistrement

### Messages
- `GET /api/messages.php?user1=X` - Récupérer les messages
- `POST /api/messages.php` - Envoyer un message
- `PUT /api/messages.php` - Marquer comme lu
- `DELETE /api/messages.php` - Supprimer un message

### WebRTC
- `POST /api/webrtc.php` - Initier une session WebRTC

##  Comptes de Test

### Médecin
- Email: `ahmed.hassan@vital.com`
- Mot de passe: `password` (à configurer)

### Patient
- Email: `ali.medel@email.com`
- Mot de passe: `password` (à configurer)

##  Contribution

Pour contribuer au projet:
1. Fork le projet
2. Créer une branche (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## Licence

Ce projet est sous licence MIT.

##  Support

Pour toute question ou problème, veuillez ouvrir une issue sur GitHub.

##  Prochaines Améliorations

- [ ] System de notifications en temps réel
- [ ] Intégration de paiement
- [ ] Application mobile
- [ ] IA pour diagnostic assisté
- [ ] Intégration avec capteurs IoT
- [ ] Support multilingue amélioré
- [ ] Dashboard analytics avancé

##  Statistiques de Projet

-  Fichiers: 40+
-  Lignes de code: 5000+
-  Endpoints API: 20+
-  Pages: 8+

##  Remerciements

Merci à tous les contributeurs !

---

**Développé avec  pour la santé**
