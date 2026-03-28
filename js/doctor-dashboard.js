// Tableau de Bord Médecin JavaScript

document.addEventListener("DOMContentLoaded", () => {
  const utilisateur = JSON.parse(localStorage.getItem("user"));
  
  // Vérifier le rôle médecin
  if (!utilisateur || utilisateur.role !== "médecin") {
    window.location.href = "login.html";
    return;
  }

  // Initialiser le tableau de bord
  document.getElementById("userName").textContent = utilisateur.nom_complet || "Médecin";
  configurationNavigation();
  chargerDonneesTbD();
  configurationRecherche();
  configurerEvenements();
  chargerDonneesProfil();
});

// ====== Configuration Navigation ======
function configurationNavigation() {
  document.querySelectorAll(".nav-link").forEach(lien => {
    lien.addEventListener("click", (e) => {
      e.preventDefault();
      const section = e.currentTarget.dataset.section;
      changerSection(section);
    });
  });
}

function changerSection(section) {
  document.querySelectorAll(".nav-link").forEach(l => l.classList.remove("active"));
  document.querySelector(`[data-section="${section}"]`).classList.add("active");
  document.querySelectorAll(".section").forEach(s => s.classList.remove("active"));
  document.getElementById(section + "-section").classList.add("active");
}

// ====== Chargement des Données du Tableau de Bord ======
function chargerDonneesTbD() {
  const utilisateur = JSON.parse(localStorage.getItem("user"));
  
  // Charger rendez-vous pour aujourd'hui
  chargerDonneesRdV(utilisateur.id);
  
  // Charger patients
  chargerDonneesPatients(utilisateur.id);
  
  // Charger consultations
  chargerDonneesConsultations(utilisateur.id);
  
  // Charger messages
  chargerDonneesMessages(utilisateur.id);
  
  // Afficher graphiques
  afficherGraphiquesTbD();
}

function chargerDonneesRdV(idMedecin) {
  const aujourd_hui = new Date().toISOString().split('T')[0];
  
  fetch(`http://127.0.0.1:8080/vital/backend/config/api/appointments.php?doctor_id=${idMedecin}&date=${aujourd_hui}`)
    .then(res => res.json())
    .then(donnees => {
      document.getElementById("appointmentCount").textContent = donnees.length || 0;
      afficherRdVProchains(donnees);
      afficherListeRdV(donnees);
    })
    .catch(err => {
      console.log("Erreur chargement rendez-vous:", err);
      document.getElementById("appointmentCount").textContent = "0";
    });
}

function afficherRdVProchains(rdvs) {
  const liste = document.getElementById("upcomingAppointments");
  if (!rdvs.length) {
    liste.innerHTML = '<p class="text-muted">Aucun rendez-vous aujourd\'hui</p>';
    return;
  }
  
  liste.innerHTML = rdvs.slice(0, 5).map(rdv => `
    <div class="appointment-item">
      <div class="appointment-time">${rdv.time || '09:00'}</div>
      <div class="appointment-details">
        <h4>${rdv.patient_name || 'Patient'}</h4>
        <p>${rdv.type || 'Consultation générale'}</p>
      </div>
      <div class="appointment-actions">
        <button class="btn btn-small" onclick="demarrerConsultation(${rdv.id})">Démarrer</button>
      </div>
    </div>
  `).join("");
}

function afficherListeRdV(rdvs) {
  const tbody = document.getElementById("appointmentsList");
  if (!rdvs.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="text-muted text-center">Aucun rendez-vous</td></tr>';
    return;
  }
  
  tbody.innerHTML = rdvs.map(rdv => `
    <tr>
      <td>${rdv.date || '-'}</td>
      <td>${rdv.time || '-'}</td>
      <td>${rdv.patient_name || '-'}</td>
      <td>${rdv.type || '-'}</td>
      <td><span class="badge badge-${rdv.status || 'scheduled'}">${rdv.status || 'Planifié'}</span></td>
      <td>
        <button class="btn btn-xs" onclick="modifierRdV(${rdv.id})" title="Éditer"><i class="fas fa-edit"></i></button>
        <button class="btn btn-xs btn-danger" onclick="annulerRdV(${rdv.id})" title="Annuler"><i class="fas fa-times"></i></button>
      </td>
    </tr>
  `).join("");
}

