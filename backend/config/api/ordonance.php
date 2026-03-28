<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ordonnances - Vitaal</title>
  <link href="styles/style.CSS" rel="stylesheet">
  <link rel="stylesheet" href="styles/s1.css">
  <link rel="stylesheet" href="styles/s2.css">
  <link rel="stylesheet" href="styles/s3.css">
  <link rel="stylesheet" href="styles/s4.css">
  <link rel="stylesheet" href="styles/s5.css">
  <link rel="stylesheet" href="styles/s6.css">
  <link rel="stylesheet" href="styles/s7.css">
  <link rel="stylesheet" href="styles/s8.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <style>
    .ordonnances-container {
      max-width: 1200px;
      margin: 40px auto;
      padding: 20px;
    }

    .form-section {
      background: #f9f9f9;
      padding: 30px;
      border-radius: 8px;
      margin-bottom: 40px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .form-section h2 {
      margin-top: 0;
      color: #192d64;
      margin-bottom: 20px;
    }

    .form-row {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      gap: 15px;
      margin-bottom: 20px;
    }

    .form-row.full {
      grid-template-columns: 1fr;
    }

    .form-group {
      display: flex;
      flex-direction: column;
    }

    .form-group label {
      margin-bottom: 8px;
      font-weight: 600;
      color: #333;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      padding: 10px;
      border-radius: 4px;
      border: 1px solid #ddd;
      font-size: 14px;
      font-family: Arial, sans-serif;
    }

    .form-group textarea {
      resize: vertical;
      min-height: 80px;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: #192d64;
      box-shadow: 0 0 5px rgba(25, 45, 100, 0.3);
    }

    .btn-submit {
      background: #192d64;
      color: white;
      padding: 12px 30px;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn-submit:hover {
      background: #0f1a3d;
    }

    .btn-delete {
      background: #dc3545;
      color: white;
      padding: 6px 15px;
      border: none;
      border-radius: 4px;
      font-size: 12px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn-delete:hover {
      background: #c82333;
    }

    .ordonnances-table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    .ordonnances-table thead {
      background: #192d64;
      color: white;
    }

    .ordonnances-table th,
    .ordonnances-table td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #eee;
      font-size: 13px;
    }

    .ordonnances-table tbody tr:hover {
      background: #f5f5f5;
    }

    .medicament-badge {
      display: inline-block;
      background: #e3f2fd;
      color: #192d64;
      padding: 4px 8px;
      border-radius: 12px;
      font-weight: 600;
      font-size: 12px;
    }

    .empty-state {
      text-align: center;
      padding: 40px;
      color: #666;
    }

    .empty-state p {
      font-size: 16px;
      margin: 10px 0;
    }

    .message {
      padding: 15px;
      border-radius: 4px;
      margin-bottom: 20px;
      display: none;
    }

    .message.success {
      background: #d4edda;
      color: #155724;
      border: 1px solid #c3e6cb;
      display: block;
    }

    .message.error {
      background: #f8d7da;
      color: #721c24;
      border: 1px solid #f5c6cb;
      display: block;
    }

    @media (max-width: 768px) {
      .form-row {
        grid-template-columns: 1fr;
      }

      .ordonnances-table th,
      .ordonnances-table td {
        padding: 8px;
        font-size: 11px;
      }
    }
  </style>
</head>

<header class="navbar" id="header">
  <div class="nav-list">
    <div class="logo">
      <img src="images/logo.png" alt="">
      <h1>Vitaal</h1>
    </div>
    <ul>
      <li class="dropdown">
        <input type="checkbox" id="Providers-toggle" class="dropdown-toggle" />
        <label for="Providers-toggle" class="dropbtn">
          Pour les Prestataires
          <span class="arrow"></span>
        </label>
        <ul class="dropdown-content">
          <li><a href="consultations.html">Consultation virtuelle</a></li>
          <li><a href="message.html">Messagerie patient</a></li>
          <li><a href="vitals.html">Surveillance à distance</a></li>
          <li><a href="disponibilites.html">Disponibilités</a></li>
        </ul>
      </li>
      <li class="dropdown">
        <input type="checkbox" id="clinics-toggle" class="dropdown-toggle" />
        <label for="clinics-toggle" class="dropbtn">
          Pour les Cliniques
          <span class="arrow"></span>
        </label>
        <ul class="dropdown-content">
          <li><a href="dashboard/">Tableau de bord analytique</a></li>
          <li><a href="appointments.html">Planification multi-prestataires</a></li>
          <li><a href="#">Outils de conformité</a></li>
          <li><a href="vitals.html">Intégration DME</a></li>
        </ul>
      </li>
      <div class="menu"><a href="pricing.html">Tarification</a></div>
    </ul>
  </div>

  <div class="sign">
    <ul>
      <li><a href="login.html" class="btn1">Se connecter</a></li>
      <li><a href="register.html" class="btn2">S'inscrire</a></li>
    </ul>
  </div>
</header>

<body>
  <section class="ordonnances-container">
    <h1 style="text-align: center; color: #192d64; margin-bottom: 40px;">Gérer les Ordonnances</h1>

    <div id="message" class="message"></div>

    <!-- Formulaire d'ajout -->
    <div class="form-section">
      <h2>Ajouter une ordonnance</h2>
      <form id="form-ordonnance">
        <div class="form-row">
          <div class="form-group">
            <label for="id_consultation">Consultation *</label>
            <select id="id_consultation" required>
              <option value="">-- Sélectionner une consultation --</option>
            </select>
          </div>
          <div class="form-group">
            <label for="nom_medicament">Nom du médicament *</label>
            <input type="text" id="nom_medicament" required>
          </div>
          <div class="form-group">
            <label for="dosage">Dosage</label>
            <input type="text" id="dosage" placeholder="Ex: 500mg">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="frequence">Fréquence</label>
            <input type="text" id="frequence" placeholder="Ex: 3 fois par jour">
          </div>
          <div class="form-group">
            <label for="duree">Durée</label>
            <input type="text" id="duree" placeholder="Ex: 7 jours">
          </div>
          <div class="form-group">
            <label for="date_debut">Date de début</label>
            <input type="date" id="date_debut">
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="date_fin">Date de fin</label>
            <input type="date" id="date_fin">
          </div>
          <div class="form-group" style="grid-column: span 2;">
            <label for="instructions">Instructions</label>
            <textarea id="instructions" placeholder="Instructions spécifiques pour le patient"></textarea>
          </div>
        </div>
        <button type="submit" class="btn-submit">Ajouter l'ordonnance</button>
      </form>
    </div>

    <!-- Tableau des ordonnances -->
    <div>
      <h2 style="color: #192d64; margin-bottom: 20px;">Liste des ordonnances</h2>
      <table class="ordonnances-table" id="table-ordonnances">
        <thead>
          <tr>
            <th>Médicament</th>
            <th>Patient</th>
            <th>Dosage</th>
            <th>Fréquence</th>
            <th>Durée</th>
            <th>Date consultation</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="tbody-ordonnances">
        </tbody>
      </table>
      <div id="empty-state" class="empty-state" style="display: none;">
        <p><i class="fas fa-prescription-bottle" style="font-size: 40px; color: #ccc; margin-bottom: 20px; display: block;"></i></p>
        <p>Aucune ordonnance trouvée.</p>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-grid">
      <div class="footer-section">
        <h4 class="accordion-header">Pour les prestataires</h4>
        <ul class="accordion-content">
          <li>Consultation virtuelle</li>
          <li>Messagerie patients</li>
          <li>Planification télésanté</li>
          <li>Surveillance à distance</li>
          <li>Notes cliniques & historique</li>
        </ul>
      </div>
      <div class="footer-section">
        <h4 class="accordion-header">Pour les cliniques</h4>
        <ul class="accordion-content">
          <li>Tableau de bord analytique</li>
          <li>Planification multi-prestataires</li>
          <li>Outils de conformité</li>
          <li>Intégration DSE</li>
        </ul>
      </div>
      <div class="footer-section">
        <h4 class="accordion-header">Entreprise</h4>
        <ul class="accordion-content">
          <li>Qui sommes-nous</li>
          <li>Carrières</li>
          <li>Recherche</li>
          <li>Contact</li>
        </ul>
      </div>
      <div class="footer-section">
        <div class="footer-social">
          <a href="#" aria-label="X"><i class="fab fa-xmark" aria-hidden="true"></i></a>
          <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin" aria-hidden="true"></i></a>
          <a href="#" aria-label="Localisation"><i class="fas fa-map-marker-alt" aria-hidden="true"></i></a>
          <a href="#" aria-label="Paiements"><i class="fas fa-dollar-sign" aria-hidden="true"></i></a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; Vitaal 2025 <a href="#">Conditions d'utilisation</a> <a href="#">Politique de confidentialité</a> <a href="#">Cookies</a></p>
    </div>
  </footer>

  <script>
    // Afficher / masquer message
    function afficherMessage(texte, type = 'success') {
      const msg = document.getElementById('message');
      msg.textContent = texte;
      msg.className = 'message ' + type;
      setTimeout(() => {
        msg.className = 'message';
      }, 4000);
    }

    // Charger les consultations pour le select
    async function chargerConsultations() {
      try {
        const reponse = await fetch('backend/config/api/consultations.php?id_medecin=2', {
          method: 'GET'
        });

        if (!reponse.ok) throw new Error('Erreur réseau');

        const donnees = await reponse.json();
        const select = document.getElementById('id_consultation');
        select.innerHTML = '<option value="">-- Sélectionner une consultation --</option>';

        if (donnees.data && donnees.data.length > 0) {
          donnees.data.forEach(consult => {
            const option = document.createElement('option');
            option.value = consult.id;
            option.textContent = `Consultation ${consult.id} - ${consult.nom_patient} (${consult.date_consultation})`;
            select.appendChild(option);
          });
        }
      } catch (err) {
        console.error('Erreur:', err);
        afficherMessage('Erreur lors du chargement des consultations', 'error');
      }
    }

    // Charger les ordonnances
    async function chargerOrdonnances() {
      try {
        const reponse = await fetch('backend/config/api/ordonnances.php?id_medecin=2', {
          method: 'GET'
        });

        if (!reponse.ok) throw new Error('Erreur réseau');

        const donnees = await reponse.json();
        afficherOrdonnances(donnees.data);
      } catch (err) {
        console.error('Erreur:', err);
        afficherMessage('Erreur lors du chargement des ordonnances', 'error');
      }
    }

    // Afficher les ordonnances dans le tableau
    function afficherOrdonnances(ordonnances) {
      const tbody = document.getElementById('tbody-ordonnances');
      const emptyState = document.getElementById('empty-state');

      tbody.innerHTML = '';

      if (!ordonnances || ordonnances.length === 0) {
        emptyState.style.display = 'block';
        return;
      }

      emptyState.style.display = 'none';

      ordonnances.forEach(ord => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td><span class="medicament-badge">${ord.nom_medicament}</span></td>
          <td>${ord.nom_patient}</td>
          <td>${ord.dosage || '-'}</td>
          <td>${ord.frequence || '-'}</td>
          <td>${ord.duree || '-'}</td>
          <td>${new Date(ord.date_consultation).toLocaleDateString('fr-FR')}</td>
          <td>
            <button class="btn-delete" onclick="supprimerOrdonnance(${ord.id})">
              <i class="fas fa-trash"></i> Supprimer
            </button>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    // Ajouter une ordonnance
    document.getElementById('form-ordonnance').addEventListener('submit', async function(e) {
      e.preventDefault();

      const id_consultation = document.getElementById('id_consultation').value;
      const nom_medicament = document.getElementById('nom_medicament').value;

      if (!id_consultation || !nom_medicament) {
        afficherMessage('Consultation et nom du médicament sont obligatoires', 'error');
        return;
      }

      // Récupérer les infos de la consultation sélectionnée
      const select = document.getElementById('id_consultation');
      const option = select.options[select.selectedIndex];
      const consultationText = option.textContent;
      const patientMatch = consultationText.match(/-\s([^()]+)\s\(/);
      const nom_patient = patientMatch ? patientMatch[1] : '';

      // Trouver id_patient (simplifié, en réalité faudrait une API pour ça)
      let id_patient = null;
      try {
        const consultRes = await fetch(`backend/config/api/consultations.php?id=${id_consultation}`, { method: 'GET' });
        const consultData = await consultRes.json();
        if (consultData.data && consultData.data.length > 0) {
          id_patient = consultData.data[0].id_patient;
        }
      } catch (err) {
        console.error('Erreur récupération patient:', err);
      }

      try {
        const reponse = await fetch('backend/config/api/ordonnances.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            id_consultation: parseInt(id_consultation),
            id_patient: id_patient,
            id_medecin: 2,
            nom_medicament,
            dosage: document.getElementById('dosage').value,
            frequence: document.getElementById('frequence').value,
            duree: document.getElementById('duree').value,
            instructions: document.getElementById('instructions').value,
            date_debut: document.getElementById('date_debut').value,
            date_fin: document.getElementById('date_fin').value
          })
        });

        const data = await reponse.json();

        if (data.success) {
          afficherMessage('Ordonnance ajoutée avec succès!', 'success');
          document.getElementById('form-ordonnance').reset();
          chargerOrdonnances();
        } else {
          afficherMessage(data.message || 'Erreur lors de l\'ajout', 'error');
        }
      } catch (err) {
        console.error('Erreur:', err);
        afficherMessage('Erreur serveur', 'error');
      }
    });

    // Supprimer une ordonnance
    async function supprimerOrdonnance(id) {
      if (!confirm('Êtes-vous sûr de vouloir supprimer cette ordonnance ?')) return;

      try {
        const reponse = await fetch('backend/config/api/ordonnances.php', {
          method: 'DELETE',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id })
        });

        const data = await reponse.json();

        if (data.success) {
          afficherMessage('Ordonnance supprimée avec succès!', 'success');
          chargerOrdonnances();
        } else {
          afficherMessage(data.message || 'Erreur lors de la suppression', 'error');
        }
      } catch (err) {
        console.error('Erreur:', err);
        afficherMessage('Erreur serveur', 'error');
      }
    }

    // Charger les données au démarrage
    document.addEventListener('DOMContentLoaded', function() {
      chargerConsultations();
      chargerOrdonnances();
    });

    // Gestion du footer accordion
    document.addEventListener("DOMContentLoaded", function () {
      const headers = document.querySelectorAll(".accordion-header");

      headers.forEach(header => {
        header.addEventListener("click", () => {
          const isActive = header.classList.contains("active");

          headers.forEach(h => {
            h.classList.remove("active");
            const content = h.nextElementSibling;
            if (content && content.classList.contains("accordion-content")) {
              content.style.maxHeight = null;
            }
          });

          if (!isActive) {
            header.classList.add("active");
            const content = header.nextElementSibling;
            if (content && content.classList.contains("accordion-content")) {
              content.style.maxHeight = content.scrollHeight + "px";
            }
          }
        });
      });
    });
  </script>
</body>

</html>