<template>
  <div class="container mt-5">
    <h2 class="text-center mb-4">Mon trajet</h2>

    <div class="card p-4 shadow-lg">
      <form @submit.prevent="saveTrajet">
        <div class="form-group mb-3">
          <label>Durée du trajet (en minutes)</label>
          <input
            type="number"
            class="form-control"
            v-model="trajet.duree_minutes"
            placeholder="Ex: 30"
            required
          />
        </div>

        <div class="form-group mb-3">
          <label>Moyen de transport</label>
          <select v-model="trajet.moyen_transport" class="form-control" required>
            <option disabled value="">Choisir un moyen</option>
            <option value="À pied">À pied</option>
            <option value="Vélo">Vélo</option>
            <option value="Bus">Bus</option>
            <option value="Voiture">Voiture</option>
            <option value="Autre">Autre</option>
          </select>
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-primary">
            {{ trajet.id ? 'Mettre à jour' : 'Enregistrer' }}
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
defineOptions({ layout: AuthenticatedLayout })

import { ref, onMounted } from 'vue'
import axios from 'axios'

const trajet = ref({
  id: null,
  duree_minutes: '',
  moyen_transport: ''
})

// Charger les infos existantes
onMounted(async () => {
  try {
    const res = await axios.get('/trajet-data') // Assure-toi que la route renvoie JSON correct
    // Exemple : res.data = { id: 1, duree_minutes: 30, moyen_transport: 'Bus' }
    if (res.data) {
      trajet.value = res.data
    }
  } catch (err) {
    console.error('Impossible de charger le trajet :', err)
  }
})

const saveTrajet = async () => {
  try {
    if (trajet.value.id) {
      await axios.put(`/trajet-data/${trajet.value.id}`, trajet.value)
      alert('Trajet mis à jour ✅')
    } else {
      const res = await axios.post('/trajet-data', trajet.value)
      trajet.value.id = res.data.id // récupérer l'id créé
      alert('Trajet enregistré ✅')
    }
  } catch (err) {
    console.error(err)
    alert("Erreur lors de l'enregistrement ❌")
  }
}
</script>

<style scoped>
.container {
  max-width: 700px;
}
.card {
  border-radius: 20px;
}
</style>
