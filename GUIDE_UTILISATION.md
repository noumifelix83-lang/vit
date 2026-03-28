#  GUIDE D'UTILISATION - Vital Télémédecine

## Table des Matières
1. [Accès à l'Application](#accès)
2. [Authentification](#authentification)
3. [Pour les Patients](#patients)
4. [Pour les Médecins](#médecins)
5. [Fonctionnalités Principales](#fonctionnalités)
6. [Dépannage](#dépannage)

---

## Accès à l'Application {#accès}

### URL de Connexion
```
http://localhost/vital/
```

### Comptes de Test Fournis

####  Compte Médecin
- **Email**: `ahmed.hassan@vital.com`
- **Mot de passe**: `password123`
- **Rôle**: Médecin - Cardiologue

####  Compte Patient
- **Email**: `ali.medel@email.com`
- **Mot de passe**: `password123`
- **Rôle**: Patient

#### Autres Comptes de Test
- **Médecin 2**: `fatima.benali@vital.com`
- **Patient 2**: `sara.bouta@email.com`

---

##  Authentification {#authentification}

### Se Connecter
1. Aller sur la page d'accueil
2. Cliquer sur "Se connecter"
3. Entrer votre email et mot de passe
4. Cliquer sur "Se connecter"
5. Vous serez redirigé vers le dashboard

### Se Créer un Compte
1. Cliquer sur "S'inscrire" depuis la page d'accueil
2. Remplir tous les champs:
   - Nom complet
   - Email
   - Mot de passe (min. 6 caractères)
   - Confirmer le mot de passe
   - Sélectionner le rôle (Patient ou Médecin)
3. Accepter les conditions d'utilisation
4. Cliquer sur "S'inscrire"
5. Vous serez redirigé vers la page de connexion

### Se Déconnecter
1. Cliquer sur le bouton "Déconnexion" en bas de la sidebar
2. Confirmer la déconnexion
3. Vous serez redirigé vers la page de connexion

---

##  Utilisation Patient {#patients}

###  Tableau de Bord
Le dashboard affiche:
- **Nombre de rendez-vous** prévus
- **Nombre de consultations** effectuées
- **Nombre de signes vitaux** enregistrés
- **Messages non lus**
- **Prochain rendez-vous** avec détails
- **État de santé actuel** (PA, FC, Temp, O2)
- **Activités récentes**

###  Rendez-vous
**Pour voir vos rendez-vous:**
1. Cliquer sur "Rendez-vous" dans la sidebar
2. Voir la liste de tous vos rendez-vous
3. Voir le statut de chaque rendez-vous

**Pour prendre un rendez-vous:**
1. Cliquer sur "Rendez-vous"
2. Cliquer sur "Nouveau Rendez-vous"
3. Sélectionner un médecin
4. Choisir la date et heure
5. Ajouter des notes (optionnel)
6. Confirmer la réservation

**Pour annuler un rendez-vous:**
1. Aller dans "Rendez-vous"
2. Cliquer sur le rendez-vous à annuler
3. Cliquer sur "Annuler"
4. Confirmer l'annulation

###  Signes Vitaux
**Pour enregistrer vos signes vitaux:**
1. Cliquer sur "Mes Signes Vitaux" dans la sidebar
2. Cliquer sur "Enregistrer"
3. Remplir les champs:
   - Pression artérielle (ex: 120/80)
   - Fréquence cardiaque (en bpm)
   - Température (en °C)
   - Oxygénation (en %)
   - Autres mesures (optionnel)
4. Cliquer sur "Sauvegarder"

**Pour voir votre historique:**
1. Cliquer sur "Mes Signes Vitaux"
2. Voir l'historique des 5 derniers enregistrements
3. Les graphiques s'afficheront automatiquement

### Consultations
**Pour voir vos consultations:**
1. Cliquer sur "Consultations" dans la sidebar
2. Voir la liste de toutes vos consultations
3. Voir les rapports et prescriptions

###  Messages
**Pour envoyer un message:**
1. Cliquer sur "Messages" dans la sidebar
2. Cliquer sur "Nouveau Message"
3. Sélectionner un destinataire (médecin)
4. Écrire le message
5. Cliquer sur "Envoyer"

**Pour répondre à un message:**
1. Cliquer sur "Messages"
2. Cliquer sur le message reçu
3. Écrire votre réponse
4. Cliquer sur "Envoyer"

###  Profil
**Pour modifier votre profil:**
1. Cliquer sur "Profil" dans la sidebar
2. Voir vos informations actuelles
3. Modifier les champs souhaités:
   - Téléphone
   - Date de naissance
   - Adresse
4. Cliquer sur "Sauvegarder les modifications"

---

##  Utilisation Médecin {#médecins}

###  Tableau de Bord
Affiche les statistiques globales:
- Nombre de patients
- Nombre de rendez-vous
- Consultations effectuées
- Patients ayant besoin de suivi

###  Mes Patients
**Pour voir vos patients:**
1. Cliquer sur "Patients" dans la sidebar
2. Voir la liste de tous vos patients
3. Cliquer sur un patient pour voir son dossier

###  Calendrier des Rendez-vous
**Pour voir vos rendez-vous:**
1. Cliquer sur "Rendez-vous" dans la sidebar
2. Voir votre calendrier
3. Cliquer sur un rendez-vous pour voir les détails

**Pour démarrer une consultation vidéo:**
1. Cliquer sur le rendez-vous
2. Cliquer sur "Démarrer la vidéo"
3. Le système WebRTC s'activera
4. Vous serez en contact vidéo avec le patient

###  Créer une Consultation
**Après une vidéo consultation:**
1. Cliquer sur "Créer Consultation"
2. Remplir le rapport:
   - Diagnostic
   - Observations
   - Prescription
3. Cliquer sur "Enregistrer la consultation"

###  Prescriptions
**Pour créer une ordonnance:**
1. Lors de la création d'une consultation
2. Ajouter les médicaments:
   - Nom du médicament
   - Dosage
   - Fréquence
   - Durée
3. Les ordonnances seront disponibles pour le patient

###  Suivi des Signes Vitaux
**Pour suivre les signes vitaux d'un patient:**
1. Cliquer sur "Patients"
2. Sélectionner un patient
3. Voir son historique de signes vitaux
4. Voir les graphiques d'évolution

###  Messages aux Patients
**Pour envoyer un message:**
1. Cliquer sur "Messages"
2. Sélectionner un patient
3. Écrire le message
4. Cliquer sur "Envoyer"

---

##  Fonctionnalités Principales {#fonctionnalités}

###  Notifications
Les notifications apparaissent:
- Nouvel rendez-vous
- Message reçu
- Rappels de consultation
- Changements de statut

###  Interface Responsive
- **Desktop**: Toutes les fonctionnalités accessibles
- **Tablette**: Interface adaptée
- **Mobile**: Navigation simplifiée

###  Thème Sombre (optionnel)
Vous pouvez activer le thème sombre depuis vos paramètres

###  Graphiques et Statistiques
- Visualisation des signes vitaux
- Historique des consultations
- Calendrier des rendez-vous

###  Export des Données
- Exporter les ordonnances en PDF
- Télécharger l'historique médical
- Exporter les signes vitaux

---

##  Dépannage {#dépannage}

###  Impossible de se connecter
**Solution:**
1. Vérifier l'email entré (respect de la casse)
2. Vérifier le mot de passe
3. S'assurer que le serveur est actif
4. Vérifier la connexion à la base de données

###  Les données ne chargent pas
**Solution:**
1. Rafraîchir la page (F5)
2. Vider le cache du navigateur
3. Vérifier la connexion internet
4. Vérifier que les APIs fonctionnent

###  Erreur lors de l'enregistrement des données
**Solution:**
1. Vérifier tous les champs obligatoires
2. Vérifier le format des données (email, date, etc.)
3. Essayer à nouveau
4. Contacter le support si le problème persiste

###  Vidéo consultation ne fonctionne pas
**Solution:**
1. Vérifier les permissions de la caméra/microphone
2. Autoriser l'accès aux médias dans les paramètres navigateur
3. Vérifier la connexion internet
4. Utiliser un navigateur récent (Chrome, Firefox, Safari)

###  Page blanche ou crash
**Solution:**
1. Rafraîchir la page
2. Vider le cache et les cookies
3. Essayer avec un autre navigateur
4. Vérifier la console du navigateur (F12) pour les erreurs

---

##  Support et Aide

### Pour les Questions Techniques
- Consulter la documentation README
- Vérifier les journaux des erreurs
- Contacter l'administrateur

### Erreurs Courantes et Solutions

| Erreur | Cause | Solution |
|--------|-------|----------|
| "Utilisateur non trouvé" | Email incorrect | Vérifier l'email |
| "Mot de passe incorrect" | Mot de passe saisi incorrect | Réinitialiser le mot de passe |
| "Erreur serveur" | Problème API | Redémarrer les services |
| "Données non chargées" | Problème DB | Vérifier la connexion MySQL |
| "Session expirée" | Inactivité > 1 heure | Se reconnecter |

---

## Conseils et Bonnes Pratiques

### Pour les Patients
1. Mettre à jour vos signes vitaux régulièrement
2. Garder vos rendez-vous à l'esprit
3. Lire les ordonnances reçues attentivement
4. Communiquer régulièrement avec votre médecin
5. Garder vos informations personnelles à jour

### Pour les Médecins
1. Répondre aux messages rapidement
2. Vérifier les signes vitaux des patients régulièrement
3.  Mettre à jour les dossiers médicaux
4.  Générer les rapports de consultation complètement
5. Préserver la confidentialité des données

---

##  Ressources Supplémentaires

- Documentation technique: `COMPLETE_README.md`
- Schéma de base de données: `database.sql`
- API Reference: Consulter `backend/config/api/`
- Configuration: Voir `.env.example`

---

**Bienvenue sur Vital Télémédecine! ** 

Pour plus d'informations, n'hésitez pas à contacter le support technique.
