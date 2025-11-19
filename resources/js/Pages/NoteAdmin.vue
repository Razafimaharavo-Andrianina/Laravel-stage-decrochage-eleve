<template>
  <div class="modern-container">
    <button class="back-btn" @click="$inertia.visit('/admin/eleves')">
      <i class="fas fa-arrow-left btn-icon"></i>
      Retour à la liste
    </button>

    <h2 class="section-title">
      Gestion des notes de {{ eleve.nom ? eleve.nom + ' ' + eleve.prenom : 'l’élève' }}
    </h2>

    <!-- Formulaire d’ajout -->
    <div class="add-note-card">
      <div class="card-header">
        <i class="fas fa-plus-circle"></i>
        <h3>Ajouter une nouvelle Note</h3>
      </div>
      <div class="add-note-form">
        <div class="form-group">
        <select v-model.number="newNote.annee" required>
          <option :value="currentYear">{{ currentYear }}</option>
          <option :value="currentYear - 1">{{ currentYear - 1 }}</option>
          <option :value="currentYear - 2">{{ currentYear - 2 }}</option>
        </select>
        </div>
        <div class="form-group">
            <input type="number" v-model.number="newNote.trimestre1" placeholder="Trimestre 1" min="0" max="20" />
        </div>
        <div class="form-group">
            <input type="number" v-model.number="newNote.trimestre2" placeholder="Trimestre 2" min="0" max="20" />
        </div>
        <div class="form-group">
            <input type="number" v-model.number="newNote.trimestre3" placeholder="Trimestre 3" min="0" max="20" />
        </div>
        <div class="form-group">
          <label style="margin-left: 400px;">Redoublement</label>
          <select v-model.number="newNote.redouble" class="form-select" style="width: 500px;margin-left: 200px;">
            <option :value="0">Non</option>
            <option :value="1">Oui</option>
          </select>
        </div>

          <button class="add-btn" @click="addNote">
          <i class="fas fa-plus"></i>
           Ajouter/Metrre à jour une Note
          </button>
      </div>
    </div>

    <!-- Chargement -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      Chargement des notes...
    </div>

    <!-- Liste des notes -->
    <div v-else>
      <div v-if="notes.length" class="notes-list">
        <div v-for="n in notes" :key="n.id" class="note-item">
          <div class="note-year">Année {{ n.annee }}</div>
          <div class="trimesters">
            <div class="trimester">
              <label>Trimestre 1</label>
              <input type="number" v-model.number="n.trimestre1" placeholder="" min="0" max="20"  />
            </div>
            <div class="trimester">
              <label>Trimestre 2</label>
              <input type="number" v-model.number="n.trimestre2" placeholder="" min="0" max="20"  />
            </div>
            <div class="trimester">
              <label>Trimestre 3</label>
              <input type="number" v-model.number="n.trimestre3" placeholder="" min="0" max="20"  />
            </div>
          </div>
          <div class="trimester">
             <label>Redoublement</label>
             <select v-model.number="n.redouble" class="form-select">
               <option :value="0">Non</option>
               <option :value="1">Oui</option>
             </select>
           </div>

          <div class="note-actions">
            <button class="save-btn" @click="updateNote(n)">💾 Enregistrer</button>
            <button class="delete-btn" @click="deleteNote(n.id)">🗑 Supprimer</button>
          </div>
        </div>
      </div>

      <!-- Message vide -->
      <div v-else class="empty-state">
        <i class="fas fa-chart-bar empty-icon"></i>
        <p>Aucune note enregistrée pour l’année {{ currentYear }}.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineOptions({ layout: AdminLayout })

const eleve = ref({})
const notes = ref([])
const loading = ref(true)
const currentYear = new Date().getFullYear()
const newNote = ref({
  annee: currentYear,
  redouble: 0,
  trimestre1: null,
  trimestre2: null,
  trimestre3: null
})

// Charger les notes
// Charger les notes
const loadNotes = async () => {
  loading.value = true
  try {
    const urlParams = new URLSearchParams(window.location.search)
    const eleveId = Number(urlParams.get('eleve'))
    if (!eleveId) throw new Error('Élève non trouvé')

    const { data } = await axios.get(`/admin/eleves/${eleveId}/notes`)
    eleve.value = data.eleve ?? { id: eleveId, nom: '', prenom: '' }

    // trier par année décroissante et garantir unicité (par année)
    const list = data.notes ?? []
    const uniqueByYear = Object.values(
      list.reduce((acc, item) => {
        acc[String(item.annee)] = item // garde la dernière occurrence (celle du serveur)
        return acc
      }, {})
    )
    notes.value = uniqueByYear.sort((a, b) => b.annee - a.annee)
  } catch (err) {
    console.error(err)
    alert('Erreur lors du chargement des notes')
  } finally {
    loading.value = false
  }
}

