// Tableau de Bord Administrateur JavaScript
// Gérer toutes les fonctionnalités administrateur

document.addEventListener("DOMContentLoaded", () => {
  const utilisateur = JSON.parse(localStorage.getItem("user"));
  
  // Vérifier le rôle administrateur
  if (!utilisateur || utilisateur.role !== "admin") {
    window.location.href = "login.html";
    return;
  }

  // Initialiser le tableau de bord
  document.getElementById("userName").textContent = utilisateur.nom_complet || "Administrateur";
  configurationNavigation();
  chargerDonneesTbD();
  configurationRecherche();
  configurerEvenements();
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

  // Charger données spécifiques à section
  if (section === "users") chargerUtilisateurs();
  else if (section === "doctors") chargerMedecins();
  else if (section === "appointments") chargerRdV();
  else if (section === "consultations") chargerConsultations();
  else if (section === "analytics") chargerAnalytique();
}

// ====== Chargement Données Tableau de Bord ======
function chargerDonneesTbD() {
  // Charger statistiques KPI
  fetch("http://127.0.0.1:8080/vital/backend/config/api/users.php")
    .then(res => res.json())
    .then(donnees => {
      const total = donnees.length;
      const medecins = donnees.filter(u => u.role === "médecin").length;
      const patients = donnees.filter(u => u.role === "patient").length;
      
      document.getElementById("totalUsers").textContent = total;
      document.getElementById("totalDoctors").textContent = medecins;
      
      afficherActiviteRecente(donnees);
    }).catch(err => console.log("Erreur chargement utilisateurs:", err));

  // Charger rendez-vous
  fetch("http://127.0.0.1:8080/vital/backend/config/api/appointments.php")
    .then(res => res.json())
    .then(donnees => {
      const ceMois = donnees.filter(a => {
        const dateRdV = new Date(a.date);
        const maintenant = new Date();
        return dateRdV.getMonth() === maintenant.getMonth() && dateRdV.getFullYear() === maintenant.getFullYear();
      });
      document.getElementById("totalAppointments").textContent = ceMois.length;
      afficherGraphiquesRdV(donnees);
    }).catch(err => console.log("Erreur chargement rendez-vous:", err));

  // Charger consultations
  fetch("http://127.0.0.1:8080/vital/backend/config/api/consultations.php")
    .then(res => res.json())
    .then(donnees => {
      const ceMois = donnees.filter(c => {
        const dateConsultation = new Date(c.date);
        const maintenant = new Date();
        return dateConsultation.getMonth() === maintenant.getMonth() && dateConsultation.getFullYear() === maintenant.getFullYear();
      });
      document.getElementById("totalConsultations").textContent = ceMois.length;
    }).catch(err => console.log("Erreur chargement consultations:", err));
}

function afficherActiviteRecente(utilisateurs) {
  const liste = document.getElementById("recentActivity");
  const utilisateursRecents = utilisateurs.slice(-5).reverse();
  
  liste.innerHTML = utilisateursRecents.map(uti => `
    <div class="activity-item">
      <div class="activity-icon" style="background: ${uti.role === 'médecin' ? '#e3f2fd' : '#f3e5f5'};">
        <i class="fas ${uti.role === 'médecin' ? 'fa-stethoscope' : 'fa-user'}"></i>
      </div>
      <div class="activity-details">
        <strong>${uti.nom_complet}</strong>
        <p>${uti.role === 'médecin' ? 'Médecin inscrit' : 'Patient inscrit'}</p>
        <small>${new Date(uti.created_at).toLocaleDateString('fr-FR')}</small>
      </div>
    </div>
  `).join("");
}

// ====== Gestion Utilisateurs ======
function chargerUtilisateurs() {
  fetch("http://127.0.0.1:8080/vital/backend/config/api/users.php")
    .then(res => res.json())
    .then(donnees => afficherListeUtilisateurs(donnees))
    .catch(err => console.log("Erreur chargement utilisateurs:", err));
}

function afficherListeUtilisateurs(utilisateurs) {
  const tbody = document.getElementById("usersList");
  
  tbody.innerHTML = utilisateurs.map(uti => `
    <tr>
      <td>${uti.nom_complet}</td>
      <td>${uti.email}</td>
      <td><span class="badge" style="background: ${uti.role === 'médecin' ? '#e3f2fd' : '#f3e5f5'}; color: ${uti.role === 'médecin' ? '#1976d2' : '#7b1fa2'};">${uti.role === 'médecin' ? 'Médecin' : 'Patient'}</span></td>
      <td><span class="badge badge-scheduled">Actif</span></td>
      <td>${new Date(uti.created_at).toLocaleDateString('fr-FR')}</td>
      <td>
        <button class="btn btn-xs" onclick="modifierUtilisateur(${uti.id})" title="Éditer"><i class="fas fa-edit"></i></button>
        <button class="btn btn-xs btn-danger" onclick="supprimerUtilisateur(${uti.id})" title="Supprimer"><i class="fas fa-trash"></i></button>
      </td>
    </tr>
  `).join("");

  // Configurer filtres
  configurerFiltresUtilisateurs(utilisateurs);
}

function configurerFiltresUtilisateurs(utilisateurs) {
  const filtreRole = document.getElementById("roleFilter");
  const champFiltreUtilisateur = document.getElementById("userFilterInput");

  filtreRole.addEventListener("change", () => {
    const role = filtreRole.value;
    const filtres = role ? utilisateurs.filter(u => u.role === role) : utilisateurs;
    afficherListeUtilisateurs(filtres);
  });

  champFiltreUtilisateur.addEventListener("input", () => {
    const requete = champFiltreUtilisateur.value.toLowerCase();
    const filtres = utilisateurs.filter(u => u.nom_complet.toLowerCase().includes(requete));
    afficherListeUtilisateurs(filtres);
  });
}

function modifierUtilisateur(idUtilisateur) {
  alert("Édition utilisateur " + idUtilisateur);
  // À FAIRE: Implémenter modal édition utilisateur
}

function supprimerUtilisateur(idUtilisateur) {
  if (confirm("Supprimer cet utilisateur?")) {
    alert("Utilisateur supprimé");
    // À FAIRE: Implémenter appel API suppression
  }
}

// ====== Gestion Médecins ======
function chargerMedecins() {
  fetch("http://127.0.0.1:8080/vital/backend/config/api/users.php?role=médecin")
    .then(res => res.json())
    .then(donnees => afficherListeMedecins(donnees))
    .catch(err => console.log("Erreur chargement médecins:", err));
}

function afficherListeMedecins(medecins) {
  const liste = document.getElementById("doctorsList");
  
  if (!medecins.length) {
    liste.innerHTML = '<p class="text-muted">Aucun médecin trouvé</p>';
    return;
  }

  liste.innerHTML = medecins.map(medecin => `
    <div class="doctor-card">
      <div class="doctor-avatar">
        <i class="fas fa-stethoscope"></i>
      </div>
      <div class="doctor-info">
        <h4>${medecin.nom_complet}</h4>
        <p>${medecin.specialty || 'Généraliste'}</p>
        <small>${medecin.email}</small>
        <small>Licence: ${medecin.license_number || 'N/A'}</small>
      </div>
      <div class="doctor-actions">
        <button class="btn btn-small" onclick="modifierMedecin(${medecin.id})"><i class="fas fa-edit"></i> Éditer</button>
        <button class="btn btn-small btn-danger" onclick="supprimerMedecin(${medecin.id})"><i class="fas fa-trash"></i> Supprimer</button>
      </div>
    </div>
  `).join("");

  // Configurer filtre
  const champFiltre = document.getElementById("doctorFilterInput");
  if (champFiltre) {
    champFiltre.addEventListener("input", () => {
      const requete = champFiltre.value.toLowerCase();
      const filtres = medecins.filter(m => 
        m.nom_complet.toLowerCase().includes(requete) || 
        (m.specialty && m.specialty.toLowerCase().includes(requete))
      );
      afficherListeMedecins(filtres);
    });
  }
}

function modifierMedecin(idMedecin) {
  alert("Édition médecin " + idMedecin);
  // À FAIRE: Implémenter modal édition médecin
}

function supprimerMedecin(idMedecin) {
  if (confirm("Supprimer ce médecin?")) {
    alert("Médecin supprimé");
    // À FAIRE: Implémenter appel API suppression
  }
}

// ====== Gestion Rendez-vous ======
function chargerRdV() {
  fetch("http://127.0.0.1:8080/vital/backend/config/api/appointments.php")
    .then(res => res.json())
    .then(donnees => afficherListeRdV(donnees))
    .catch(err => console.log("Erreur chargement rendez-vous:", err));
}

function afficherListeRdV(rdvs) {
  const tbody = document.getElementById("appointmentsList");
  
  tbody.innerHTML = rdvs.map(rdv => `
    <tr>
      <td>${rdv.date}</td>
      <td>${rdv.time}</td>
      <td>${rdv.patient_name || '-'}</td>
      <td>${rdv.doctor_name || '-'}</td>
      <td><span class="badge badge-${rdv.status || 'scheduled'}">${rdv.status || 'Planifié'}</span></td>
      <td>
        <button class="btn btn-xs" onclick="modifierRdV(${rdv.id})"><i class="fas fa-edit"></i></button>
        <button class="btn btn-xs btn-danger" onclick="supprimerRdV(${rdv.id})"><i class="fas fa-trash"></i></button>
      </td>
    </tr>
  `).join("");
}

function modifierRdV(idRdV) {
  alert("Édition rendez-vous " + idRdV);
}

function supprimerRdV(idRdV) {
  if (confirm("Êtes-vous sûr?")) {
    alert("Rendez-vous supprimé");
  }
}

// ====== Gestion Consultations ======
function chargerConsultations() {
  fetch("http://127.0.0.1:8080/vital/backend/config/api/consultations.php")
    .then(res => res.json())
    .then(donnees => afficherListeConsultations(donnees))
    .catch(err => console.log("Erreur chargement consultations:", err));
}

function afficherListeConsultations(consultations) {
  const tbody = document.getElementById("consultationsList");
  
  tbody.innerHTML = consultations.map(cons => `
    <tr>
      <td>${cons.date}</td>
      <td>${cons.patient_name || '-'}</td>
      <td>${cons.doctor_name || '-'}</td>
      <td>${cons.type || 'Générale'}</td>
      <td>${cons.diagnostic || '-'}</td>
      <td>
        <button class="btn btn-xs" onclick="afficherConsultation(${cons.id})"><i class="fas fa-eye"></i></button>
        <button class="btn btn-xs btn-danger" onclick="supprimerConsultation(${cons.id})"><i class="fas fa-trash"></i></button>
      </td>
    </tr>
  `).join("");
}

function afficherConsultation(idConsultation) {
  alert("Affichage consultation " + idConsultation);
}

function supprimerConsultation(idConsultation) {
  if (confirm("Êtes-vous sûr?")) {
    alert("Consultation supprimée");
  }
}

// ====== Analytique ======
function chargerAnalytique() {
  afficherGraphiquesAnalytique();
}

function afficherGraphiquesAnalytique() {
  // Consultations monthly chart
  const consultationsCtx = document.getElementById('consultationsMonthlyChart');
  if (consultationsCtx) {
    new Chart(consultationsCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
        datasets: [{
          label: 'Consultations',
          data: [65, 59, 80, 81, 56, 55, 40, 70, 85, 90, 95, 105],
          borderColor: '#1565c0',
          backgroundColor: 'rgba(21, 101, 192, 0.1)',
          tension: 0.4
        }]
      },
      options: { responsive: true }
    });
  }

  // Appointments status chart
  const appointmentsCtx = document.getElementById('appointmentsStatusChart');
  if (appointmentsCtx) {
    new Chart(appointmentsCtx, {
      type: 'doughnut',
      data: {
        labels: ['Planifiés', 'Complétés', 'Annulés'],
        datasets: [{
          data: [30, 60, 10],
          backgroundColor: ['#2196f3', '#4caf50', '#f44336']
        }]
      },
      options: { responsive: true }
    });
  }

  // User growth chart
  const userCtx = document.getElementById('userGrowthChart');
  if (userCtx) {
    new Chart(userCtx, {
      type: 'bar',
      data: {
        labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin'],
        datasets: [{
          label: 'Patients',
          data: [50, 65, 80, 95, 110, 130],
          backgroundColor: '#ff9800'
        }, {
          label: 'Médecins',
          data: [10, 12, 15, 18, 20, 22],
          backgroundColor: '#2196f3'
        }]
      },
      options: { responsive: true }
    });
  }

  // Satisfaction chart
  const satCtx = document.getElementById('satisfactionChart');
  if (satCtx) {
    new Chart(satCtx, {
      type: 'radar',
      data: {
        labels: ['Qualité', 'Rapidité', 'Courtoisie', 'Hygiène', 'Équipements'],
        datasets: [{
          label: 'Satisfaction',
          data: [95, 90, 92, 88, 85],
          borderColor: '#4caf50',
          backgroundColor: 'rgba(76, 175, 80, 0.2)'
        }]
      },
      options: { responsive: true }
    });
  }
}

