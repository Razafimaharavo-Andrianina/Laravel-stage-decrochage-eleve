<template>
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <h1 class="text-center  page-title" >Informations santé de tous les élèves</h1>

        <!-- Champ de recherche -->
        <div class="mb-3">
          <input
            type="text"
            v-model="searchQuery"
            style="height: 50px;"
            class="form-control shadow-xl"
            placeholder="Rechercher un élève (maticule, nom ou prénom)..."
          />
        </div>

        <div v-if="filteredResult.length" class="table-responsive">
          <div class="table-wrapper">
          <table class="modern-table">
            <thead >
              <tr>
                <th>Matricule</th>
                <th>Élève</th>
                <th>Condition</th>
                <th>Remarques</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="sa in filteredResult" :key="sa.id">
                <td>{{ sa.eleve.matricule }}</td>
                <td>{{ sa.eleve ? sa.eleve.nom + ' ' + sa.eleve.prenom : 'Élève introuvable' }}</td>
                <td>{{ sa.condition }}</td>
                <td>{{ sa.remarques || '-' }}</td>
              </tr>
            </tbody>
          </table>
          </div>
        </div>

        <div v-else class="alert alert-info text-center">
          Aucune information santé enregistrée pour cet élève
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
// Pour SPA : importer le layout Admin
import AdminLayout from '@/Layouts/AdminLayout.vue';
defineOptions({ layout: AdminLayout });
</script>

<script>
import axios from 'axios';

export default {
  name: 'AdminSante',
  data() {
    return {
      result: [],
      searchQuery: '', // 🔍 mot-clé saisi
    };
  },
  computed: {
    filteredResult() {
  if (!this.searchQuery.trim()) return this.result;
  const query = this.searchQuery.toLowerCase();
  return this.result.filter(sa =>
    sa.eleve &&
    (
      sa.eleve.nom.toLowerCase().includes(query) ||
      sa.eleve.prenom.toLowerCase().includes(query)||
      sa.eleve.matricule && sa.eleve.matricule.toLowerCase().includes(query)
    )
  );
}

  },
  created() {
    axios
      .get("/admin/santes-data")
      .then(({ data }) => {
      this.result = data.sort((a, b) => a.eleve.id - b.eleve.id);
    })
      //.then(({ data }) => (this.result = data))
      .catch((err) => console.error(err));
  },
};
</script>
<style scoped>
.page-title {
    font-size:2.5rem;
    color: #1e3a8a;
 }
  
.table-wrapper {
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
  overflow: hidden;
}

.modern-table {
  width: 100%;
  border-collapse: separate; /* important pour que border-radius fonctionne */
  border-spacing: 0;
  border-radius: inherit; /* hérite de l’arrondi du conteneur */
}

.modern-table thead {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
  border-radius: 50px;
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
</style>