function chargerDonneesPatients(idMedecin) {
  fetch(`http://127.0.0.1:8080/vital/backend/config/api/users.php?doctor_id=${idMedecin}&role=patient`)
    .then(res => res.json())
    .then(donnees => {
      document.getElementById("patientCount").textContent = donnees.length || 0;
      afficherListePatients(donnees);
    })
    .catch(err => {
      console.log("Erreur chargement patients:", err);
      document.getElementById("patientCount").textContent = "0";
    });
}

function afficherListePatients(patients) {
  const liste = document.getElementById("patientsList");
  if (!patients.length) {
    liste.innerHTML = '<p class="text-muted">Aucun patient</p>';
    return;
  }
  
  liste.innerHTML = patients.map(patient => `
    <div class="patient-card">
      <div class="patient-avatar">
        <i class="fas fa-user"></i>
      </div>
      <div class="patient-info">
        <h4>${patient.nom_complet}</h4>
        <p>${patient.email}</p>
        <small>Inscrit le ${new Date(patient.created_at).toLocaleDateString('fr-FR')}</small>
      </div>
      <div class="patient-actions">
        <button class="btn btn-small" onclick="afficherDossierPatient(${patient.id})">Voir dossier</button>
      </div>
    </div>
  `).join("");
  
  // Configurer filtre
  const champFiltre = document.getElementById("patientFilterInput");
  if (champFiltre) {
    champFiltre.addEventListener("input", () => {
      const requete = champFiltre.value.toLowerCase();
      const filtres = patients.filter(p => p.nom_complet.toLowerCase().includes(requete));
      afficherListePatients(filtres);
    });
  }
}

function chargerDonneesConsultations(idMedecin) {
  fetch(`http://127.0.0.1:8080/vital/backend/config/api/consultations.php?doctor_id=${idMedecin}`)
    .then(res => res.json())
    .then(donnees => {
      document.getElementById("consultationCount").textContent = donnees.length || 0;
      afficherListeConsultations(donnees);
      afficherGraphiqueConsultation(donnees);
    })
    .catch(err => {
      console.log("Erreur chargement consultations:", err);
      document.getElementById("consultationCount").textContent = "0";
    });
}

function afficherListeConsultations(consultations) {
  const tbody = document.getElementById("consultationsList");
  if (!consultations.length) {
    tbody.innerHTML = '<tr><td colspan="6" class="text-muted text-center">Aucune consultation</td></tr>';
    return;
  }
  
  tbody.innerHTML = consultations.map(cons => `
    <tr>
      <td>${cons.date || '-'}</td>
      <td>${cons.patient_name || '-'}</td>
      <td>${cons.diagnostic || '-'}</td>
      <td>${cons.treatment || '-'}</td>
      <td>${cons.follow_up_date || '-'}</td>
      <td>
        <button class="btn btn-xs" onclick="modifierConsultation(${cons.id})" title="Éditer"><i class="fas fa-edit"></i></button>
        <button class="btn btn-xs btn-danger" onclick="supprimerConsultation(${cons.id})" title="Supprimer"><i class="fas fa-trash"></i></button>
      </td>
    </tr>
  `).join("");
  
  // Configurer filtre
  const champFiltre = document.getElementById("consultationFilterInput");
  if (champFiltre) {
    champFiltre.addEventListener("input", () => {
      const requete = champFiltre.value.toLowerCase();
      const filtres = consultations.filter(c => 
        (c.patient_name && c.patient_name.toLowerCase().includes(requete)) || 
        (c.diagnostic && c.diagnostic.toLowerCase().includes(requete))
      );
      afficherListeConsultations(filtres);
    });
  }
}

function chargerDonneesMessages(idMedecin) {
  fetch(`http://127.0.0.1:8080/vital/backend/config/api/messages.php?user_id=${idMedecin}`)
    .then(res => res.json())
    .then(donnees => {
      const nonLus = donnees.filter(m => !m.is_read).length;
      document.getElementById("messageCount").textContent = nonLus;
      document.getElementById("messageBadge").textContent = nonLus;
      afficherListeMessages(donnees);
    })
    .catch(err => console.log("Erreur chargement messages:", err));
}

function afficherListeMessages(messages) {
  const liste = document.getElementById("messagesList");
  if (!messages.length) {
    liste.innerHTML = '<p class="text-muted">Aucun message</p>';
    return;
  }
  
  liste.innerHTML = messages.map(msg => `
    <div class="message-item ${msg.is_read ? '' : 'unread'}">
      <div class="message-sender">${msg.sender_name || 'Utilisateur'}</div>
      <p>${msg.content}</p>
      <small>${msg.sent_at}</small>
    </div>
  `).join("");
}

