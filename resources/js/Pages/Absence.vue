<template>
  <div class="container py-6">
    <h2 class="mb-6 text-2xl font-bold text-gray-800"></h2>
    <h2 class="mb-3 fw-semibold text-primary d-flex align-items-center gap-2">
    <i class="fas fa-calendar-check"></i>
    Mes résumés d'absences et de retard par année
    </h2>

    <!-- Formulaire ajout d'année 
    <div class="mb-8 p-6 rounded-xl bg-white shadow-lg border border-gray-100">
      <h3 class="mb-4 text-lg font-semibold text-gray-700">Ajouter ou modifier une année</h3>
      <div class="flex flex-wrap items-end gap-4">
        <div class="flex flex-col">
          <label class="mb-2 text-sm font-medium text-gray-600">Année</label>
          <select v-model="newYear" class="border border-gray-300 rounded-lg px-4.5 py-2.5 bg-white shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all">
            <option v-for="year in annees" :key="year" :value="year">{{ year }}</option>
          </select>
        </div>
        
        <div class="flex flex-col">
          <label class="mb-2 text-sm font-medium text-gray-600">Total absences</label>
          <input type="number" v-model.number="newAbsences" placeholder="0"
                 class="border border-gray-300 rounded-lg px-3 py-2.5 w-32 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" min="0">
        </div>
        
        <div class="flex flex-col">
          <label class="mb-2 text-sm font-medium text-gray-600">Total retards</label>
          <input type="number" v-model.number="newRetards" placeholder="0"
                 class="border border-gray-300 rounded-lg px-3 py-2.5 w-32 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all" min="0">
        </div>
        
        <button @click="addYear" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-5 py-2.5 rounded-lg hover:from-blue-700 hover:to-blue-800 shadow-md transition-all font-medium">
          Ajouter / Mettre à jour
        </button>
      </div>
    </div>-->

    <!-- Tableau des absences 
    <div class="overflow-hidden rounded-xl border border-gray-200 shadow-sm">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
          <tr>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Année</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Total absences</th>
            <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Total retards</th>
             <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
          <tr v-for="item in absences.slice().sort((a, b) => b.periode - a.periode)" :key="item.id" class="hover:bg-blue-50 transition-colors duration-200">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ item.periode }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-semibold">{{ item.total_absences }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-semibold">{{ item.total_retards }}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
              <div class="flex gap-2">
                <button @click="editAbsence(item)" class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg hover:bg-blue-200 transition-colors text-sm font-medium shadow-sm">
                  Modifier
                </button>
                <button @click="deleteAbsence(item)" class="bg-red-100 text-red-700 px-4 py-2 rounded-lg hover:bg-red-200 transition-colors text-sm font-medium shadow-sm">
                  Supprimer
                </button>
              </div>
            </td>
          </tr>
          <tr v-if="absences.length === 0">
            <td colspan="4" class="px-6 py-8 text-center text-gray-500 text-sm">
              <div class="flex flex-col items-center">
                <svg class="w-12 h-12 text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                Aucune absence enregistrée
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>-->
    <!-- Tableau des absences -->
<div class="overflow-hidden rounded-2xl border border-gray-100 shadow-lg">
  <table class=" modern-table min-w-full divide-y divide-gray-100" >
    <thead class="bg-gradient-to-r from-blue-50 to-indigo-50">
      <tr>
        <th class="px-6 py-4 text-left text-sm font-semibold uppercase tracking-wider">
          <i class="fas fa-calendar-alt mr-2"></i>
          Année
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold  uppercase tracking-wider">
          <i class="fas fa-user-clock mr-2"></i>
          Total absences(jours)
        </th>
        <th class="px-6 py-4 text-left text-sm font-semibold  uppercase tracking-wider">
          <i class="fas fa-hourglass-half mr-2"></i>
          Total retards(minutes)
        </th>
        <!--<th class="px-6 py-4 text-left text-sm font-semibold text-gray-700 uppercase tracking-wider">Actions</th>-->
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-50">
      <tr v-for="item in absences.slice().sort((a, b) => b.periode - a.periode)" :key="item.id" class="hover:bg-blue-50/50 transition-all duration-200">
        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
          {{ item.periode }}
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold" 
                :class="item.total_absences > 0 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'">
            <i class="fas" :class="item.total_absences > 0 ? 'fa-exclamation-circle mr-1' : 'fa-check-circle mr-1'"></i>
            {{ item.total_absences }}
          </span>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
          <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-semibold" 
                :class="item.total_retards > 0 ? 'bg-amber-100 text-amber-800' : 'bg-green-100 text-green-800'">
            <i class="fas" :class="item.total_retards > 0 ? 'fa-clock mr-1' : 'fa-check-circle mr-1'"></i>
            {{ item.total_retards }}
          </span>
        </td>
        <!--<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
          <div class="flex gap-2">
            <button @click="editAbsence(item)" class="bg-blue-100 text-blue-700 px-4 py-2 rounded-lg hover:bg-blue-200 transition-colors text-sm font-medium shadow-sm">
              Modifier
            </button>
            <button @click="deleteAbsence(item)" class="bg-red-100 text-red-700 px-4 py-2 rounded-lg hover:bg-red-200 transition-colors text-sm font-medium shadow-sm">
              Supprimer
            </button>
          </div>
        </td>-->
      </tr>
      <tr v-if="absences.length === 0">
        <td colspan="4" class="px-6 py-12 text-center text-gray-400">
          <div class="flex flex-col items-center">
            <i class="fas fa-clipboard-list text-4xl mb-3 text-gray-300"></i>
            <span class="text-lg font-medium text-gray-500">Aucune absence enregistrée</span>
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>
  </div>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
