<template>
<div>
      <h2 class="text-center mb-4 fw-bold" style="color: #1e3a8a;">
        Prédiction du risque de décrochage scolaire
      </h2>
     <!-- Barre de filtres -->
<div class="d-flex flex-wrap align-items-center mb-4 gap-2">
  <!-- Sélection par classe -->
  <div class="filter-classe">
    <select v-model="selectedClasse" class="form-select" style="height: 50px; min-width: 220px;">
      <option value="">Toutes les classes</option>
      <option v-for="c in classes" :key="c" :value="c">{{ c }}</option>
    </select>
  </div>
   <!-- Sélection par niveau de risque -->
  <div class="filter-classe">
    <select v-model="selectedNiveau" class="form-select" style="height: 50px; min-width: 220px;">
      <option value="">Tous les niveaux</option>
      <option value="Faible">Risque Faible</option>
      <option value="Moyen">Risque Moyen</option>
      <option value="Élevé">Risque Elevé</option>
      
    </select>
  </div>

  <!-- Barre de recherche -->
  <div class="search-wrapper flex-grow-1">
    <input
      v-model="search"
      type="text"
      class="form-control"
      style="height: 50px;"
      placeholder="Rechercher un élève par maticule, nom ou prénom..."
    />
  </div>

  <!-- Boutons d'action -->
  <div class="action-buttons d-flex gap-2">
    <button @click="downloadPDF" class="btn btn-danger" style="height: 50px;">
      📄 Télécharger en PDF
    </button>
    <button @click="loadPredictions" class="btn btn-info" style="height: 50px; width: 50px;">
      🔄
    </button>
  </div>
</div>
      <!-- Tableau des résultats -->
      <div v-if="loading" class="text-center mt-4">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-2">Analyse en cours...</p>
      </div>

      <table v-else class="modern-table table-hover mt-3">
        <thead class="table-primary text-center">
          <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Classe</th>
            <th>Score (%)</th>
            <th>Niveau de risque</th>
            <th>Détaille des facteurs de décrochage</th>
          </tr>
        </thead>
        <tbody>
  <tr
    v-for="(p, index) in filteredPredictions"
    :key="index"
    :class="{
      'table-success': p.niveau_risque === 'Faible',
      'table-warning': p.niveau_risque === 'Moyen',
      'table-danger': p.niveau_risque === 'Élevé'
    }"
  >
    <td>{{ p.matricule }}</td>
    <td>{{ p.nom }}</td>
    <td>{{ p.prenom }}</td>
    <td class="text-center">{{ p.classe }}</td>
    <td class="text-center">{{ p.score_percent }}%</td>
    <td class="text-center"><strong>{{ p.niveau_risque }}</strong></td>
    <td>
      {{ p.commentaire }}
      <div class="mt-2">
        <button class="btn btn-sm btn-outline-primary" @click="openContact(p)">Contacter par e-mail</button>
      </div>
    </td>
  </tr>
  <tr v-if="filteredPredictions.length === 0">
    <td colspan="5" class="text-center text-muted">Aucun résultat trouvé.</td>
  </tr>
</tbody>

      </table>
       <!-- 💬 MODALE D’ENVOI D’EMAIL -->
    <div
      v-if="showModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="background-color: rgba(0, 0, 0, 0.5);"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h6 class="modal-title">
              Contacter {{ selectedEleve.prenom }} {{ selectedEleve.nom }}
            </h6>
            <button type="button" class="btn-close" @click="closeModal"></button>
          </div>
          <div class="modal-body">
            <p><strong>Niveau de risque :</strong> {{ selectedEleve.niveau_risque }}</p>
            <p><strong>Détails :</strong> {{ selectedEleve.commentaire }}</p>

            <textarea
              v-model="message"
              class="form-control"
              rows="12"
              placeholder="Écris ton message ici..."
            ></textarea>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal">Annuler</button>
            <button type="button" class="btn btn-primary" @click="sendMail">Envoyer</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Importer le layout authentifié
import AdminLayout from '@/Layouts/AdminLayout.vue'
defineOptions({ layout: AdminLayout })
</script>

<script>
import axios from 'axios'
//pour le pdf
import jsPDF from 'jspdf'
import autoTable from 'jspdf-autotable'

