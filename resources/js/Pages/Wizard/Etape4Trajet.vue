<template>
  <div class="container-fluid bg-light min-vh-100 d-flex align-items-center py-5">
    <div class="container">
      <!-- En-tête avec indicateur de progression -->
      <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="text-muted small">Inscription Élève</div>
            <div class="text-muted small">Étape 4 sur 4</div>
          </div>
          
          <div class="progress mb-4" style="height: 6px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 100%" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          
          <h2 class="text-center mb-2 fw-bold text-primary">Informations du trajet</h2>
          <p class="text-center text-muted mb-4">Dernière étape ! Renseignez les informations concernant le trajet domicile-établissement</p>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="card-body p-4 p-md-5">
              <form @submit.prevent="saveTrajet">
                <div class="mb-4">
                  <div class="form-floating">
                    <input
                      type="number"
                      class="form-control rounded-3"
                      id="duree_minutes"
                      v-model="trajet.duree_minutes"
                      placeholder="Ex: 30"
                      required
                    />
                    <label for="duree_minutes" class="form-label">Durée du trajet (en minutes)</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Temps moyen pour se rendre de votre domicile à l'établissement
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <select v-model="trajet.moyen_transport" class="form-select rounded-3" id="moyen_transport">
                      <option value="" disabled selected>Choisir un moyen</option>
                      <option value="À pied">À pied</option>
                      <option value="Vélo">Vélo</option>
                      <option value="Bus">Bus</option>
                      <option value="Voiture">Voiture</option>
                      <option value="Autre">Autre</option>
                    </select>
                    <label for="moyen_transport" class="form-label">Moyen de transport</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Principal moyen de transport utilisé
                  </div>
                </div>

                <div class="d-flex justify-content-between mt-5">
                  <button @click.prevent="precedent" class="btn btn-outline-secondary btn-lg px-4 py-2 rounded-3 d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-arrow-left me-2" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                    </svg>
                    Précédent
                  </button>
                  <button type="submit" class="btn btn-success btn-lg px-4 py-2 rounded-3 shadow-sm d-flex align-items-center">
                    Terminer l'inscription
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-check-lg ms-2" viewBox="0 0 16 16">
                      <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425a.247.247 0 0 1 .02-.022Z"/>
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

const trajet = ref({
  duree_minutes: '',
  moyen_transport: ''
})

const saveTrajet = () => {
  axios.post('/inscription/etape-4', trajet.value)
    .then(() => {
      alert('Trajet enregistré ✅')
     // router.visit('/inscription/etape-5')
     router.visit('/dashboard')
    })
    .catch(err => {
      console.error(err)
      alert("Erreur lors de l'enregistrement ❌")
    })
}

const precedent = () => {
  router.visit('/inscription/etape-3')
}
</script>