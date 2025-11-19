<template>
  <div class="modern-container">
    <button class="back-btn" @click="$inertia.visit('/admin/eleves')">
      <i class="fas fa-arrow-left btn-icon"></i>
      Retour à la liste
    </button>

    <h2 class="section-title">
      <i class="fas fa-user-clock title-icon"></i>
      Gestion des absences de {{ eleve.nom ? eleve.nom + ' ' + eleve.prenom : 'l’élève' }}
    </h2>

    <!-- Formulaire d’ajout -->
    <div class="add-absence-card">
      <div class="card-header">
        <i class="fas fa-plus-circle"></i>
        <h3>Ajouter une nouvelle absence</h3>
      </div>
      <div class="add-absence-form">
        <div class="form-group">
          <label>Année scolaire</label>
          <select v-model="newAbsence.periode" required class="form-select">
            <option :value="String(currentYear)">{{ currentYear }}</option>
            <option :value="String(currentYear - 1)">{{ currentYear - 1 }}</option>
            <option :value="String(currentYear - 2)">{{ currentYear - 2 }}</option>
          </select>
        </div>

        <div class="form-group">
          <label>Total des absences(en jours)</label>
          <input type="number" v-model.number="newAbsence.total_absences" placeholder="0" min="0" class="form-input" />
        </div>

        <div class="form-group">
          <label>Total des retards(en minutes)</label>
          <input type="number" v-model.number="newAbsence.total_retards" placeholder="0" min="0" class="form-input" />
        </div>

        <button class="add-btn" @click="addAbsence">
          <i class="fas fa-plus"></i>
          Ajouter/Metrre à jour l'absence
        </button>
      </div>
    </div>

    <!-- Chargement -->
    <div v-if="loading" class="loading-state">
      <div class="spinner"></div>
      <p>Chargement des absences...</p>
    </div>

    <!-- Liste des absences -->
    <div v-else>
      <div v-if="absences.length" class="absences-list">
        <div v-for="a in absences" :key="a.id" class="absence-item">
          <div class="absence-header">
            <div class="year-badge">
              <i class="fas fa-calendar-alt"></i>
              Année {{ a.periode }}
            </div>
            <div class="last-updated">Dernière modification</div>
          </div>

          <div class="absence-stats">
            <div class="stat-card">
              <div class="stat-icon absences-icon">
                <i class="fas fa-user-times"></i>
              </div>
              <div class="stat-content">
                <label>Absences(jours)</label>
                <input type="number" v-model.number="a.total_absences" min="0" class="stat-input" />
              </div>
            </div>

            <div class="stat-card">
              <div class="stat-icon retards-icon">
                <i class="fas fa-clock"></i>
              </div>
              <div class="stat-content">
                <label>Retards(minutes)</label>
                <input type="number" v-model.number="a.total_retards" min="0" class="stat-input" />
              </div>
            </div>
          </div>

          <div class="absence-actions">
            <button class="save-btn" @click="updateAbsence(a)">
              <i class="fas fa-save"></i>
              Enregistrer
            </button>
            <button class="delete-btn" @click="deleteAbsence(a.id)">
              <i class="fas fa-trash"></i>
              Supprimer
            </button>
          </div>
        </div>
      </div>

      <!-- Message vide -->
      <div v-else class="empty-state">
        <div class="empty-icon">
          <i class="fas fa-user-clock"></i>
        </div>
        <h3>Aucune absence enregistrée</h3>
        <p>Commencez par ajouter une absence en utilisant le formulaire ci-dessus.</p>
      </div>
    </div>
  </div>
</template>

<script setup>
// Votre code JavaScript reste exactement le même
import { ref, onMounted } from 'vue'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineOptions({ layout: AdminLayout })

const eleve = ref({})
const absences = ref([])
const loading = ref(true)
const currentYear = new Date().getFullYear()

const newAbsence = ref({
  periode: String(currentYear),
  total_absences: 0,
  total_retards: 0
})

// Charger les absences
const loadAbsences = async () => {
  loading.value = true
  try {
    const urlParams = new URLSearchParams(window.location.search)
    const eleveId = Number(urlParams.get('eleve'))
    if (!eleveId) throw new Error('Élève non trouvé')

    const { data } = await axios.get(`/admin/eleves/${eleveId}/absences`)
    eleve.value = data.eleve ?? { id: eleveId, nom: '', prenom: '' }
    absences.value = data.absences ?? []
  } catch (err) {
    console.error(err)
    alert('Erreur lors du chargement des absences.')
  } finally {
    loading.value = false
  }
}

// Ajouter une absence
const addAbsence = async () => {
  // ✅ Validation côté front
  if (newAbsence.value.total_absences <0) {
    return alert('Le total des absences doit être supérieur à 0.')
  }
  if (newAbsence.value.total_retards < 0) {
    return alert('Le total des retards ne peut pas être négatif.')
  }

  try {
    const eleveId = Number(new URLSearchParams(window.location.search).get('eleve'))
    if (!eleveId) return alert('Impossible : élève non trouvé.')

    const payload = {
      eleve_id: eleveId,
      periode: String(newAbsence.value.periode),
      total_absences: Number(newAbsence.value.total_absences),
      total_retards: Number(newAbsence.value.total_retards)
    }

    const res = await axios.post('/admin/absences-data', payload)
    alert('Absence ajoutée/mise à jour avec succès !')
    await loadAbsences() // actualise la liste automatiquement
    newAbsence.value = { periode: String(currentYear), total_absences: 0, total_retards: 0 }
  } catch (err) {
    console.error(err)
    if (err.response?.status === 422 && err.response.data.errors) {
      const messages = Object.values(err.response.data.errors).flat().join('\n')
      alert('Erreur validation :\n' + messages)
    } else {
      alert("errur lors de l'ajout voir console ")
    }
  }
}