function afficherGraphiquesRdV(rdvs) {
  // Activity chart
  const activityCtx = document.getElementById('activityChart');
  if (activityCtx) {
    new Chart(activityCtx, {
      type: 'line',
      data: {
        labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
        datasets: [
          {
            label: 'Utilisateurs actifs',
            data: [120, 150, 140, 160, 170, 100, 80],
            borderColor: '#1565c0',
            backgroundColor: 'rgba(21, 101, 192, 0.1)'
          },
          {
            label: 'Consultations',
            data: [80, 100, 95, 110, 120, 60, 40],
            borderColor: '#f57c00',
            backgroundColor: 'rgba(245, 124, 0, 0.1)'
          },
          {
            label: 'Rendez-vous',
            data: [60, 75, 70, 85, 90, 50, 30],
            borderColor: '#388e3c',
            backgroundColor: 'rgba(56, 142, 60, 0.1)'
          }
        ]
      },
      options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
      }
    });
  }

  // User distribution
  const distCtx = document.getElementById('userDistributionChart');
  if (distCtx) {
    new Chart(distCtx, {
      type: 'pie',
      data: {
        labels: ['Patients', 'Médecins', 'Admins'],
        datasets: [{
          data: [350, 75, 5],
          backgroundColor: ['#ff9800', '#2196f3', '#4caf50']
        }]
      },
      options: { responsive: true }
    });
  }
}

