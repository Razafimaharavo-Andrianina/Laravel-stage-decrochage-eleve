<template>
  <div class="container mt-5">
    <h2 class="text-center mb-4">Informations familiales</h2>

    <div v-if="loading" class="text-center text-muted">Chargement des données...</div>

    <div v-else class="card p-4 shadow-lg">
      <form @submit.prevent="updateFamille">
        <div class="form-group mb-3">
          <label>Situation financière</label>
          <select v-model="famille.situation_financiere" class="form-control" required>
            <option disabled value="">Choisir une situation</option>
            <option value="Aisé">Aisé</option>
            <option value="Classe moyenne">Classe moyenne</option>
            <option value="En difficulté">En difficulté</option>
          </select>
        </div>

        <div class="form-group mb-3">
          <label>Profession des parents</label>
          <input
            v-model="famille.profession_parents"
            type="text"
            class="form-control"
            placeholder="Ex : Fonctionnaire, commerçant..."
          />
        </div>

        <div class="form-group mb-3">
          <label>Nombre d’enfants dans la famille</label>
          <input
            v-model="famille.nombre_enfants"
            type="number"
            min="0"
            class="form-control"
          />
        </div>

        <div class="text-center mt-4">
          <button type="submit" class="btn btn-success px-4">
            💾 Mettre à jour
          </button>
        </div>
      </form>
    </div>

    <!-- ✅ Section lecture (read only) -->
    <div v-if="famille && !editing" class="mt-5">
      <h4 class="mb-3 text-center">Informations enregistrées</h4>
      <ul class="list-group">
        <li class="list-group-item">
          <strong>Situation financière :</strong> {{ famille.situation_financiere || 'Non renseignée' }}
        </li>
        <li class="list-group-item">
          <strong>Profession des parents :</strong> {{ famille.profession_parents || 'Non renseignée' }}
        </li>
        <li class="list-group-item">
          <strong>Nombre d’enfants :</strong> {{ famille.nombre_enfants || 'Non renseigné' }}
        </li>
      </ul>
    </div>
  </div>
</template>

<script setup>
// ✅ Import du layout
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
defineOptions({ layout: AuthenticatedLayout })

import { ref, onMounted } from 'vue'
import axios from 'axios'

const famille = ref({
  situation_financiere: '',
  profession_parents: '',
  nombre_enfants: ''
})
const loading = ref(true)
const editing = ref(true)

// 🔹 Charger les infos existantes
onMounted(async () => {
  try {
    const res = await axios.get('/famille')
    console.log('Données chargées :', res.data)
    if (res.data) famille.value = res.data
  } catch (err) {
    console.warn("Impossible de charger les infos :", err)
  } finally {
    loading.value = false
  }
})

// 🔹 Mettre à jour les infos
const updateFamille = async () => {
  try {
    await axios.put('/famille', famille.value)
    alert('Informations mises à jour avec succès ✅')
  } catch (err) {
    console.error(err)
    alert("Erreur lors de la mise à jour ❌")
  }
}
</script>