export default {
  name: 'Prediction',
  data() {
    return {
      predictions: [],
      search: '',
      loading: false,
      //pour le mail
      showModal: false,
      selectedEleve: {},
      message: '',
      //pour le select par classe
      selectedClasse: '',
      classes: [],
      selectedNiveau: '',
    }
  },
  computed: {
    /*filteredPredictions() {
      if (!this.search) return this.predictions
      const term = this.search.toLowerCase()
      return this.predictions.filter(
        p =>
          p.nom.toLowerCase().includes(term) ||
          p.prenom.toLowerCase().includes(term)
      )
    }*/
 filteredPredictions() {
  const term = this.search.toLowerCase().trim()

  return this.predictions.filter(p => {
    // filtre par recherche
    const matchSearch = !term || 
      (p.nom && p.nom.toLowerCase().includes(term)) ||
      (p.prenom && p.prenom.toLowerCase().includes(term))||
      (p.matricule && p.matricule.toLowerCase().includes(term))

    // filtre par classe
    const matchClasse = !this.selectedClasse || p.classe === this.selectedClasse
    // filtre par  niveau
    const matchNiveau = !this.selectedNiveau || p.niveau_risque === this.selectedNiveau


    return matchSearch && matchClasse && matchNiveau
  })
}

  },
  methods: {
    loadPredictions() {
      this.loading = true
      axios
        .get('/admin/predictions-data')
        .then(({ data }) => {
          this.predictions = data
          // récupérer toutes les classes uniques pour le select
          this.classes = [...new Set(data.map(e => e.classe))].sort()
          this.loading = false
        })
        .catch(err => {
          console.error(err)
          alert('Erreur lors de l’analyse ❌')
          this.loading = false
        })
    },
      /*openContact(p) {
  const message = prompt(
    `Message à envoyer à ${p.prenom} ${p.nom} :`,
    "Bonjour, votre niveau de risque nécessite un suivi. Merci de consulter votre tableau de bord."
  );
  
  if (!message) return;

  axios.post("/admin/contacter-eleve", {
    eleve_id: p.id,
    message: message
  })
  .then(res => {
    alert(res.data.success);
  })
  .catch(err => {
    console.error(err);
    alert("Erreur lors de l'envoi de l'e-mail ❌");
  });
},*/
    // ✅ Ouvre la modale avec les infos de l’élève
    openContact(p) {
      this.selectedEleve = p
      this.message = `Bonjour ${p.prenom} ${p.nom},

       Nous avons constaté que votre niveau de risque est actuellement **${p.niveau_risque.toLowerCase()}**${
         p.commentaire
           ? `, en raison de ${p.commentaire.toLowerCase()}.`
           : '.'
       }

       Afin d’en discuter ensemble et de vous accompagner au mieux, **merci de passer au bureau de l’administration dès que possible** (idéalement dans les prochains jours).

       Vous pouvez également suivre l’évolution de votre situation sur votre "tableau de bord personnalisé".

       À très bientôt,  
       L’équipe administrative.`
      this.showModal = true
    },

    // ✅ Ferme la modale
    closeModal() {
      this.showModal = false
      this.selectedEleve = {}
      this.message = ''
    },

    // ✅ Envoie le message
    sendMail() {
      if (!this.message.trim()) {
        alert('Veuillez écrire un message avant envoi.')
        return
      }

      axios.post('/admin/contacter-eleve', {
        eleve_id: this.selectedEleve.id,
        message: this.message
      })
      .then(res => {
        alert(res.data.success)
        this.closeModal()
      })
      .catch(err => {
        console.error(err)
        alert("Erreur lors de l'envoi de l'e-mail ❌")
      })
    },
    //pdf
downloadPDF() {
  const pdf = new jsPDF('p', 'mm', 'a4')

  pdf.setFontSize(16)
  pdf.text('Rapport des prédictions de risque de décrochage scolaire', 14, 15)
  pdf.setFontSize(11)
  pdf.text(`Administration Scolaire                        Date : ${new Date().toLocaleDateString('fr-FR')}`, 14, 23)

  const columns = [
    { header: 'Matricule', dataKey: 'matricule' },
    { header: 'Nom', dataKey: 'nom' },
    { header: 'Prénom', dataKey: 'prenom' },
    { header: 'Classe', dataKey: 'classe' },
    { header: 'Score (%)', dataKey: 'score_percent' },
    { header: 'Niveau de risque', dataKey: 'niveau_risque' },
    { header: 'Détaille des facteurs de décrochage', dataKey: 'commentaire' }
  ]

  const rows = this.filteredPredictions.map(p => ({
    matricule: p.matricule,
    nom: p.nom,
    prenom: p.prenom,
     classe: p.classe,
    score_percent: p.score_percent + '%',
    niveau_risque: p.niveau_risque,
    commentaire: p.commentaire || '-',
  }))

  // ✅ Utilise la fonction importée
  autoTable(pdf, {
    startY: 30,
    head: [columns.map(c => c.header)],
    body: rows.map(r => Object.values(r)),
    theme: 'grid',
    showHead: 'firstPage',
    styles: {
      fontSize: 10,
      cellPadding: 3,
      overflow: 'linebreak',
    },
    headStyles: {
      fillColor: [41, 128, 185],
      textColor: 255,
      fontStyle: 'bold',
    },
    alternateRowStyles: {
      fillColor: [240, 240, 240],
    },
  })

  const pageCount = pdf.internal.getNumberOfPages()
  for (let i = 1; i <= pageCount; i++) {
    pdf.setPage(i)
    pdf.setFontSize(9)
    pdf.text(`Page ${i} sur ${pageCount}`, 180, 290)
  }

  pdf.save('predictions.pdf')
},

  
},
  mounted() {
    this.loadPredictions()
  }
}
</script>

<style scoped>
.container {
  max-width: 1000px;
}
.table th,
.table td {
  vertical-align: middle;
}
/* style ajouter*/
.modern-table {
  width: 100%;
  border-collapse: separate; /* important pour arrondir */
  border-spacing: 0;         /* supprimer les espaces */
  border-radius: 12px;       /* arrondi sur table entière */
  overflow: hidden;          /* clip les coins */
}

.modern-table thead {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
  color: white;
}

.modern-table th, .modern-table td {
  padding: 1rem;
  text-align: center;
}

/* Supprime l'écrasement des classes Bootstrap pour tbody */
.modern-table tbody tr.table-success {
  background-color: #d1fae5 !important; /* vert clair */
}

.modern-table tbody tr.table-warning {
  background-color: #fef3c7 !important; /* jaune clair */
}

.modern-table tbody tr.table-danger {
  background-color: #fee2e2 !important; /* rouge clair */
}
/* Barre de filtres */
.filter-classe select,
.search-wrapper input,
.action-buttons button {
  border-radius: 8px; /* coins arrondis */
  font-size: 0.95rem;
}

/* Ajouter un peu de box-shadow pour un effet moderne */
.filter-classe select,
.search-wrapper input,
.action-buttons button {
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

/* Espacement entre les boutons */
.action-buttons button {
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Ajustement responsive */
@media (max-width: 768px) {
  .d-flex.flex-wrap {
    flex-direction: column;
    gap: 10px;
  }
  .search-wrapper {
    width: 100%;
  }
}


</style>