// ====== Configuration Recherche ======
function configurationRecherche() {
  const champ = document.getElementById("searchInput");
  champ.addEventListener("input", function() {
    const requete = this.value.toLowerCase();
    console.log("Recherche:", requete);
  });
}

// ====== Configurateurs Événements ======
function configurerEvenements() {
  // Boutons
  document.getElementById("addUserBtn")?.addEventListener("click", () => alert("Ajouter utilisateur"));
  document.getElementById("addDoctorBtn")?.addEventListener("click", () => alert("Ajouter médecin"));
  document.getElementById("addAppointmentBtn")?.addEventListener("click", () => alert("Créer rendez-vous"));
  document.getElementById("newConsultationBtn")?.addEventListener("click", () => alert("Nouvelle consultation"));
  
  // Déconnexion
  document.getElementById("logoutBtn").addEventListener("click", () => {
    if (confirm("Déconnexion?")) {
      localStorage.removeItem("user");
      window.location.href = "login.html";
    }
  });

  // Basculer menu mobile
  document.getElementById("menuToggle")?.addEventListener("click", () => {
    document.querySelector(".sidebar").classList.toggle("active");
  });

  // Formulaire paramètres
  document.getElementById("settingsForm")?.addEventListener("submit", (e) => {
    e.preventDefault();
    alert("Paramètres sauvegardés!");
  });

  // Bouton fermeture modal
  document.querySelectorAll(".close").forEach(btnClose => {
    btnClose.addEventListener("click", (e) => {
      e.target.closest(".modal").style.display = "none";
    });
  });
}
