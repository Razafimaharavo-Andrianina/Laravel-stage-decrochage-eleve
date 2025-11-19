<template>
  <div class="container mt-5">
    <h2 class="text-center mb-4">Étape 6 — Retards et absences</h2>

    <div class="card p-4 shadow-lg">
      <form @submit.prevent="saveAbsences">
        <div class="form-group mb-3">
          <label>Année scolaire :</label>
          <select v-model="absence.periode" class="form-control" required>
            <option disabled value="">Sélectionner une année</option>
            <option value="2023">2023</option>
            <option value="2024">2024</option>
            <option value="2025">2025</option>
          </select>
        </div>

        <div class="form-row">
          <div class="form-group mb-3">
            <label>Nombre d'absences :</label>
            <input type="number" v-model.number="absence.total_absences" class="form-control" min="0" placeholder="0" required />
          </div>

          <div class="form-group mb-3">
            <label>Nombre de retards :</label>
            <input type="number" v-model.number="absence.total_retards" class="form-control" min="0" placeholder="0" required />
          </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <button @click.prevent="precedent" class="btn btn-secondary">⬅️ Précédent</button>
          <button type="submit" class="btn btn-success">Terminer l’inscription ✅</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

// On récupère automatiquement l'ID de l'élève connecté depuis le backend
// par exemple via Inertia props ou API (ici simulé avec 1)
const eleve_id = 1 

const absence = ref({
  eleve_id: eleve_id,
  periode: '',
  total_absences: 0,
  total_retards: 0
})

const saveAbsences = () => {
  axios.post('/inscription/etape-6', absence.value)
    .then(() => {
      alert('Absences et retards enregistrés avec succès ✅')
      router.visit('/dashboard')
    })
    .catch(err => {
      console.error(err)
      alert('Erreur lors de l’enregistrement ❌')
    })
}

const precedent = () => {
  router.visit('/inscription/etape-5')
}
</script>
