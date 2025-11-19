<template>
  <div class="container py-5">
    <div class="card shadow-lg mx-auto" style="max-width: 700px; border-radius: 20px;">
      <div class="card-header bg-primary text-white text-center">
        <h3 class="mb-0">
          {{ eleve.id ? "Mon profil" : "Compléter mes informations" }}
        </h3>
      </div>

      <div class="card-body p-4">
        <form @submit.prevent="saveData">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Nom</label>
              <input type="text" v-model="eleve.nom" class="form-control" required />
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Prénom</label>
              <input type="text" v-model="eleve.prenom" class="form-control" required />
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label fw-bold">Établissement</label>
              <input type="text" v-model="eleve.etablissement" class="form-control" required />
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Date de naissance</label>
              <input type="date" v-model="eleve.date_naissance" class="form-control" required />
            </div>

            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Adresse</label>
              <input type="text" v-model="eleve.adresse" class="form-control" required />
            </div>

            <div class="col-md-12 mb-3">
              <label class="form-label fw-bold">Email</label>
              <input type="email" v-model="eleve.email" class="form-control" required />
            </div>
          </div>

          <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-4">
              <i class="bi bi-save me-2"></i>
              {{ eleve.id ? "Mettre à jour mes informations" : "Enregistrer" }}
            </button>

            <button v-if="eleve.id" type="button" class="btn btn-secondary ms-3 px-4" @click="resetForm">
              Annuler
            </button>
          </div>
        </form>
      </div>

      <div class="card-footer text-center text-muted small">
        Dernière mise à jour : {{ eleve.updated_at ? formatDate(eleve.updated_at) : "Jamais" }}
      </div>
    </div>
  </div>
</template>
<script setup>//pour SPA
// importer le layout Admin
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

// définir le layout pour ce composant
defineOptions({ layout: AuthenticatedLayout });
</script>
<script>
import axios from "axios";

export default {
  name: "Eleve",
  data() {
    return {
      eleve: {
        id: null,
        nom: "",
        prenom: "",
        etablissement: "",
        date_naissance: "",
        adresse: "",
        email: "",
        updated_at: null,
      },
    };
  },
  created() {
    this.loadEleve();
  },
  methods: {
    // Charger les infos de l’élève connecté
    loadEleve() {
      axios
        .get("/eleves-data")
        .then(({ data }) => {
          if (data.length > 0) this.eleve = data[0]; // si c’est un tableau
          else this.eleve = {}; // sinon vide
        })
        .catch((err) => console.error(err));
    },

    // Enregistrer ou mettre à jour
    saveData() {
      if (this.eleve.id) {
        axios
          .put(`/eleves-data/${this.eleve.id}`, this.eleve)
          .then(() => alert("✅ Informations mises à jour avec succès !"))
          .catch((err) => console.error(err));
      } else {
        axios
          .post("/eleves-data", this.eleve)
          .then(() => alert("✅ Informations enregistrées !"))
          .catch((err) => console.error(err));
      }
    },

    resetForm() {
      this.loadEleve();
    },

    formatDate(date) {
      return new Date(date).toLocaleDateString("fr-FR");
    },
  },
};
</script>

<style scoped>
.container {
  max-width: 900px;
}
.card {
  border-radius: 20px;
}
.form-label {
  color: #333;
}
</style>
