<template>
  <div class="container-fluid bg-light min-vh-100 d-flex align-items-center py-5">
    <div class="container">
      <!-- En-tête avec indicateur de progression -->
      <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="text-muted small">Inscription Élève</div>
            <div class="text-muted small">Étape 3 sur 4</div>
          </div>
          
          <div class="progress mb-4" style="height: 6px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          
          <h2 class="text-center mb-2 fw-bold text-primary">Informations de santé</h2>
          <p class="text-center text-muted mb-4">Ces informations nous aident à mieux accompagner l'élève dans son parcours scolaire</p>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="card-body p-4 p-md-5">
              <form @submit.prevent="saveSante">
                <div class="mb-4">
                  <div class="form-floating">
                    <select v-model="sante.condition" class="form-select rounded-3" id="condition" required>
                      <option value="" disabled selected>Choisir un état</option>
                      <option value="Bonne santé">Bonne santé</option>
                      <option value="Fatigue fréquente">Fatigue fréquente</option>
                      <option value="Stress fréquente">Stress fréquente</option>
                      <option value="Santé fragile">Santé fragile</option>
                      <option value="Maladie chronique">Maladie chronique</option>
                    </select>
                    <label for="condition" class="form-label">État de santé</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Ces informations sont traitées de manière confidentielle
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <textarea v-model="sante.remarques" class="form-control rounded-3" id="remarques" 
                      placeholder="Ajoutez des précisions si nécessaire..." style="height: 120px"></textarea>
                    <label for="remarques" class="form-label">Remarques</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Précisions sur les allergies, traitements, ou informations médicales importantes
                  </div>
                </div>

                <div class="d-flex justify-content-between mt-5">
                  <button @click.prevent="precedent" class="btn btn-outline-secondary btn-lg px-4 py-2 rounded-3 d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Précédent
                  </button>
                  <button type="submit" class="btn btn-primary btn-lg px-4 py-2 rounded-3 shadow-sm d-flex align-items-center">
                    Suivant
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-right ms-2" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M1 8a.5.5 0 0 1 .5-.5h11.793l-3.147-3.146a.5.5 0 0 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L13.293 8.5H1.5A.5.5 0 0 1 1 8z"/>
                    </svg>
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

const sante = ref({
  condition: '',
  remarques: ''
})

const saveSante = () => {
  axios.post('/inscription/etape-3', sante.value)
    .then(() => {
      alert('Informations de santé enregistrées ✅')
      router.visit('/inscription/etape-4')
    })
    .catch(err => {
      console.error(err)
      alert("Erreur lors de l'enregistrement ❌")
    })
}

const precedent = () => {
  router.visit('/inscription/etape-2')
}
</script>