defineOptions({ layout: AuthenticatedLayout })

import { ref, onMounted } from 'vue'
import axios from 'axios'

const currentYear = new Date().getFullYear()
const annees = ref([currentYear - 2, currentYear - 1, currentYear])

const absences = ref([])
const editing = ref(null)
const newYear = ref(currentYear)
const newAbsences = ref(0)
const newRetards = ref(0)

// Charger toutes les absences
const loadAbsences = () => {
  axios.get('/absences-data')
    .then(res => { absences.value = res.data })
    .catch(err => { 
      console.error(err)
      alert('Erreur lors du chargement des absences.') 
    })
}

onMounted(loadAbsences)

// Modifier une année existante
const editAbsence = (item) => {
  editing.value = { ...item }
  newYear.value = item.periode
  newAbsences.value = item.total_absences
  newRetards.value = item.total_retards
}

const cancelEdit = () => {
  resetForm()
}

// Ajouter ou mettre à jour une année
const addYear = () => {
  const yearInt = parseInt(newYear.value)
  if (!yearInt || yearInt < 2000) return alert("Année invalide.")
  if (newAbsences.value < 0 || newRetards.value < 0) return alert("Absences et retards doivent être positifs.")
  if (newRetards.value === null || newRetards.value === '' || isNaN(newRetards.value) || newRetards.value < 0) return alert("Veuillez entrer un nombre valide pour les retards.")
  if (newAbsences.value === null || newAbsences.value === '' || isNaN(newAbsences.value) || newAbsences.value < 0) return alert("Veuillez entrer un nombre valide pour les absences.")
  

  const payload = {
    periode: yearInt,
    total_absences: newAbsences.value,
    total_retards: newRetards.value
  }

  // Toujours POST → backend gère updateOrCreate
  axios.post('/inscription/etape-6', payload)
    .then(() => {
      alert(`Année ${yearInt} enregistrée ✅`)
      resetForm()
      loadAbsences()
    })
    .catch(err => {
      console.error(err.response?.data ?? err)
      alert('Erreur lors de l’enregistrement ❌')
    })
}

// Réinitialiser le formulaire
const resetForm = () => {
  newYear.value = currentYear
  newAbsences.value = 0
  newRetards.value = 0
  editing.value = null
}

// Supprimer une année
const deleteAbsence = (item) => {
  if (!confirm(`Voulez-vous vraiment supprimer l'année ${item.periode} ?`)) return
  axios.delete(`/absences-data/${item.id}`)
    .then(() => { 
      alert('Année supprimée ✅')
      loadAbsences() 
    })
    .catch(err => { 
      console.error(err)
      alert('Erreur lors de la suppression ❌') 
    })
}

// Enregistrer les modifications du modal
const saveEdit = () => {
  if (!editing.value) return;

  const { id, total_absences, total_retards } = editing.value;

  if (total_absences < 0 || total_retards < 0) {
    return alert("Les absences et retards doivent être positifs.");
  }

  axios.put(`/admin/absences-data/${id}`, {
    total_absences,
    total_retards
  })
  .then(() => {
    alert(`Année ${editing.value.periode} mise à jour ✅`);
    editing.value = null;
    loadAbsences();
  })
  .catch(err => {
    console.error(err.response?.data ?? err);
    alert("Erreur lors de la mise à jour ❌");
  });
}
</script>

<style scoped>
.container { max-width: 800px; margin: auto; }
.modern-table {
  width: 100%;
  border-collapse: separate; /* important pour que border-radius fonctionne */
  border-spacing: 0;
  border-radius: inherit; /* hérite de l’arrondi du conteneur */
}

.modern-table thead {
  background: linear-gradient(135deg, #3730a3, #1e3a8a);
  border-radius: 50px;
  color: white;
}
.th{ 
  color: white;
}
</style>
