<template>
  <div class="container mt-5">
    <h2 class="text-center mb-4">Étape 5 — Résultats scolaires</h2>

    <div class="card p-4 shadow-lg">
      <form @submit.prevent="saveNotes">
         <select v-model="notes.annee" class="form-control" required>
           <option disabled value="">Sélectionner une année</option>
           <option v-for="year in annees" :key="year" :value="year">{{ year }}</option>
         </select>
        <div class="form-group mb-3">
          <label>Note Trimestre 1</label>
          <input type="number" v-model="notes.trimestre1" class="form-control" placeholder="Ex: 12.5" min="0" max="20" />
        </div>

        <div class="form-group mb-3">
          <label>Note Trimestre 2</label>
          <input type="number" v-model="notes.trimestre2" class="form-control" placeholder="Ex: 13" min="0" max="20" />
        </div>

        <div class="form-group mb-3">
          <label>Note Trimestre 3</label>
          <input type="number" v-model="notes.trimestre3" class="form-control" placeholder="Ex: 14" min="0" max="20" />
        </div>

        <div class="form-group mb-3">
          <label>Avez-vous déjà redoublé ?</label>
          <select v-model="notes.redouble" class="form-control" required>
            <option disabled value="">Sélectionner...</option>
            <option value="0">Non</option>
            <option value="1">Oui</option>
          </select>
        </div>

        <div class="d-flex justify-content-between mt-4">
          <button @click.prevent="precedent" class="btn btn-secondary">⬅️ Précédent</button>
          <button type="submit" class="btn btn-primary">Suivant ➜</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import { router } from '@inertiajs/vue3'

//const annees = Array.from({ length: 5 }, (_, i) => 2022 + i) // 2022 → 2026
const currentYear = new Date().getFullYear()
const annees = [currentYear - 2, currentYear - 1, currentYear]

const notes = ref({
  annee: '',  
  trimestre1: '',
  trimestre2: '',
  trimestre3: '',
  redouble: ''
})

const saveNotes = () => {
  // Validation avant envoi
  if (!notes.value.annee) {
    alert("Veuillez sélectionner une année.")
    return
  }

  const currentYear = new Date().getFullYear()

  // Si l'année est passée, les notes doivent être obligatoires
  if (notes.value.annee <= currentYear - 1){
    if (
      !notes.value.trimestre1 ||
      !notes.value.trimestre2 ||
      !notes.value.trimestre3
    ) {
      alert("⚠️ Pour une année passée, toutes les notes doivent être remplies.")
      return
    }
  }

  axios.post('/inscription/etape-5', notes.value)
    .then(() => {
      alert('✅ Notes enregistrées avec succès !')
      router.visit('/inscription/etape-6')
    })
    .catch(err => {
      console.error(err)
      alert('❌ Erreur lors de l’enregistrement.')
    })
}

const precedent = () => {
  router.visit('/inscription/etape-4')
}
</script>
