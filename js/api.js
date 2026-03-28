// =========================================
// Configuration API & Fonctions Assistant
// =========================================

const URL_API_BASE = window.location.origin + '/vital_db/backend/config/api';

// =========================================
// Classe Service API
// =========================================
class APIVital {
    static async requete(endpoint, methode = 'GET', donnees = null) {
        const options = {
            method: methode,
            headers: {
                'Content-Type': 'application/json',
            },
        };

        if (donnees && (methode === 'POST' || methode === 'PUT')) {
            options.body = JSON.stringify(donnees);
        }

        try {
            const reponse = await fetch(`${URL_API_BASE}/${endpoint}`, options);
            
            if (!reponse.ok) {
                throw new Error(`Erreur HTTP: ${reponse.status}`);
            }

            return await reponse.json();
        } catch (erreur) {
            console.error('Erreur API:', erreur);
            throw erreur;
        }
    }

    // ====== Authentification ======
    static async connexion(email, motDePasse) {
        return this.requete('login.php', 'POST', { email, password: motDePasse });
    }

    static async inscription(nomComplet, email, motDePasse, role) {
        return this.requete('register.php', 'POST', { nom_complet: nomComplet, email, password: motDePasse, role });
    }

    static deconnexion() {
        localStorage.removeItem('utilisateur');
        window.location.href = '/vital/login.html';
    }

    static obtenirUtilisateurActuel() {
        return JSON.parse(localStorage.getItem('utilisateur'));
    }

    // ====== Rendez-vous ======
    static async obtenirRdV(filtres = {}) {
        const params = new URLSearchParams(filtres).toString();
        return this.requete(`appointments.php?${params}`);
    }

    static async creerRdV(donnEesRdV) {
        return this.requete('appointments.php', 'POST', donnEesRdV);
    }

    static async mettreAJourRdV(id, donnEesRdV) {
        return this.requete('appointments.php', 'PUT', { id, ...donnEesRdV });
    }

    static async annulerRdV(id) {
        return this.requete('appointments.php', 'DELETE', { id });
    }

    // ====== Signes Vitaux ======
    static async obtenirSignesVitaux(idPatient) {
        return this.requete(`vitals.php?patient_id=${idPatient}`);
    }

    static async enregistrerSignesVitaux(donnees) {
        return this.requete('vitals.php', 'POST', donnees);
    }

    static async mettreAJourSigneVital(id, donnees) {
        return this.requete('vitals.php', 'PUT', { id, ...donnees });
    }

    static async supprimerSigneVital(id) {
        return this.requete('vitals.php', 'DELETE', { id });
    }

    // ====== Consultations ======
    static async obtenirConsultations(filtres = {}) {
        const params = new URLSearchParams(filtres).toString();
        return this.requete(`consultations.php?${params}`);
    }

    static async creerConsultation(donnees) {
        return this.requete('consultations.php', 'POST', donnees);
    }

    static async mettreAJourConsultation(id, donnees) {
        return this.requete('consultations.php', 'PUT', { id, ...donnees });
    }

    static async supprimerConsultation(id) {
        return this.requete('consultations.php', 'DELETE', { id });
    }

    // ====== Messages ======
    static async obtenirMessages(util1, util2 = null) {
        const params = util2 ? `user1=${util1}&user2=${util2}` : `user1=${util1}`;
        return this.requete(`messages.php?${params}`);
    }

    static async envoyerMessage(idExpéditeur, idDestinataire, contenu, cheminPJ = null) {
        return this.requete('messages.php', 'POST', {
            sender_id: idExpéditeur,
            receiver_id: idDestinataire,
            content: contenu,
            attachment_path: cheminPJ
        });
    }

    static async marquerMessageCommeNonLu(idMessage) {
        return this.requete('messages.php', 'PUT', { id: idMessage });
    }

    static async supprimerMessage(idMessage) {
        return this.requete('messages.php', 'DELETE', { id: idMessage });
    }
}

// =========================================
// Fonctions Assistant
// =========================================

// Formater date au format français
function formaterDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString('fr-FR', options);
}

// Formater heure HH:MM
function formaterHeure(chaine) {
    return chaine.slice(0, 5);
}

// Formater date-heure
function formaterDateHeure(dateString) {
    const date = new Date(dateString);
    const optDate = { year: 'numeric', month: 'short', day: 'numeric' };
    const optHeure = { hour: '2-digit', minute: '2-digit' };
    return date.toLocaleDateString('fr-FR', optDate) + ' ' + date.toLocaleTimeString('fr-FR', optHeure);
}

// Afficher notification
function afficherNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        background: ${type === 'erreur' ? '#d32f2f' : type === 'succes' ? '#388e3c' : '#1976d2'};
        color: white;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Ajouter styles notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Vérifier authentification
function verifierAuth() {
    const utilisateur = APIVital.obtenirUtilisateurActuel();
    if (!utilisateur) {
        window.location.href = '/vital_db/login.html';
        return false;
    }
    return utilisateur;
}

// Exporter utilisation autres fichiers
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { APIVital, formaterDate, formaterHeure, formaterDateHeure, afficherNotification, verifierAuth };
}