// Mettre à jour une absence
const updateAbsence = async (a) => {
  try {
    const res = await axios.put(`/admin/absences-data/${a.id}`, a)
    alert('Absence mise à jour avec succès !')
    await loadAbsences()
  } catch (err) {
    console.error(err)
    alert('Erreur lors de la mise à jour.')
  }
}

// Supprimer une absence
const deleteAbsence = async (id) => {
  if (!confirm('Voulez-vous vraiment supprimer cette absence ?')) return
  try {
    await axios.delete(`/admin/absences-data/${id}`)
    alert('Absence supprimée avec succès !')
    await loadAbsences()
  } catch (err) {
    console.error(err)
    alert('Erreur lors de la suppression.')
  }
}

onMounted(loadAbsences)
</script>

<style scoped>
.modern-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 2rem;
  font-family: 'Segoe UI', system-ui, sans-serif;
}

.back-btn {
  margin-bottom: 2rem;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: linear-gradient(135deg, #6b7280, #4b5563);
  color: white;
  border: none;
  border-radius: 12px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s ease;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.back-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.section-title {
  font-size: 1.75rem;
  margin: 2rem 0;
  font-weight: 700;
  color: #1f2937;
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.title-icon {
  color: #3b82f6;
}

/* Carte d'ajout d'absence */
.add-absence-card {
  background: white;
  padding: 1.5rem;
  border-radius: 16px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  margin-bottom: 2rem;
}

.card-header {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  margin-bottom: 1.5rem;
}

.card-header h3 {
  font-size: 1.25rem;
  font-weight: 600;
  color: #1f2937;
  margin: 0;
}

.card-header i {
  color: #10b981;
  font-size: 1.25rem;
}

.add-absence-form {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  align-items: end;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.form-group label {
  font-weight: 500;
  color: #374151;
  font-size: 0.875rem;
}

.form-select, .form-input {
  padding: 0.75rem;
  border: 2px solid #e5e7eb;
  border-radius: 10px;
  font-size: 0.95rem;
  transition: all 0.3s ease;
}

.form-select:focus, .form-input:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Liste des absences */
.absences-list {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.absence-item {
  background: white;
  padding: 1.5rem;
  border-radius: 16px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
  transition: all 0.3s ease;
}

.absence-item:hover {
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transform: translateY(-1px);
}

.absence-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1rem;
}

.year-badge {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background: linear-gradient(135deg, #3b82f6, #1d4ed8);
  color: white;
  border-radius: 20px;
  font-weight: 600;
  font-size: 0.875rem;
}

.last-updated {
  font-size: 0.75rem;
  color: #6b7280;
}

.absence-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin: 1.5rem 0;
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  background: #f8fafc;
  border-radius: 12px;
  border: 1px solid #f1f5f9;
}

.stat-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
}

.absences-icon {
  background: linear-gradient(135deg, #ef4444, #dc2626);
  color: white;
}

.retards-icon {
  background: linear-gradient(135deg, #f59e0b, #d97706);
  color: white;
}

.stat-content {
  flex: 1;
}

.stat-content label {
  display: block;
  font-weight: 500;
  color: #374151;
  margin-bottom: 0.5rem;
  font-size: 0.875rem;
}

.stat-input {
  width: 100%;
  padding: 0.5rem;
  border: 2px solid #e5e7eb;
  border-radius: 8px;
  font-size: 1rem;
  font-weight: 600;
  text-align: center;
  transition: all 0.3s ease;
}

.stat-input:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.absence-actions {
  display: flex;
  gap: 0.75rem;
  justify-content: flex-end;
}

.save-btn, .delete-btn, .add-btn {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  border: none;
  border-radius: 10px;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 0.9rem;
}

.save-btn {
  background: linear-gradient(135deg, #10b981, #059669);
  color: white;
}

.save-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(16, 185, 129, 0.3);
}

.delete-btn {
  background: linear-gradient(135deg, #ef4444, #dc2626);
  color: white;
}

.delete-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(239, 68, 68, 0.3);
}

.add-btn {
  background: linear-gradient(135deg, #3b82f6, #2563eb);
  color: white;
  grid-column: 1 / -1;
  justify-content: center;
  margin-top: 0.5rem;
}

.add-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 4px 8px rgba(59, 130, 246, 0.3);
}

/* États */
.loading-state {
  text-align: center;
  padding: 3rem;
  color: #6b7280;
}

.spinner {
  width: 48px;
  height: 48px;
  border: 4px solid #f3f4f6;
  border-top: 4px solid #3b82f6;
  border-radius: 50%;
  animation: spin 1s linear infinite;
  margin: 0 auto 1rem;
}

.empty-state {
  text-align: center;
  padding: 3rem;
  color: #6b7280;
}

.empty-icon {
  font-size: 4rem;
  color: #d1d5db;
  margin-bottom: 1rem;
}

.empty-state h3 {
  font-size: 1.25rem;
  margin-bottom: 0.5rem;
  color: #374151;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Responsive */
@media (max-width: 768px) {
  .modern-container {
    padding: 1rem;
  }
  
  .add-absence-form {
    grid-template-columns: 1fr;
  }
  
  .absence-stats {
    grid-template-columns: 1fr;
  }
  
  .absence-header {
    flex-direction: column;
    gap: 1rem;
    align-items: flex-start;
  }
  
  .absence-actions {
    justify-content: stretch;
  }
  
  .save-btn, .delete-btn {
    flex: 1;
    justify-content: center;
  }
}
</style>