// ====== Graphiques ======
function afficherGraphiquesTbD() {
  afficherGraphiqueConsultation();
  afficherGraphiqueRdV();
}

function afficherGraphiqueConsultation() {
  const ctx = document.getElementById('consultationChart');
  if (ctx) {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Sem 1', 'Sem 2', 'Sem 3', 'Sem 4'],
        datasets: [{
          label: 'Consultations',
          data: [12, 19, 8, 15],
          borderColor: 'rgb(17,93,90)',
          backgroundColor: 'rgba(17, 93, 90, 0.1)',
          tension: 0.4,
          fill: true
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  }
}

function afficherGraphiqueRdV() {
  const ctx = document.getElementById('appointmentsChart');
  if (ctx) {
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
        datasets: [{
          label: 'Rendez-vous',
          data: [4, 5, 3, 6, 5, 2, 0],
          backgroundColor: '#23c015',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  }
}

// ====== Gestion du Profil ======
function chargerDonneesProfil() {
  const utilisateur = JSON.parse(localStorage.getItem("user"));
  document.getElementById("fullname").value = utilisateur.nom_complet || '';
  document.getElementById("email").value = utilisateur.email || '';
  document.getElementById("specialty").value = utilisateur.specialty || '';
  document.getElementById("license").value = utilisateur.license_number || '';
  document.getElementById("bio").value = utilisateur.bio || '';

  document.getElementById("profileForm").addEventListener("submit", (e) => {
    e.preventDefault();
    alert("Profil enregistré avec succès!");
    // À FAIRE: Implémenter appel API pour sauvegarder profil
  });
}

// ====== Configuration Recherche ======
function configurationRecherche() {
  const champ = document.getElementById("searchInput");
  if (champ) {
    champ.addEventListener("input", function() {
      const requete = this.value.toLowerCase();
      console.log("Recherche pour:", requete);
    });
  }
}

// ====== Configurateurs d'Événements ======
function configurerEvenements() {
  // Boutons
  document.getElementById("addAppointmentBtn")?.addEventListener("click", () => {
    alert("Nouveau rendez-vous");
    // À FAIRE: Implémenter modal ajout rendez-vous
  });

  document.getElementById("addPatientBtn")?.addEventListener("click", () => {
    alert("Ajouter un patient");
    // À FAIRE: Implémenter modal ajout patient
  });

  document.getElementById("newConsultationBtn")?.addEventListener("click", () => {
    alert("Nouvelle consultation");
    // À FAIRE: Implémenter modal nouvelle consultation
  });

  // Déconnexion
  document.getElementById("logoutBtn").addEventListener("click", () => {
    if (confirm("Êtes-vous sûr de vouloir vous déconnecter?")) {
      localStorage.removeItem("user");
      window.location.href = "login.html";
    }
  });

  // Basculer menu mobile
  document.getElementById("menuToggle")?.addEventListener("click", () => {
    document.querySelector(".sidebar").classList.toggle("active");
  });
}

// ====== Fonctions d'Action ======
function demarrerConsultation(idRdV) {
  alert("Démarrage de la consultation " + idRdV);
  // À FAIRE: Implémenter démarrage consultation - peut rediriger vers WebRTC
}

function modifierRdV(idRdV) {
  alert("Édition du rendez-vous " + idRdV);
}

function annulerRdV(idRdV) {
  if (confirm("Êtes-vous sûr d'annuler ce rendez-vous?")) {
    alert("Rendez-vous annulé");
    // À FAIRE: Implémenter appel API annulation
  }
}

function afficherDossierPatient(idPatient) {
  alert("Affichage du dossier patient " + idPatient);
  // À FAIRE: Implémenter modal/page dossier patient
}

function modifierConsultation(idConsultation) {
  alert("Édition de la consultation " + idConsultation);
}

function supprimerConsultation(idConsultation) {
  if (confirm("Êtes-vous sûr?")) {
    alert("Consultation supprimée");
    // À FAIRE: Implémenter appel API suppression
  }
}

function ajouterJourFerme() {
  const date = document.getElementById("closedDate").value;
  if (date) {
    alert("Jour fermé ajouté: " + date);
    // À FAIRE: Implémenter appel API sauvegarde jour fermé
  }
}
