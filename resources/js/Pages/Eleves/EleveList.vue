<template>
  <div class="modern-container">
    
    <div class="page-header">
      <h1 class="page-title">Gestion des élèves inscrits</h1>
    </div>
  <!--barre d’action unifiée -->
<div class="toolbar">
  <div class="left-actions">
    <Link :href="route('ajout-eleve')" class="btn-action blue">
      <i class="fas fa-user-plus"></i>
      Ajouter un élève
    </Link>

    <input type="file" ref="fileInput" accept=".xlsx,.csv" class="hidden" @change="handleFileUpload" />
  </div>

  <div class="right-search">
    <div class="search-box">
      <i class="fas fa-search"></i>
      <input
        v-model="search"
        type="text"
        placeholder="Rechercher un élève..."
      />
    </div>
  </div>
</div>

    <!-- Tableau -->
    <div v-if="filteredEleves.length" class="table-wrapper">
      <table class="modern-table">
        <thead>
          <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Établissement d'origine</th>
            <th>Classe</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="el in filteredEleves" :key="el.id">
            <td>{{ el.matricule }}</td>
            <td>{{ el.nom }}</td>
            <td>{{ el.prenom }}</td>
            <td>{{ el.etablissement }}</td>
            <td>{{ el.classe }}</td>
            <td>
               <button 
                 class="action-btn" 
                 @click="voirDetails(el.eleve_id)">
                 <i class="fas fa-eye btn-icon"></i>
                 Voir détails
               </button>
               <span v-if="el.nom === 'Informations personnelles pas encore remplies'" class="text-gray-500 text-sm">({{ el.email }})</span>
             </td>

          </tr>
        </tbody>
      </table>
    </div>

    <!-- État vide -->
    <div v-else class="empty-state">
      <i class="fas fa-user-graduate empty-icon"></i>
      <p>Aucun élève trouvé</p>
    </div>
  </div>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
//sans l'import <Link> est traité comme un simple texte HTML inconnu
import { Link } from '@inertiajs/vue3';
defineOptions({ layout: AdminLayout });

</script>
<script>
import axios from "axios";

export default {
  name: "EleveList",
  data() {
    return {
      eleves: [],
      file: null, // Fichier Excel sélectionné
      search: "",
    };
  },

  created() {
    axios
      .get("/admin/eleves-data")
      .then(({ data }) => (this.eleves = data))
      .catch((err) => console.error(err));
  },

  computed: {
    filteredEleves() {
      if (!this.search) return this.eleves;
      const term = this.search.toLowerCase();
      return this.eleves.filter(
        (el) =>
          el.nom.toLowerCase().includes(term) ||
          el.prenom.toLowerCase().includes(term) ||
          el.etablissement.toLowerCase().includes(term)||
          (el.matricule && el.matricule.toLowerCase().includes(term))
      );
    },
  },

  methods: {
    voirDetails(id) {
      this.$inertia.visit(`/admin/eleves/${id}`);
    },

    handleFileUpload(event) {
      this.file = event.target.files[0];
      if (this.file) {
        this.importEleves();
      }
    },

    async importEleves() {
      if (!this.file) {
        alert("Veuillez sélectionner un fichier Excel d'abord !");
        return;
      }

      const formData = new FormData();
      formData.append("file", this.file);

      try {
        await axios.post("/admin/eleves/import", formData, {
          headers: { "Content-Type": "multipart/form-data" },
        });

        alert("✅ Importation réussie !");
        this.file = null;
        // Recharge la page pour actualiser la liste
        location.reload();
      } catch (error) {
        console.error(error.response?.data || error);
        alert("❌ Erreur lors de l’importation. Vérifie ton fichier Excel.");
      }
    },
  },
};
</script>


<style scoped>
/* ✅ Nouvelle barre d’action */
.toolbar {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 2rem;
  gap: 1rem;
  background: #f9fafb;
  border: 1px solid #e5e7eb;
  padding: 1rem 1.5rem;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
}
.left-actions {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.btn-action {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.6rem 1rem;
  font-size: 0.9rem;
  font-weight: 500;
  border: none;
  border-radius: 10px;
  color: white;
  cursor: pointer;
  text-decoration: none;
  transition: all 0.3s ease;
}

.btn-action.blue {
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.btn-action.green {
  background: linear-gradient(135deg, #10b981, #047857);
}

.btn-action:hover {
  transform: translateY(-2px);
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
}

/* 🔍 Barre de recherche stylée */
.search-box {
  position: relative;
  display: flex;
  align-items: center;
  background: white;
  border: 1.5px solid #d1d5db;
  border-radius: 10px;
  padding: 0.4rem 0.75rem;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
}

.search-box i {
  color: #9ca3af;
  margin-right: 0.5rem;
}

.search-box input {
  border: none;
  outline: none;
  padding: 0.4rem 0.5rem;
  width: 420px;
  font-size: 0.95rem;
}

.search-box input:focus {
  outline: none;
}
.actions-row {
  display: flex;
  justify-content: space-between;
  margin-bottom: 1rem;
}
.hidden {
  display: none;
}
.modern-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
}

.page-header {
  text-align: center;
  margin-bottom: 2rem;
}

.page-title {
  font-size: 2.25rem;
  font-weight: 700;
  color: #1e3a8a;
  margin-bottom: 0.5rem;
}

.page-subtitle {
  color: #6b7280;
  font-size: 1.1rem;
}

.search-container {
  display: flex;
  justify-content: flex-end;
  margin-bottom: 2rem;
}

.search-input {
  width: 300px;
  padding: 0.75rem 1rem;
  border: 2px solid #e5e7eb;
  border-radius: 12px;
  font-size: 0.95rem;
  transition: all 0.3s ease;
  background: #ffffff;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.search-input:focus {
  outline: none;
  border-color: #3730a3;
  box-shadow: 0 0 0 3px rgba(55, 48, 163, 0.1);
}

.table-wrapper {
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  overflow: hidden;
}

.modern-table {
  width: 100%;
  border-collapse: collapse;
}

.modern-table thead {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
}

.modern-table th {
  padding: 1.25rem 1.5rem;
  text-align: left;
  color: white;
  font-weight: 600;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.modern-table tbody tr {
  border-bottom: 1px solid #f3f4f6;
  transition: background-color 0.2s ease;
}

.modern-table tbody tr:hover {
  background-color: #f8fafc;
}

.modern-table td {
  padding: 1.25rem 1.5rem;
  color: #374151;
  font-size: 0.95rem;
}

.action-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.6rem 1.2rem;
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  text-decoration: none;
}

.action-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(55, 48, 163, 0.3);
}

.btn-icon {
  font-size: 0.8rem;
}

.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.empty-icon {
  font-size: 3rem;
  color: #9ca3af;
  margin-bottom: 1rem;
}

.empty-state p {
  color: #6b7280;
  font-size: 1.1rem;
  margin: 0;
}

@media (max-width: 768px) {
  .modern-container {
    padding: 1rem;
  }
  
  .page-title {
    font-size: 1.75rem;
  }
  
  .search-container {
    justify-content: stretch;
  }
  
  .search-input {
    width: 100%;
  }
  
  .table-wrapper {
    overflow-x: auto;
  }
  
  .modern-table {
    min-width: 600px;
  }
}
</style>