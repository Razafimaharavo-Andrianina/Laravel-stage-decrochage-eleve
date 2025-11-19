<template>
  <div>
    <h2>Gestion des notes</h2>

    <!-- MODE DE SÉLECTION -->
    <div style="margin-bottom:20px;">
      <button @click="mode='search'">🔍 Recherche</button>
      <button @click="mode='select'">📋 Sélection</button>
    </div>

    <!-- RECHERCHE / LISTE -->
    <div v-if="mode==='search'" style="margin-bottom:20px;">
      <input v-model="search" placeholder="Nom ou prénom..." />
      <select v-model="note.eleve_id">
        <option value="">Aucun élève sélectionné</option>
        <option v-for="e in filteredEleves" :key="e.id" :value="e.id">
          {{ e.nom }} {{ e.prenom }}
        </option>
      </select>
    </div>

    <div v-else style="margin-bottom:20px;">
      <select v-model="note.eleve_id">
        <option value="">Sélectionner un élève</option>
        <option v-for="e in eleves" :key="e.id" :value="e.id">
          {{ e.nom }} {{ e.prenom }}
        </option>
      </select>
    </div>

    <!-- FORMULAIRE -->
    <div style="margin-bottom:20px;">
      <select v-model="note.annee">
        <option value="">Année</option>
        <option v-for="y in availableYears" :key="y" :value="y">{{ y }}</option>
      </select>

      <input type="number" v-model.number="note.trimestre1" placeholder="Trim 1" min="0" max="20"/>
      <input type="number" v-model.number="note.trimestre2" placeholder="Trim 2" min="0" max="20"/>
      <input type="number" v-model.number="note.trimestre3" placeholder="Trim 3" min="0" max="20"/>

      <button @click="saveData">{{ note.id ? '💾 Mettre à jour' : '➕ Ajouter' }}</button>
      <button v-if="note.id" @click="resetForm">Annuler</button>
    </div>

    <!-- TABLEAU DES NOTES -->
    <table border="1" cellpadding="5">
      <thead>
        <tr>
          <th>Élève</th>
          <th>Année</th>
          <th>Trim 1</th>
          <th>Trim 2</th>
          <th>Trim 3</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="n in filteredNotes" :key="n.id">
          <td>{{ n.eleve.nom }} {{ n.eleve.prenom }}</td>
          <td>{{ n.annee }}</td>
          <td>{{ n.trimestre1 ?? '-' }}</td>
          <td>{{ n.trimestre2 ?? '-' }}</td>
          <td>{{ n.trimestre3 ?? '-' }}</td>
          <td>
            <button @click="editData(n)">✏️</button>
            <button @click="deleteData(n.id)">🗑️</button>
          </td>
        </tr>
        <tr v-if="filteredNotes.length === 0">
          <td colspan="6">Aucune note enregistrée</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'

const mode = ref('search')
const eleves = ref([])
const notes = ref([])
const search = ref('')
const note = ref({
  id: null,
  eleve_id: '',
  annee: '',
  trimestre1: null,
  trimestre2: null,
  trimestre3: null
})

const currentYear = new Date().getFullYear()
const availableYears = [currentYear-2, currentYear-1, currentYear, currentYear+1]

// --- Chargement initial ---
onMounted(() => {
  loadEleves()
  loadNotes()
})

const loadEleves = async () => {
  const { data } = await axios.get('/admin/eleves-data')
  eleves.value = data
}

const loadNotes = async () => {
  const { data } = await axios.get('/admin/notes-data')
  notes.value = data
}

// --- Filtrage ---
const filteredEleves = computed(() => {
  const q = search.value.trim().toLowerCase()
  if (!q) return eleves.value
  return eleves.value.filter(e => `${e.nom} ${e.prenom}`.toLowerCase().includes(q))
})

const filteredNotes = computed(() => {
  if (!note.value.eleve_id) return notes.value
  // s'assurer que eleve_id est number
  return notes.value.filter(n => Number(n.eleve_id) === Number(note.value.eleve_id))
})

// --- CRUD ---
const saveData = async () => {
  const eleveId = Number(note.value.eleve_id)
  const annee = Number(note.value.annee)

  if (!eleveId || !annee) {
    alert('Veuillez remplir les champs obligatoires !')
    return
  }

  const payload = {
    ...note.value,
    eleve_id: eleveId,
    annee
  }

  try {
    if (note.value.id) {
      await axios.put(`/admin/notes-data/${note.value.id}`, payload)
    } else {
      await axios.post('/admin/notes-data', payload)
    }
    await loadNotes()
    resetForm()
  } catch (err) {
    if (err.response?.status === 422) {
      alert('Erreur de validation : vérifiez les données envoyées.')
    } else {
      alert('Erreur serveur.')
    }
  }
}

const editData = (n) => {
  note.value = { ...n }
}

const deleteData = async (id) => {
  if (!confirm('Supprimer cette note ?')) return
  await axios.delete(`/admin/notes-data/${id}`)
  await loadNotes()
}

const resetForm = () => {
  note.value = { id: null, eleve_id: '', annee: '', trimestre1: null, trimestre2: null, trimestre3: null }
}
</script>
