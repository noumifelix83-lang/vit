#  Guide de Déploiement - Vital Télémédecine

##  Checklist Pré-Déploiement

### 1. Configuration Locale

- [ ] Vérifier que XAMPP/Apache fonctionne
- [ ] Vérifier que MySQL fonctionne
- [ ] Accéder à http://localhost/phpmyadmin

### 2. Préparation de la Base de Données

```bash
# Option 1 : Via phpMyAdmin
1. Ouvrir http://localhost/phpmyadmin
2. Créer une nouvelle base de données "vital_db"
3. Aller à l'onglet "Importer"
4. Sélectionner le fichier database.sql
5. Cliquer sur "Go"

# Option 2 : Via ligne de commande
mysql -u root -p < database.sql
```

### 3. Vérification des fichiers

Assurez-vous que ces fichiers/dossiers existent :

```
vital/
├── backend/
│   └── config/
│       ├── database.php 
│       ├── config.php 
│       └── api/
│           ├── login.php 
│           ├── register.php 
│           ├── appointments.php 
│           ├── consultations.php 
│           ├── vitals.php 
│           ├── messages.php 
│           └── webrtc.php 
├── styles/
│   └── dashboard.css 
├── js/
│   └── api.js 
├── dashboard.html 
├── login.html 
├── register.html 
├── database.sql 
├── README.md 
├── DEPLOYMENT.md 
├── .htaccess 
└── install.sh 
```

---

##  Configuration des APIs

### Chemin correct des includes

Dans tous les fichiers API, utilisez :
```php
require_once("../database.php");
```

Pas :
```php
require_once("../config/database.php"); // INCORRECT
```

### CORS Configuration

Tous les fichiers API incluent :
```php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
```

---

##  Sécurité en Production

### 1. Modifier les identifiants MySQL

Fichier : `backend/config/database.php`

```php
private $username = "vital_user";    //  PAS "root"
private $password = "SecurePassword"; //  PAS vide
```

### 2. Désactiver l'affichage des erreurs

Fichier : `backend/config/config.php`

```php
define('APP_ENV', 'production');  // Changer de 'development'
```

### 3. Restricter CORS

Fichier : Chaque API

```php
// À la place de "*", utiliser :
header("Access-Control-Allow-Origin: https://votre-domaine.com");
```

### 4. Sauvegarder la base de données

```bash
mysqldump -u root -p vital_db > vital_db_backup.sql
```

---

##  Étapes d'Installation

### Étape 1 : Télécharger les fichiers

```bash
cd /xampp/htdocs
# Placer les fichiers du projet dans vital_db/
```

### Étape 2 : Créer la base de données

```bash
mysql -u root -p < vital_db/database.sql
```

### Étape 3 : Vérifier la configuration

```php
// Ouvrir backend/config/database.php
// Vérifier :
// - $host = "localhost"
// - $db_name = "vital_db"
// - $username = "root"
// - $password = ""
```

### Étape 4 : Tester les APIs

Ouvrir la console du navigateur (F12) et exécuter :

```javascript
// Test de login
fetch('http://localhost/vital/backend/config/api/login.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/json'},
    body: JSON.stringify({
        email: 'admin@vital.com',
        password: 'password'
    })
})
.then(r => r.json())
.then(d => console.log(d))
```

### Étape 5 : Accéder au dashboard

```
http://localhost/vital_db/dashboard.html
```

Login avec :
- Email: `admin@vital.com`
- Password: `password`

---

## Déploiement en Production

### Option 1 : Hébergement Partagé (Hostinger, OVH, etc.)

1. **Uploadez les fichiers** via FTP
2. **Créez une base de données** via cPanel
3. **Mettez à jour database.php** avec les infos de la DB
4. **Modifiez les permissions** :
   ```bash
   chmod 755 backend/
   chmod 644 backend/config/database.php
   ```

### Option 2 : Serveur VPS (AWS, DigitalOcean, Linode)

1. **Installer les dépendances** :
   ```bash
   sudo apt update
   sudo apt install apache2 mysql-server php php-mysql
   ```

2. **Activer les modules Apache** :
   ```bash
   sudo a2enmod rewrite
   sudo a2enmod headers
   sudo systemctl restart apache2
   ```

3. **Configurer SSH** :
   ```bash
   ssh -i /chemin/cle.pem user@votre-serveur.com
   ```

4. **Cloner le repo** (si sur Git) :
   ```bash
   git clone https://votre-repo.git /var/www/html/vital_db
   ```

5. **Définir les permissions** :
   ```bash
   sudo chown -R www-data:www-data /var/www/html/vital_db
   sudo chmod -R 755 /var/www/html/vital_db
   ```

### Option 3 : Docker (Recommandé)

Créer un fichier `docker-compose.yml` :

```yaml
version: '3.8'
services:
  web:
    image: php:7.4-apache
    ports:
      - "80:80"
    volumes:
      - .:/var/www/html
    depends_on:
      - db
  
  db:
    image: mysql:5.7
    environment:
      MYSQL_DATABASE: vital_db
      MYSQL_ROOT_PASSWORD: root_password
    volumes:
      - db_data:/var/lib/mysql

volumes:
  db_data:
```

Lancer avec :
```bash
docker-compose up -d
```

---

##  Tests Après Déploiement

### 1. Test de Connectivité

```bash
curl http://votre-domaine.com/vital_db/backend/config/api/login.php
# Doit retourner une erreur JSON (pas de HTML)
```

### 2. Test de Base de Données

```php
<?php
require_once('backend/config/database.php');
$db = (new Database())->getConnection();
echo $db ? 'Connecté ✓' : 'Erreur ✗';
?>
```

### 3. Test du Dashboard

Accéder à : `http://votre-domaine.com/vital_db/dashboard.html`

- Vérifier le chargement des styles
- Vérifier le chargement des icons Font Awesome
- Vérifier que la connexion fonctionne

### 4. Test des APIs

```bash
curl -X POST http://votre-domaine.com/vital_db/backend/config/api/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@vital.com","password":"password"}'
```

---

##  Monitoring en Production

### 1. Surveiller les logs

```bash
tail -f /var/log/apache2/error.log
tail -f logs/errors.log
```

### 2. Surveiller les performances

Installer un outil de monitoring :
- **New Relic**
- **DataDog**
- **Scout**

### 3. Backups réguliers

```bash
# Backup quotidien
mysqldump -u root -p vital_db > /backups/vital_db_$(date +%Y%m%d).sql
```

---

##  Dépannage en Production

### Erreur 403 : Accès refusé

```bash
sudo chmod 755 /var/www/html/vital_db
```

### Erreur 500 : Erreur serveur

Vérifier : `/var/log/apache2/error.log`

### CORS Error

Ajouter à `.htaccess` :

```apache
Header set Access-Control-Allow-Origin "*"
```

### Base de données non trouvée

Vérifier dans phpMyAdmin que la DB existe :
```bash
mysql -u root -p -e "SHOW DATABASES;"
```

---

##  Support & Contact

Pour plus d'aide :
- Consulter le README.md
- Vérifier les logs Apache/PHP
- Contacter votre hébergeur si problème VPS

**Dernière mise à jour** : 29 Janvier 2026
