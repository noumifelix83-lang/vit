// ============================================
// TABLEAU DE BORD JS - Vital Télémédecine
// ============================================

const URL_API = 'htdocs/backend/config/api/';

// ============================================
// Initialisation Tableau de Bord
// ============================================
document.addEventListener('DOMContentLoaded', () => {
    initialiserTbD();
});

async function initialiserTbD() {
    const utilisateur = JSON.parse(localStorage.getItem('utilisateur'));
    
    // if (!utilisateur) {
    //     window.location.href = 'login.html';
    //     return;
    // }

    // Charger toutes données
    await Promise.all([
        chargerRdV(),
        chargerSignesVitaux(),
        chargerConsultations(),
        chargerMessages()
    ]);

    configurerEvenements();
}

// ============================================
// Charger Rendez-vous
// ============================================
async function chargerRdV() {
    try {
        const utilisateur = JSON.parse(localStorage.getItem('utilisateur'));
        const url = `${URL_API}appointments.php?${utilisateur.role === 'médecin' ? 'doctor_id' : 'patient_id'}=${utilisateur.id}`;
        
        const reponse = await fetch(url);
        const rdvs = await reponse.json();
        
        document.getElementById('appointmentCount').textContent = rdvs.length || 0;
        
        if (rdvs.length > 0) {
            const prochain = rdvs[0];
            afficherRdVProchain(prochain);
        }
        
        afficherListeRdV(rdvs);
    } catch (erreur) {
        console.error('Erreur chargement rendez-vous:', erreur);
    }
}

function afficherRdVProchain(rdv) {
    const conteneur = document.getElementById('nextAppointment');
    conteneur.innerHTML = `
        <div class="appointment-item-detailed">
            <p><strong>${rdv.doctor_name || 'Dr. --'}</strong></p>
            <p>${rdv.start_datetime}</p>
            <p class="text-muted">${rdv.notes || 'Consultation'}</p>
        </div>
    `;
}

function afficherListeRdV(rdvs) {
    const liste = document.getElementById('appointmentsList');
    if (rdvs.length === 0) {
        liste.innerHTML = '<p class="text-muted">Aucun rendez-vous</p>';
        return;
    }
    liste.innerHTML = rdvs.map(rdv => `
        <div class="list-item">
            <div class="item-icon" style="background: #e3f2fd;">
                <i class="fas fa-calendar-check" style="color: #1976d2;"></i>
            </div>
            <div class="item-content">
                <p><strong>${rdv.doctor_name || 'Dr. --'}</strong></p>
                <small>${rdv.start_datetime}</small>
                <p class="text-muted">${rdv.notes || 'Consultation'}</p>
            </div>
            <button class="btn btn-sm btn-secondary" onclick="modifierRdV(${rdv.id})">Détails</button>
        </div>
    `).join('');
}

// ============================================
// Charger Signes Vitaux
// ============================================
async function chargerSignesVitaux() {

  const utilisateur = JSON.parse(localStorage.getItem('utilisateur'));
  const idPatient = utilisateur.id;

  fetch("http://127.0.0.1:8080/vital/backend/config/api/vitals.php?patient_id=" + idPatient)
    .then(res => res.json())
    .then(donnees => {

      document.getElementById('vitalCount').textContent = donnees.length || 0;

      if (donnees.length > 0) {
        const dernier = donnees[0];

        document.getElementById('bpValue').textContent =
          dernier.blood_pressure || '--/--';

        document.getElementById('hrValue').textContent =
          dernier.heart_rate || '--';

        document.getElementById('tempValue').textContent =
          dernier.temperature || '--';

        document.getElementById('o2Value').textContent =
          dernier.oxygen_saturation || '--';
      }

      afficherListeSignesVitaux(donnees);

    })
    .catch(err => console.error('Erreur signes vitaux:', err));
}

// ============================================
// Charger Consultations
// ============================================
async function chargerConsultations() {
    try {
        const utilisateur = JSON.parse(localStorage.getItem('utilisateur'));
        const url = `${URL_API}consultations.php?${utilisateur.role === 'médecin' ? 'doctor_id' : 'patient_id'}=${utilisateur.id}`;
        
        const reponse = await fetch(url);
        const consultations = await reponse.json();
        
        document.getElementById('consultationCount').textContent = consultations.length || 0;
        afficherListeConsultations(consultations);
    } catch (erreur) {
        console.error('Erreur consultations:', erreur);
    }
}

