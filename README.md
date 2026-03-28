#  VITAL - Application de Télémédecine

##  Description
Vital est une application web complète de télémédecine permettant aux patients et médecins de gérer les consultations, les rendez-vous et les signes vitaux en ligne.

---

##  Installation & Configuration

### 1️ **Créer la base de données**

Ouvrez phpMyAdmin (http://localhost/phpmyadmin) et exécutez le script SQL:

```sql
-- Copier/coller le contenu de: database.sql
```

Ou via la ligne de commande MySQL:
```bash
mysql -u root -p < database.sql
```

### 2️ **Vérifier les fichiers de configuration**

- [backend/config/database.php](backend/config/database.php) - Vérifiez les identifiants MySQL

### 3️ **Structure des dossiers**

```
vital_db/
├── backend/
│   └── config/
│       ├── database.php          (Connexion DB)
│       └── api/
│           ├── appointments.php  (Gestion rendez-vous)
│           ├── consultations.php (Gestion consultations)
│           ├── vitals.php        (Signes vitaux)
│           ├── messages.php      (Messagerie)
│           ├── login.php         (Authentification)
│           ├── register.php      (Inscription)
│           └── webrtc.php        (Vidéoconférence)
├── styles/
│   ├── dashboard.css             (Styles dashboard)
│   └── [autres fichiers CSS]
├── dashboard.html                 (Dashboard principal)
├── login.html                    (Page connexion)
├── register.html                 (Page inscription)
└── database.sql                  (Script création DB)
```

---

##  Identifiants de Test

| Role | Email | Mot de passe |
|------|-------|-------------|
| Admin | admin@vital.com | password |
| Docteur | dr.hassan@vital.com | password |
| Docteur | dr.fatima@vital.com | password |
| Patient | patient1@vital.com | password |
| Patient | patient2@vital.com | password |

**Note**: Tous les mots de passe sont hashés en `bcrypt`. Pour changer, utilisez un hash bcrypt.

---

## PI Endpoints

### **Authentification**

#### Login
```
POST /backend/config/api/login.php
Content-Type: application/json

{
  "email": "patient1@vital.com",
  "password": "password"
}

Response:
{
  "success": true,
  "user": {
    "id": 4,
    "fullname": "Mohamed Ali",
    "email": "patient1@vital.com",
    "role": "patient"
  }
}
```

#### Register
```
POST /backend/config/api/register.php
Content-Type: application/json

{
  "fullname": "Nom Complet",
  "email": "email@vital.com",
  "password": "motdepasse",
  "role": "patient"
}
```

---

### **Rendez-vous**

#### Créer un rendez-vous
```
POST /backend/config/api/appointments.php

{
  "patient_id": 4,
  "doctor_id": 2,
  "start_datetime": "2026-02-01 10:00:00",
  "end_datetime": "2026-02-01 10:30:00",
  "notes": "Consultation générale"
}
```

#### Récupérer les rendez-vous
```
GET /backend/config/api/appointments.php?patient_id=4
GET /backend/config/api/appointments.php?doctor_id=2
```

#### Modifier un rendez-vous
```
PUT /backend/config/api/appointments.php

{
  "id": 1,
  "status": "completed"
}
```

#### Annuler un rendez-vous
```
DELETE /backend/config/api/appointments.php

{
  "id": 1
}
```

---

### **Signes Vitaux**

#### Enregistrer des signes vitaux
```
POST /backend/config/api/vitals.php

{
  "patient_id": 4,
  "blood_pressure": "120/80",
  "heart_rate": 72,
  "temperature": 37.2,
  "oxygen_saturation": 98,
  "respiratory_rate": 16,
  "weight": 70,
  "height": 175
}
```

#### Récupérer les signes vitaux
```
GET /backend/config/api/vitals.php?patient_id=4
```

---

### **Consultations**

#### Créer une consultation
```
POST /backend/config/api/consultations.php

{
  "appointment_id": 1,
  "doctor_id": 2,
  "patient_id": 4,
  "report": "Le patient va bien...",
  "prescription": "Paracétamol 500mg...",
  "diagnosis": "Grippe"
}
```

#### Récupérer les consultations
```
GET /backend/config/api/consultations.php?patient_id=4
GET /backend/config/api/consultations.php?doctor_id=2
```

#### Modifier une consultation
```
PUT /backend/config/api/consultations.php

{
  "id": 1,
  "report": "Nouveau rapport...",
  "prescription": "Nouvelle ordonnance..."
}
```

---

### **Messages**

#### Envoyer un message
```
POST /backend/config/api/messages.php

{
  "sender_id": 4,
  "receiver_id": 2,
  "content": "Bonjour Docteur..."
}
```

#### Récupérer les messages
```
GET /backend/config/api/messages.php?user1=4&user2=2
GET /backend/config/api/messages.php?user1=4
```

#### Marquer comme lu
```
PUT /backend/config/api/messages.php

{
  "id": 1
}
```

---

## 🎨 Dashboard Features

### ✨ Fonctionnalités

- ** Dashboard** - Vue d'ensemble de la santé
- ** Rendez-vous** - Gestion des consultations
- ** Signes Vitaux** - Suivi des paramètres de santé
- ** Consultations** - Historique des consultations
- ** Messagerie** - Communication patient-médecin
- ** Profil** - Gestion du profil utilisateur
- ** Notifications** - Notifications en temps réel
- ** Responsive** - Compatible mobile/tablette

###  Navigation

- Sidebar avec navigation intuitive
- Top bar avec recherche et notifications
- Cartes statistiques
- Listes avec détails
- Boutons d'action contextuel

---

##  Sécurité

-  Mots de passe hashés en bcrypt
-  CORS configuré
-  Requêtes préparées (protection SQL injection)
-  Validation des données
- Gestion d'erreurs robuste
---

##  Technologies Utilisées

- **Frontend**: HTML5, CSS3, JavaScript vanilla
- **Backend**: PHP 7.4+
- **Base de données**: MySQL 5.7+
- **Server**: Apache/XAMPP
- **API**: RESTful JSON
- **Icons**: Font Awesome 6

---

##  Notes Importantes

1. **Base de données** : Assurez-vous que MySQL est en cours d'exécution
2. **CORS** : Les APIs acceptent toutes les origines (à adapter en production)
3. **Authentification** : Les données utilisateur sont stockées dans localStorage
4. **Passwords** : Le mot de passe par défaut pour les démos est "password"

---

##  Dépannage

### Erreur de connexion à la base de données
- Vérifiez que MySQL est en cours d'exécution
- Vérifiez les identifiants dans [database.php](backend/config/database.php)
- Vérifiez que la base de données `vital_db` existe

### Les API ne répondent pas
- Vérifiez que les fichiers API sont dans le bon dossier
- Vérifiez que le serveur Apache fonctionne
- Vérifiez les erreurs PHP (error_log d'Apache)

### Problèmes d'authentification
- Assurez-vous que les données utilisateur sont dans localStorage
- Vérifiez la console du navigateur pour les erreurs JavaScript

---

##  Support

Pour plus d'informations ou d'aide, consultez la documentation des APIs ci-dessus.

**Version**: 1.0.0  
**Date de dernière mise à jour**: 29 Janvier 2026
