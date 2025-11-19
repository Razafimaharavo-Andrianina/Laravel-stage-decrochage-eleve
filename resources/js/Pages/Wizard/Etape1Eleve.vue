<template>
  <div class="container-fluid bg-light min-vh-100 d-flex align-items-center py-5">
    <div class="container">
      <!-- En-tête avec indicateur de progression -->
      <div class="row justify-content-center mb-4">
        <div class="col-lg-8">
          <div class="d-flex align-items-center justify-content-between mb-4">
            <div class="text-muted small">Inscription Élève</div>
            <div class="text-muted small">Étape 1 sur 4</div>
          </div>
          
          <div class="progress mb-4" style="height: 6px;">
            <div class="progress-bar bg-primary" role="progressbar" style="width: 25%" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          
          <h2 class="text-center mb-2 fw-bold text-primary">Informations personnelles</h2>
          <p class="text-center text-muted mb-4">Veuillez remplir vos informations de base pour commencer l'inscription</p>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="card border-0 shadow-lg rounded-3 overflow-hidden">
            <div class="card-body p-4 p-md-5">
              <form @submit.prevent="saveEleve">
                <div class="row">
                  <div class="col-md-6 mb-4">
                    <div class="form-floating">
                      <input v-model="eleve.nom" type="text" class="form-control rounded-3" id="nom" placeholder="Votre nom" required />
                      <label for="nom" class="form-label">Nom</label>
                    </div>
                  </div>
                  
                  <div class="col-md-6 mb-4">
                    <div class="form-floating">
                      <input v-model="eleve.prenom" type="text" class="form-control rounded-3" id="prenom" placeholder="Votre prénom" required />
                      <label for="prenom" class="form-label">Prénom</label>
                    </div>
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <input v-model="eleve.etablissement" type="text" class="form-control rounded-3" id="etablissement" placeholder="Établissement d'origine" required />
                    <label for="etablissement" class="form-label">Établissement d'origine</label>
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <select v-model="eleve.classe" class="form-select rounded-3" id="classe" required>
                      <option value="" disabled selected>Sélectionne une classe</option>
                      <option value="6ème">6ème</option>
                      <option value="5ème">5ème</option>
                      <option value="4ème">4ème</option>
                      <option value="3ème">3ème</option>
                      <option value="2nde">2nde</option>
                      <option value="1ère">1ère</option>
                      <option value="Terminale Scientifique">Terminale Scientifique</option>
                      <option value="Terminale Littéraire">Terminale Littéraire</option>
                    </select>
                    <label for="classe" class="form-label">Classe</label>
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <input v-model="eleve.date_naissance" type="date" class="form-control rounded-3" id="date_naissance" required />
                    <label for="date_naissance" class="form-label">Date de naissance</label>
                  </div>
                </div>

                <div class="mb-4">
                  <div class="form-floating">
                    <input v-model="eleve.adresse" type="text" class="form-control rounded-3" id="adresse" placeholder="Votre adresse" required />
                    <label for="adresse" class="form-label">Adresse</label>
                  </div>
                </div>
                <div class="mb-2">
                  <div class="form-floating">
                    <input v-model="eleve.email" type="email" class="form-control rounded-3" id="email" placeholder="Votre email" required />
                    <label for="email" class="form-label">Email</label>
                  </div>
                </div>
                <div class="form-text text-muted mt-2">
                    Cette adresse email sera l'adresse que l'administration de l'école utilisera pour vous contacter
                  </div>

                <div class="d-flex justify-content-end mt-5">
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

const eleve = ref({
  nom: '',
  prenom: '',
  etablissement: '',
  classe: '',
  date_naissance: '',
  adresse: '',
  email: ''
})

const saveEleve = () => {
  axios.post('/inscription/etape-1', eleve.value)
    .then(() => {
      alert('Informations enregistrées ✅')
      router.visit('/inscription/etape-2') // ⬅️ on passera ici à l'étape suivante après
    })
    .catch(err => {
      console.error(err)
      alert("Erreur lors de l'enregistrement ❌")
    })
}
</script>