function afficherListeConsultations(consultations) {
    const liste = document.getElementById('consultationsList');
    if (consultations.length === 0) {
        liste.innerHTML = '<p class="text-muted">Aucune consultation</p>';
        return;
    }
    liste.innerHTML = consultations.map(cons => `
        <div class="list-item">
            <div class="item-icon" style="background: #f3e5f5;">
                <i class="fas fa-stethoscope" style="color: #7b1fa2;"></i>
            </div>
            <div class="item-content">
                <p><strong>${cons.doctor_name || 'Dr. --'}</strong></p>
                <small>${cons.created_at}</small>
                <p class="text-muted">${cons.report || 'Consultation'}</p>
            </div>
        </div>
    `).join('');
}

// ============================================
// Charger Messages
// ============================================
async function chargerMessages() {
  const utilisateur = JSON.parse(localStorage.getItem("utilisateur"));
  if (!utilisateur) return;

  fetch(`http://127.0.0.1:8080/vital/backend/config/api/messages.php?user1=${utilisateur.id}`)
    .then(res => res.json())
    .then(donnees => {
      const nonLus = donnees.filter(m => m.is_read == 0).length;

      // Mettre à jour compteur tableau de bord
      document.getElementById("messageCount").textContent = nonLus;

      // Mettre à jour badge sidebar
      document.getElementById("messageBadge").textContent = nonLus;

      // Mettre à jour badge cloche top-bar
      document.querySelector(".notification-badge").textContent = nonLus;

      afficherListeMessages(donnees);
    })
    .catch(err => console.error("Erreur messages:", err));

}

function afficherListeMessages(messages) {
    const liste = document.getElementById('messagesList');
    if (messages.length === 0) {
        liste.innerHTML = '<p class="text-muted">Aucun message</p>';
        return;
    }
    liste.innerHTML = messages.map(msg => `
        <div class="message-item ${msg.is_read ? '' : 'unread'}">
            <div class="message-sender">${msg.sender_name || 'Utilisateur'}</div>
            <p>${msg.content}</p>
            <small>${msg.sent_at}</small>
        </div>
    `).join('');
}

// ============================================
// Configurateurs Événements
// ============================================
function configurerEvenements() {
    // Navigation
    document.querySelectorAll('.nav-link').forEach(lien => {
        lien.addEventListener('click', (e) => {
            e.preventDefault();
            const section = e.currentTarget.dataset.section;
            
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
            e.currentTarget.classList.add('active');
            
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.getElementById(section + '-section').classList.add('active');
        });
    });

    // Déconnexion
    document.getElementById('logoutBtn').addEventListener('click', () => {
        if (confirm('Êtes-vous sûr de vouloir vous déconnecter?')) {
            localStorage.removeItem('utilisateur');
            window.location.href = 'login.html';
        }
    });
}



function modifierRdV(id) {
    alert(`Édition rendez-vous ${id}`);
}

// ============================================
// Créer Rendez-vous
// ============================================
async function creerRdV(donnees) {
    try {
        const reponse = await fetch(`${URL_API}appointments.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(donnees)
        });
        const resultat = await reponse.json();
        if (resultat.success) {
            alert('Rendez-vous créé!');
            chargerRdV();
        }
    } catch (erreur) {
        console.error('Erreur création rendez-vous:', erreur);
    }
}

// ============================================
// Enregistrer Signes Vitaux
// ============================================
async function enregistrerSignesVitaux(donnees) {
    try {
        const utilisateur = JSON.parse(localStorage.getItem('utilisateur'));
        const reponse = await fetch(`${URL_API}vitals.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                patient_id: utilisateur.id,
                ...donnees
            })
        });
        const resultat = await reponse.json();
        if (resultat.success) {
            alert('Signes vitaux enregistrés!');
            chargerSignesVitaux();
        }
    } catch (erreur) {
        console.error('Erreur signes vitaux:', erreur);
    }
}

// ============================================
// Envoyer Message
// ============================================
async function envoyerMessage(idRecepteur, contenu) {
    try {
        const utilisateur = JSON.parse(localStorage.getItem('utilisateur'));
        const reponse = await fetch(`${URL_API}messages.php`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                sender_id: utilisateur.id,
                receiver_id: idRecepteur,
                content: contenu
            })
        });
        const resultat = await reponse.json();
        if (resultat.success) {
            chargerMessages();
        }
    } catch (erreur) {
        console.error('Erreur envoi message:', erreur);
    }
}