// Validation
const validateNote = (note) => {
  for (const key of ['trimestre1', 'trimestre2', 'trimestre3']) {
    const val = note[key]
    if (val !== null && val !== undefined && (val < 0 || val > 20)) {
      alert(`La valeur de ${key} doit être entre 0 et 20 !`)
      return false
    }
  }

  // Si l'année est passée, toutes les notes doivent être renseignées
  const current = new Date().getFullYear()
  if (note.annee < current) {
    for (const key of ['trimestre1', 'trimestre2', 'trimestre3']) {
      if (note[key] === null || note[key] === undefined) {
        alert(`Les notes de l'année ${note.annee} doivent toutes être renseignées !`)
        return false
      }
    }
  }

  return true
}


// Ajouter une note (ou update si serveur l'a fait)
const addNote = async () => {
  if (!eleve.value.id) return alert('Impossible : élève non chargé !')
  if (!newNote.value.annee) return alert("L'année est obligatoire !")
  if (!validateNote(newNote.value)) return

  try {
    const res = await axios.post(`/admin/eleves/${eleve.value.id}/notes`, newNote.value)
    const data = res.data

    // Supprimer toute occurrence ayant la même année (évite doublons)
    notes.value = notes.value.filter(n => Number(n.annee) !== Number(data.annee))

    // Ajouter la note renvoyée par le serveur
    notes.value.push(data)

    // Trier par année décroissante
    notes.value.sort((a, b) => b.annee - a.annee)

    // Message
    alert(data.id ? 'Note ajoutée / mise à jour avec succès !' : 'Note ajoutée avec succès !')

    // Réinitialiser le formulaire
    newNote.value = { annee: currentYear, trimestre1: null, trimestre2: null, trimestre3: null,redouble: 0  }
  } catch (err) {
    console.error(err.response?.data || err)
    alert(`Erreur : ${err.response?.data?.message || 'Erreur inconnue'}`)
  }
}



// Mise à jour
const updateNote = async (note) => {
  if (!validateNote(note)) return
  try {
    const res = await axios.put(`/admin/notes/${note.id}`, note)
    const updated = res.data

    // remplacer l'élément correspondant par la réponse du serveur
    const idx = notes.value.findIndex(n => Number(n.id) === Number(updated.id))
    if (idx !== -1) {
      notes.value[idx] = updated
    } else {
      // au cas improbable où l'élément n'existe pas (par ex. après création externe)
      notes.value.push(updated)
    }

    // trier pour garder l'ordre
    notes.value.sort((a, b) => b.annee - a.annee)

    alert('Note mise à jour avec succès !')
  } catch (err) {
    console.error(err)
    alert('Erreur lors de la mise à jour')
  }
}


// Suppression
const deleteNote = async (id) => {
  if (!confirm('Voulez-vous vraiment supprimer cette note ?')) return
  try {
    await axios.delete(`/admin/notes/${id}`)
    notes.value = notes.value.filter((n) => n.id !== id)
    alert('Note supprimée avec succès !')
  } catch (err) {
    console.error(err)
    alert('Erreur lors de la suppression')
  }
}

onMounted(loadNotes)
</script>

<style scoped>
.modern-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 2rem;
}
.back-btn {
  margin-bottom: 2rem;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: #6b7280;
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
}
.back-btn:hover {
  background: #4b5563;
  transform: translateY(-1px);
}
.section-title {
  font-size: 1.5rem;
  margin: 1.5rem 0;
  font-weight: 600;
}
.notes-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-bottom: 2rem;
}
.note-item {
  background: #f8fafc;
  padding: 1rem;
  border-radius: 12px;
  border-left: 4px solid #667eea;
}
.trimesters {
  display: flex;
  gap: 1rem;
  margin-top: 0.5rem;
}
.trimester input {
  width: 80px;
  padding: 0.25rem 0.5rem;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
}
.note-actions {
  margin-top: 0.75rem;
  display: flex;
  gap: 0.5rem;
}
.save-btn {
  background: #10b981;
  color: white;
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.save-btn:hover {
  background: #059669;
}
.delete-btn {
  background: #ef4444;
  color: white;
  padding: 0.5rem 1rem;
  border: none;
  border-radius: 8px;
  cursor: pointer;
}
.delete-btn:hover {
  background: #b91c1c;
}
.add-note-card {
  background: white;
  padding: 1.5rem;
  border-radius: 16px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
}
.add-note-form {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  align-items: end;
}
.add-note-form input,
.trimester input,
.add-note-form select {
  width: 112px;
  padding: 0.25rem 0.5rem;
  border-radius: 6px;
  border: 1px solid #cbd5e1;
}
.add-btn {
  background: linear-gradient(135deg, #3b82f6, #2563eb);
  color: white;
  grid-column: 1 / -1;
  justify-content: center;
  margin-top: 0.5rem;
  padding: 1.5%;
  border-radius: 15px;
}
.add-btn:hover {
  background: #2563eb;
}
.loading-state {
  text-align: center;
  padding: 2rem;
}
.spinner {
  width: 40px;
  height: 40px;
  border: 4px solid #e2e8f0;
  border-top: 4px solid #667eea;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}
@keyframes spin {
  0% {
    transform: rotate(0deg);
  }
  100% {
    transform: rotate(360deg);
  }
}
.empty-state {
  text-align: center;
  color: #6b7280;
  padding: 2rem;
}
.empty-icon {
  font-size: 2rem;
  color: #9ca3af;
  margin-bottom: 0.5rem;
}
</style>
