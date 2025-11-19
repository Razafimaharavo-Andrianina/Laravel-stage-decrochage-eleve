<template>
  <div class="container-fluid bg-light min-vh-100 d-flex align-items-center py-5">
    <div class="container">
      <!-- En-tête avec indicateur de progression -->
      <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="text-muted small">Inscription Élève</div>
            <div class="text-muted small">Étape 2 sur 4</div>
          </div>
          
          <div class="progress mb-4" style="height: 6px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 50%" aria-valuenow="66" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          
          <h2 class="text-center mb-2 fw-bold text-primary">Situation familiale</h2>
          <p class="text-center text-muted mb-4">Renseignez les informations concernant votre environnement familial</p>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="card-body p-4 p-md-5">
              <form @submit.prevent="saveFamille">
                <div class="mb-4">
                  <div class="form-floating">
                    <select v-model="famille.situation_financiere" class="form-select rounded-3" id="situation_financiere" required>
                      <option value="" disabled selected>Choisir une situation</option>
                      <option value="Aisé">Aisé</option>
                      <option value="Classe moyenne">Classe moyenne</option>
                      <option value="En difficulté">En difficulté</option>
                    </select>
                    <label for="situation_financiere" class="form-label">Situation financière</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Cette information nous aide à mieux comprendre votre contexte familial
                  </div>
                </div>

                                <div class="mb-4">
                  <div class="form-floating">
                    <select v-model="famille.profession_parents" class="form-select rounded-3" id="profession_parents" required>
                      <option value="" disabled selected>Choisir une profession</option>
                      <option value="Profession Administratif">Profession Administratif</option>
                      <option value="Profession agricole">Profession Agricole</option>
                      <option value="Profession commerciale">Profession Commerciale</option>
                      <option value="Profession  médicale">Profession  Médicale</option>
                      <option value="Autre">Autre</option>
                    </select>
                    <label for="profession_parents" class="form-label">Profession des parents</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Indiquez les professions principales des responsables légaux
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <input v-model="famille.nombre_enfants" type="number" min="0" class="form-control rounded-3" id="nombre_enfants" placeholder="Nombre d'enfants" required />
                    <label for="nombre_enfants" class="form-label">Nombre d'enfants dans la famille</label>
                  </div>
                  <div class="form-text text-muted mt-2">
                    Y compris l'élève concerné par cette inscription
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

const famille = ref({
  situation_financiere: '',
  profession_parents: '',
  nombre_enfants: ''
})

const saveFamille = () => {
  axios.post('/inscription/etape-2', famille.value)
    .then(() => {
      alert('Informations familiales enregistrées ✅')
      router.visit('/inscription/etape-3')
    })
    .catch(err => {
      console.error(err)
      alert("Erreur lors de l'enregistrement ❌")
    })
}

const precedent = () => {
  router.visit('/inscription/etape-1')
}
</script>