<template>
  <div class="container-fluid py-4">
    <!-- En-tête -->
    <div class="row mb-4">
      <div class="col-12">
        <div class="text-center">
          <h2 class="text-primary fw-bold mb-2">📚 Gestion des Étudiants</h2>
          <p class="text-muted">Application CRUD Laravel 10 + Vue.js + Vite</p>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <!-- Formulaire - Maintenant conditionnel -->
      <div class="col-lg-4" v-if="showForm">
        <div class="card shadow-sm border-0">
          <div class="card-header" :class="etudiant.id ? 'bg-warning text-dark' : 'bg-primary text-white'">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">
                <i class="bi me-2" :class="etudiant.id ? 'bi-pencil' : 'bi-person-plus'"></i>
                {{ etudiant.id ? "✏️ Modifier l'étudiant" : "👤 Ajouter un nouvel étudiant" }}
              </h5>
              <button 
                type="button" 
                class="btn-close btn-close-white" 
                @click="closeForm"
                aria-label="Fermer"
              ></button>
            </div>
          </div>
          <div class="card-body p-4">
            <form @submit.prevent="saveData" class="needs-validation" novalidate>
              <div class="mb-3">
                <label for="nom" class="form-label fw-semibold">Nom étudiant</label>
                <input 
                  type="text" 
                  id="nom"
                  v-model="etudiant.nom" 
                  class="form-control form-control-lg"
                  placeholder="Entrez le nom"
                  required
                >
                <div class="invalid-feedback">Veuillez saisir un nom</div>
              </div>
              
              <div class="mb-3">
                <label for="adresse" class="form-label fw-semibold">Adresse étudiant</label>
                <input 
                  type="text" 
                  id="adresse"
                  v-model="etudiant.adresse" 
                  class="form-control form-control-lg"
                  placeholder="Entrez l'adresse"
                  required
                >
                <div class="invalid-feedback">Veuillez saisir une adresse</div>
              </div>
              
              <div class="mb-4">
                <label for="note" class="form-label fw-semibold">Note étudiant</label>
                <input 
                  type="number" 
                  id="note"
                  v-model="etudiant.note" 
                  class="form-control form-control-lg"
                  placeholder="Entrez la note"
                  min="0"
                  max="20"
                  step="0.1"
                  required
                >
                <div class="invalid-feedback">Veuillez saisir une note entre 0 et 20</div>
              </div>
              
              <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                <button 
                  type="button" 
                  class="btn btn-outline-secondary me-md-2"
                  @click="resetForm"
                >
                  <i class="bi bi-x-circle me-1"></i>
                  {{ etudiant.id ? "Annuler" : "Réinitialiser" }}
                </button>
                <button 
                  type="submit" 
                  class="btn btn-lg"
                  :class="etudiant.id ? 'btn-warning' : 'btn-primary'"
                >
                  <i class="bi me-1" :class="etudiant.id ? 'bi-check-circle' : 'bi-save'"></i>
                  {{ etudiant.id ? "Mettre à jour" : "Enregistrer" }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Liste des étudiants - S'adapte à la largeur -->
      <div :class="showForm ? 'col-lg-8' : 'col-12'">
        <div class="card shadow-sm border-0">
          <div class="card-header bg-dark text-white py-3">
            <div class="d-flex justify-content-between align-items-center">
              <h5 class="card-title mb-0">
                <i class="bi bi-list-ul me-2"></i>
                Liste des étudiants ({{ result.length }})
              </h5>
              <button 
                class="btn btn-success btn-sm"
                @click="openAddForm"
                :disabled="showForm && !etudiant.id"
              >
                <i class="bi bi-plus-circle me-1"></i>
                Ajouter un étudiant
              </button>
            </div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table table-hover table-striped mb-0">
                <thead class="table-dark">
                  <tr>
                    <th width="80">ID</th>
                    <th>Nom</th>
                    <th>Adresse</th>
                    <th width="120">Note</th>
                    <th width="200" class="text-center">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="et in result" :key="et.id" class="align-middle">
                    <td class="fw-bold text-muted">#{{ et.id }}</td>
                    <td>
                      <div class="d-flex align-items-center">
                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                          <span class="text-white fw-bold">{{ et.nom.charAt(0).toUpperCase() }}</span>
                        </div>
                        {{ et.nom }}
                      </div>
                    </td>
                    <td>
                      <span class="text-truncate d-inline-block" style="max-width: 200px;" :title="et.adresse">
                        {{ et.adresse }}
                      </span>
                    </td>
                    <td>
                      <span class="badge" :class="getNoteClass(et.note)">
                        {{ et.note }}/20
                      </span>
                    </td>
                    <td class="text-center">
                      <div class="btn-group btn-group-sm" role="group">
                        <button 
                          class="btn btn-outline-warning"
                          @click="openEditForm(et)"
                          title="Modifier"
                          :disabled="showForm && etudiant.id !== et.id"
                        >
                          <i class="bi bi-pencil"></i> Modifier
                        </button>
                        <button 
                          class="btn btn-outline-danger"
                          @click="deleteData(et.id)"
                          title="Supprimer"
                          :disabled="showForm"
                        >
                          <i class="bi bi-trash"></i> Supprimer
                        </button>
                      </div>
                    </td>
                  </tr>
                  <tr v-if="result.length === 0">
                    <td colspan="5" class="text-center py-4 text-muted">
                      <i class="bi bi-inbox display-4 d-block mb-2"></i>
                      Aucun étudiant trouvé
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Bouton flottant pour mobile -->
    <div class="d-lg-none fixed-bottom p-3">
      <div class="d-flex justify-content-end">
        <button 
          class="btn btn-success btn-lg rounded-circle shadow-lg"
          @click="openAddForm"
          v-if="!showForm"
          style="width: 60px; height: 60px;"
        >
          <i class="bi bi-plus"></i>
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'Etudiant',
  data() {
    return {
      result: [],
      etudiant: { id: null, nom: '', adresse: '', note: '' },
      showForm: false
    };
  },
  created() {
    this.etudiantload();
  },
  methods: {
    // READ
    etudiantload() {
      axios.get("http://127.0.0.1:8000/api/etu")
        .then(({ data }) => this.result = data);
    },

    // CREATE or UPDATE
    saveData() {
      if (this.etudiant.id) {
        // UPDATE
        axios.put(`http://127.0.0.1:8000/api/etu/${this.etudiant.id}`, this.etudiant)
          .then(() => {
            alert("Mise à jour réussie ✅");
            this.etudiantload();
            this.closeForm();
          });
      } else {
        // CREATE
        axios.post("http://127.0.0.1:8000/api/etu", this.etudiant)
          .then(() => {
            alert("Ajout réussi ✅");
            this.etudiantload();
            this.closeForm();
          });
      }
    },

    // Ouvrir le formulaire d'ajout
    openAddForm() {
      this.resetForm();
      this.showForm = true;
    },

    // Ouvrir le formulaire de modification
    openEditForm(et) {
      this.etudiant = { ...et };
      this.showForm = true;
    },

    // Fermer le formulaire
    closeForm() {
      this.showForm = false;
      this.resetForm();
    },

    // Pré-remplir le formulaire (conservé pour compatibilité)
    editData(et) {
      this.openEditForm(et);
    },

    // DELETE
    deleteData(id) {
      if (confirm("⚠️ Voulez-vous vraiment supprimer cet étudiant ?")) {
        axios.delete(`http://127.0.0.1:8000/api/etu/${id}`)
          .then(() => {
            alert("Suppression réussie 🗑️");
            this.etudiantload();
          });
      }
    },

    // Reset du formulaire
    resetForm() {
      this.etudiant = { id: null, nom: '', adresse: '', note: '' };
    },

    // Méthode pour la couleur des notes
    getNoteClass(note) {
      const numNote = parseFloat(note);
      if (numNote >= 16) return 'bg-success';
      if (numNote >= 12) return 'bg-primary';
      if (numNote >= 10) return 'bg-warning';
      return 'bg-danger';
    }
  }
};
</script>

<style scoped>
.avatar-sm {
  width: 32px;
  height: 32px;
  font-size: 0.875rem;
}

.card {
  border-radius: 12px;
}

.table th {
  border-top: none;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.8rem;
  letter-spacing: 0.5px;
}

.btn {
  border-radius: 6px;
  font-weight: 500;
  transition: all 0.3s ease;
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.form-control {
  border-radius: 8px;
  border: 1px solid #e0e0e0;
  transition: all 0.3s ease;
}

.form-control:focus {
  border-color: #0d6efd;
  box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.1);
}

.badge {
  font-size: 0.75rem;
  padding: 0.35em 0.65em;
}

.table-hover tbody tr:hover {
  background-color: rgba(0, 0, 0, 0.02);
  transform: translateY(-1px);
  transition: all 0.2s ease;
}

.fixed-bottom {
  z-index: 1030;
}

/* Animation pour l'apparition du formulaire */
.col-lg-4 {
  animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateX(-20px);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
  .card-header .btn {
    margin-top: 0.5rem;
  }
}
</style>