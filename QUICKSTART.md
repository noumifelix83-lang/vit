<!-- #  Quick Start - Vital Télémédecine

##  Démarrage en 5 Minutes

### 1️ Vérifier MySQL

```bash
# Ouvrir phpMyAdmin
http://localhost/phpmyadmin/
```

 Si vous voyez la page phpMyAdmin, MySQL fonctionne.

### 2️Créer la Base de Données

**Via phpMyAdmin :**
1. Cliquer sur l'onglet "Importer"
2. Sélectionner le fichier `database.sql`
3. Cliquer sur "Go"

**Via Terminal :**
```bash
cd c:\xampp\htdocs\vital_db
mysql -u root -p < database.sql
# (Appuyer sur Entrée si pas de mot de passe)
```

### 3️Accéder à l'Application

```
http://localhost/vital_db/dashboard.html
```

### 4ester les APIs

```
http://localhost/vital_db/test-api.html
```

---

## 👤Identifiants de Test

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@vital.com | password |
| Docteur | dr.hassan@vital.com | password |
| Patient | patient1@vital.com | password |

---

##  Structure Essentielle

```
vital_db/
├── backend/config/
│   ├── database.php (Vérifier identifiants MySQL)
│   └── api/
│       ├── login.php
│       ├── register.php
│       ├── appointments.php
│       ├── consultations.php
│       ├── vitals.php
│       ├── messages.php
│       └── webrtc.php
├── styles/dashboard.css
├── js/api.js
├── dashboard.html (Dashboard principal)
├── database.sql (Script SQL)
└── test-api.html (Testeur d'APIs)
```

---

## Configuration Minimale

**Fichier**: `backend/config/database.php`

```php
private $host = "localhost";      //  Localhost
private $db_name = "vital_db";    //  Nom de la DB
private $username = "root";       //  Utilisateur MySQL
private $password = "";           //  Pas de mot de passe
```

 **Si ces valeurs sont correctes, vous êtes prêt !**

---

##  Vérifier que tout fonctionne

### Test 1 : Base de Données

Ouvrir phpMyAdmin et vérifier :
- La DB `vital_db` existe
-  Les tables existent (users, appointments, etc.)

### Test 2 : Dashboard

Ouvrir http://localhost/vital_db/dashboard.html
-  La page se charge
- Les styles CSS s'appliquent
- Les icons Font Awesome apparaissent

### Test 3 : Login

Entrer les identifiants :
```
Email: patient1@vital.com
Password: password
```

### Test 4 : APIs

Ouvrir http://localhost/vital_db/test-api.html et cliquer sur "Tester"

---

## Cas d'Usage

### Pour un Patient

1. Se connecter : patient1@vital.com / password
2. Voir le dashboard
3. Consulter les rendez-vous
4. Enregistrer les signes vitaux
5. Envoyer un message au docteur

### Pour un Docteur

1. Se connecter : dr.hassan@vital.com / password
2. Voir les patients
3. Créer une consultation
4. Envoyer une prescription
5. Consulter les messages

### Pour un Admin

1. Se connecter : admin@vital.com / password
2. Gérer les utilisateurs
3. Valider les inscriptions
4. Accéder aux rapports

---

##  Dépannage Rapide

| Problème | Solution |
|----------|----------|
| "Base de données non trouvée" | Exécuter `database.sql` via phpMyAdmin |
| "Erreur de connexion" | Vérifier `backend/config/database.php` |
| "Page blanche" | Vérifier la console du navigateur (F12) |
| "API ne répond pas" | Vérifier les chemins des fichiers API |
| "Styles CSS manquants" | Vérifier que `styles/dashboard.css` existe |

---

##  Aide

**Besoin d'aide ?**
1. Consulter [README.md](README.md)
2. Consulter [DEPLOYMENT.md](DEPLOYMENT.md)
3. Vérifier [test-api.html](test-api.html)

---

**Vous êtes prêt ! 

Commencez par vous connecter avec les identifiants ci-dessus et explorez l'application. -->
