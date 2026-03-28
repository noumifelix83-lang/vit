#!/bin/bash

# ================================================
# Script d'installation de Vital Télémédecine
# ================================================

echo " Installation de Vital Télémédecine"
echo "===================================="

# Vérifier si MySQL est accessible
echo " Vérification de MySQL..."
mysql -u root -p -e "SELECT VERSION();" > /dev/null 2>&1

if [ $? -eq 0 ]; then
    echo "MySQL trouvé"
else
    echo " MySQL non accessible. Veuillez installer/démarrer MySQL"
    exit 1
fi

# Créer la base de données
echo " Création de la base de données..."
mysql -u root -p < database.sql

if [ $? -eq 0 ]; then
    echo " Base de données créée avec succès"
else
    echo " Erreur lors de la création de la base de données"
    exit 1
fi

# Vérifier les permissions des dossiers
echo "Vérification des permissions..."
chmod -R 755 backend/
chmod -R 755 styles/
chmod -R 755 js/

echo ""
echo " Installation terminée avec succès!"
echo ""
echo "Accédez à l'application à: http://localhost/vital_db/"
echo ""
echo "Identifiants de test:"
echo "  - Admin: admin@vital.com / password"
echo "  - Docteur: dr.hassan@vital.com / password"
echo "  - Patient: patient1@vital.com / password"
echo ""
