<template>
  <div class="container py-5">
    <div class="card shadow mx-auto" style="max-width:700px; border-radius:12px;">
      <div class="card-header bg-primary text-white text-center">
        <h4 class="mb-0">Informations de santé</h4>
      </div>

      <div class="card-body p-4">
        <form @submit.prevent="saveSante">
          <!-- État de santé -->
          <div class="mb-3">
            <label class="form-label">État de santé</label>
            <select v-model="sante.condition" class="form-select" required>
              <option disabled value="">Choisir un état</option>
              <option value="Bonne santé">Bonne santé</option>
              <option value="Maladie chronique">Maladie chronique</option>
              <option value="Fragile">Fragile</option>
            </select>
          </div>

          <!-- Remarques -->
          <div class="mb-3">
            <label class="form-label">Remarques</label>
            <textarea v-model="sante.remarques"
              class="form-control"
              rows="3"
              placeholder="Ajoutez des précisions si nécessaire...">
            </textarea>
          </div>

          <div class="text-center mt-4">
            <button class="btn btn-success px-4" type="submit">
              {{ sante.id ? "Mettre à jour" : "Enregistrer" }}
            </button>
            <button v-if="sante.id" type="button" class="btn btn-secondary ms-2" @click="resetForm">
              Annuler
            </button>
          </div>
        </form>
      </div>

      <div class="card-footer text-muted text-center">
        Dernière mise à jour :
        {{ sante.updated_at ? formatDate(sante.updated_at) : "Jamais" }}
      </div>
    </div>
  </div>
</template>

<script setup>
// Layout Inertia
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
defineOptions({ layout: AuthenticatedLayout })
</script>

<script>
import axios from 'axios'

export default {
  name: 'Sante',
  data() {
    return {
      sante: {
        id: null,
        condition: '',
        remarques: '',
        updated_at: null
      }
    }
  },
  created() {
    this.load()
  },
  methods: {
    // Charger les infos depuis Laravel
    load() {
      axios.get('/sante-data')
        .then(({ data }) => {
          if (data) {
            this.sante = {
              id: data.id ?? null,
              condition: data.condition ?? '',
              remarques: data.remarques ?? '',
              updated_at: data.updated_at ?? null
            }
          }
        })
        .catch(err => console.error(err))
    },

    // Créer ou mettre à jour
    saveSante() {
      const payload = {
        condition: this.sante.condition,
        remarques: this.sante.remarques
      }

      axios.post('/sante-data', payload)
        .then(({ data }) => {
          alert('✅ Informations de santé enregistrées !')
          this.sante.id = data.id ?? this.sante.id
          this.sante.updated_at = data.updated_at ?? new Date().toISOString()
        })
        .catch(err => {
          console.error(err.response?.data ?? err)
          alert("Erreur lors de l'enregistrement ❌")
        })
    },

    // Réinitialiser le formulaire
    resetForm() {
      this.sante = { id: null, condition: '', remarques: '', updated_at: null }
      this.load()
    },

    // Formater la date
    formatDate(date) {
      return new Date(date).toLocaleString('fr-FR')
    }
  }
}
</script>

<style scoped>
.container {
  max-width: 900px;
}
</style>
