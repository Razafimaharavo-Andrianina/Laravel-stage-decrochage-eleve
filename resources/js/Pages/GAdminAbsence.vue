<template>
  <div class="modern-container">
    <div class="header-section">
      <h2 class="page-title">Gestion des absences</h2>
      <div class="admin-badge">Administrateur</div>
    </div>

    <!-- Mode de sélection -->
    <div class="card mode-card">
      <div class="card-header">
        <h3>Mode de sélection</h3>
      </div>
      <div class="card-body">
        <div class="mode-selector">
          <label class="mode-label">Sélectionnez le mode de recherche</label>
          <div class="toggle-buttons">
            <button
              :class="['toggle-btn', modeSelection === 'search' ? 'active' : '']"
              @click="modeSelection = 'search'"
            >
              <span class="icon">🔍</span>
              Recherche
            </button>
            <button
              :class="['toggle-btn', modeSelection === 'select' ? 'active' : '']"
              @click="modeSelection = 'select'"
            >
              <span class="icon">📋</span>
              Sélection
            </button>
          </div>
        </div>
       <!-- Élève -->
          <div class="form-grid">
            <!-- Mode recherche -->
            <div v-if="modeSelection === 'search'">
              <label class="input-label">Rechercher un élève</label>
              <div class="input-with-icon">
                <input
                  type="text"
                  v-model="search"
                  placeholder="Tapez nom ou prénom..."
                  @input="handleSearch"
                  class="modern-input"
                />
                
              </div>
              <p
                v-if="search && filteredEleves.length === 0"
                class="error-message"
              >
                Aucun élève trouvé
              </p>

              <!-- Sélecteur dynamique après recherche -->
              <div v-if="filteredEleves.length > 0" class=" mt-3">
                <label class="input-label">Résultats de recherche</label>
                <select
                  v-model.number="absence.eleve_id"
                  class="modern-select"
                >
                  <option value="">Sélectionner un élève</option>
                  <option
                    v-for="e in filteredEleves"
                    :key="e.id"
                    :value="e.id"
                  >
                    {{ e.nom }} {{ e.prenom }}
                  </option>
                </select>
              </div>
            </div>

            <!-- Mode sélection -->
            <div v-else>
              <label class="input-label">Élève</label>
              <select
                v-model.number="absence.eleve_id"
                :class="[
                  'modern-select',
                  { error: !absence.eleve_id && formSubmitted },
                ]"
              >
                <option value="">Sélectionner un élève</option>
                <option
                  v-for="e in eleves"
                  :key="e.id"
                  :value="e.id"
                >
                  {{ e.nom }} {{ e.prenom }}
                </option>
              </select>
            </div>
          </div>
      
      </div>
    </div>

    <!-- Formulaire -->
    <div class="card form-card">
      <div class="card-header">
        <h3>Saisie des absences</h3>
      </div>
      <form @submit.prevent="saveData" class="card-body">
        <div class="form-grid">
          <!-- Période -->
          <div class="input-group">
            <label class="input-label">Période</label>
            <select
              v-model="absence.periode"
              :class="[
                'modern-select',
                { error: !absence.periode && formSubmitted },
              ]"
            >
              <option value="">Sélectionner une période</option>
              <option
                v-for="y in availableYears"
                :key="y"
                :value="y"
              >
                {{ y }}
              </option>
            </select>
          </div>

          <!-- Absences -->
          <div class="input-group">
            <label class="input-label">Absences</label>
            <div class="number-input-container">
              <input
                type="number"
                min="0"
                v-model.number="absence.total_absences"
                :class="[
                  'modern-input',
                  { error: absence.total_absences < 0 && formSubmitted },
                ]"
              />
              <span class="input-suffix">jours</span>
            </div>
          </div>

          <!-- Retards -->
          <div class="input-group">
            <label class="input-label">Retards</label>
            <div class="number-input-container">
              <input
                type="number"
                min="0"
                v-model.number="absence.total_retards"
                :class="[
                  'modern-input',
                  { error: absence.total_retards < 0 && formSubmitted },
                ]"
              />
              <span class="input-suffix">fois</span>
            </div>
          </div>
        </div>

        <div class="form-actions">
          <button type="submit" class="btn btn-primary">
            <span class="btn-icon">
              {{ absence.id ? '💾' : '➕' }}
            </span>
            <span>
              {{ absence.id ? "Mettre à jour" : "Ajouter" }}
            </span>
          </button>
          <button
            v-if="absence.id"
            type="button"
            @click="resetForm"
            class="btn btn-secondary"
          >
            Annuler
          </button>
        </div>
      </form>
    </div>

    <!-- Tableau -->
    <div class="card table-card">
      <div class="card-header">
        <h3>Absences enregistrées</h3>
        <div class="table-stats">{{ filteredAbsences.length }} enregistrement(s)</div>
      </div>
      <div class="table-container">
        <table class="modern-table">
          <thead>
            <tr>
              <th>Élève</th>
              <th>Période</th>
              <th>Absences</th>
              <th>Retards</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="a in filteredAbsences"
              :key="a.id"
              class="table-row"
            >
              <td class="student-cell">
                <div class="student-name">
                  {{ a.eleve.nom }} {{ a.eleve.prenom }}
                </div>
              </td>
              <td class="period-cell">{{ a.periode }}</td>
              <td class="absence-cell">
                <span class="badge absence-badge">{{ a.total_absences }}</span>
              </td>
              <td class="retard-cell">
                <span class="badge retard-badge">{{ a.total_retards }}</span>
              </td>
              <td class="actions-cell">
                <button
                  @click="editData(a)"
                  class="icon-btn edit-btn"
                  title="Modifier"
                >
                  <span class="btn-emoji">✏️</span>
                </button>
                <button
                  @click="deleteData(a.id)"
                  class="icon-btn delete-btn"
                  title="Supprimer"
                >
                  <span class="btn-emoji">🗑️</span>
                </button>
              </td>
            </tr>
            <tr v-if="filteredAbsences.length === 0">
              <td colspan="5" class="empty-state">
                <div class="empty-icon">📊</div>
                <div class="empty-text">Aucune absence enregistrée</div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Notification -->
    <transition name="slide-notification">
      <div
        v-if="showNotification"
        :class="['notification', notificationType]"
      >
        {{ notificationMessage }}
      </div>
    </transition>
  </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import { watch } from 'vue'
defineOptions({ layout: AdminLayout })

// Variables
const modeSelection = ref('search')
const absences = ref([])
const eleves = ref([])
const absence = ref({ id: null, eleve_id: null, periode: '', total_absences: 0, total_retards: 0 })
const formSubmitted = ref(false)
const showNotification = ref(false)
const notificationMessage = ref('')
const notificationType = ref('success')
const currentYear = new Date().getFullYear()
const availableYears = [currentYear - 2, currentYear - 1, currentYear]
const search = ref('')

// Chargement initial
onMounted(() => {
  loadEleves()
  loadAbsences()
})

// Filtrage élèves
const filteredEleves = computed(() => {
  const q = search.value.trim().toLowerCase()
  if (!q) return eleves.value
  return eleves.value.filter(e =>
    `${e.nom} ${e.prenom}`.toLowerCase().includes(q)
  )
})

// Filtrage absences
const filteredAbsences = computed(() => {
  const query = search.value.trim().toLowerCase()
  if (modeSelection.value === 'search' && query) {
    return absences.value.filter(a =>
      `${a.eleve.nom} ${a.eleve.prenom}`.toLowerCase().includes(query)
    )
  }
  if (modeSelection.value === 'select' && absence.value.eleve_id) {
    return absences.value.filter(a => a.eleve.id === absence.value.eleve_id)
  }
  return absences.value
})

// Recherche dynamique
const handleSearch = () => {
  // Ne rien toucher ici !
  // On ne veut plus affecter automatiquement eleve_id.
}
watch(filteredEleves, () => {
  // Si l'élève sélectionné n'existe plus dans la liste, on le garde tel quel
  // au lieu de le remplacer.
}, { deep: true })

// Chargement data
const loadEleves = async () => {
  try {
    const { data } = await axios.get('/admin/eleves-data')
    eleves.value = data
  } catch {
    showMsg('Erreur chargement élèves', 'error')
  }
}

const loadAbsences = async () => {
  try {
    const { data } = await axios.get('/admin/absences-data')
    absences.value = data.sort((a, b) => b.periode - a.periode)
  } catch {
    showMsg('Erreur chargement absences', 'error')
  }
}

// Validation
const validateForm = () => {
  formSubmitted.value = true
  if (!absence.value.eleve_id) { showMsg('Aucun élève sélectionné', 'error'); return false }
  if (!absence.value.periode) { showMsg('Veuillez sélectionner une période', 'error'); return false }
  if (absence.value.total_absences < 0 || absence.value.total_retards < 0) { showMsg('Valeurs négatives interdites', 'error'); return false }
  return true
}

// Sauvegarde
const saveData = async () => {
  if (!validateForm()) return
  try {
    console.log(absence.value)
    const isUpdate = !!absence.value.id
    isUpdate
      ? await axios.put(`/admin/absences-data/${absence.value.id}`, absence.value)
      : await axios.post('/admin/absences-data', { ...absence.value })

    await loadAbsences()
    showMsg(isUpdate ? 'Modification réussie ✅' : 'Ajout réussi ✅', 'success')
    resetForm()
  } catch (err) {
  if (err.response && err.response.status === 422) {
    console.log(err.response.data.errors) // 👈 Affiche toutes les erreurs Laravel
    showMsg('Erreur de validation', 'error')
  } else {
    showMsg('Erreur inconnue', 'error')
  }
}
}

// Edition
const editData = (a) => {
  absence.value = { ...a }
  search.value = `${a.eleve.nom} ${a.eleve.prenom}`
  modeSelection.value = 'search'
  formSubmitted.value = false
}

// Suppression
const deleteData = async (id) => {
  if (!confirm('Supprimer cette absence ?')) return
  try {
    await axios.delete(`/admin/absences-data/${id}`)
    await loadAbsences()
    showMsg('Absence supprimée 🗑️', 'success')
  } catch {
    showMsg('Erreur suppression', 'error')
  }
}

// Réinitialisation
const resetForm = () => {
  absence.value = { id: null, eleve_id: null, periode: '', total_absences: 0, total_retards: 0 }
  formSubmitted.value = false
  search.value = ''
}

// Notification
const showMsg = (msg, type = 'success') => {
  notificationMessage.value = msg
  notificationType.value = type
  showNotification.value = true
  setTimeout(() => (showNotification.value = false), 3000)
}
</script>

<style scoped>
.modern-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 24px;
  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  min-height: 100vh;
}

.header-section {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 32px;
}

.page-title {
  font-size: 28px;
  font-weight: 700;
  background: linear-gradient(135deg, #0f172a 0%, #334155 100%);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.admin-badge {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  color: white;
  padding: 8px 16px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.5px;
}

.card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 24px rgba(0, 0, 0, 0.08);
  border: 1px solid #e2e8f0;
  margin-bottom: 24px;
  overflow: hidden;
}

.card-header {
  padding: 20px 24px;
  border-bottom: 1px solid #f1f5f9;
  background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.card-header h3 {
  font-size: 18px;
  font-weight: 600;
  color: #0f172a;
  margin: 0;
}

.card-body {
  padding: 24px;
}

.mode-selector {
  margin-bottom: 0;
}

.mode-label {
  display: block;
  font-weight: 600;
  color: #374151;
  margin-bottom: 12px;
  font-size: 14px;
}

.toggle-buttons {
  display: flex;
  gap: 8px;
  background: #f8fafc;
  padding: 4px;
  border-radius: 12px;
  border: 1px solid #e2e8f0;
}

.toggle-btn {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 12px 16px;
  border: none;
  border-radius: 8px;
  background: transparent;
  color: #64748b;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.2s ease;
}

.toggle-btn.active {
  background: white;
  color: #0f172a;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.toggle-btn .icon {
  font-size: 16px;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  align-items: end;
}

.input-group {
  margin-bottom: 0;
  width: 200px;
}

.input-label {
  display: block;
  font-weight: 600;
  color: #374151;
  margin-bottom: 8px;
  font-size: 14px;
}

.input-with-icon {
  position: relative;
}

.input-with-icon .input-icon {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #64748b;
}

.modern-input {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  font-size: 14px;
  transition: all 0.2s ease;
  background: white;
}

.input-with-icon .modern-input {
  padding-left: 40px;
}

.modern-input:focus {
  outline: none;
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.modern-input.error {
  border-color: #ef4444;
  background: #fef2f2;
}

.modern-select {
  width: 100%;
  padding: 12px 16px;
  border: 2px solid #e2e8f0;
  border-radius: 10px;
  font-size: 14px;
  background: white;
  cursor: pointer;
  transition: all 0.2s ease;
  appearance: none;
  background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
  background-position: right 12px center;
  background-repeat: no-repeat;
  background-size: 16px;
}

.modern-select:focus {
  outline: none;
  border-color: #6366f1;
  box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
}

.modern-select.error {
  border-color: #ef4444;
  background: #fef2f2;
}

.number-input-container {
  position: relative;
}

.number-input-container .modern-input {
  padding-right: 60px;
}

.input-suffix {
  position: absolute;
  right: 16px;
  top: 50%;
  transform: translateY(-50%);
  color: #64748b;
  font-weight: 500;
  font-size: 13px;
}

.form-actions {
  display: flex;
  gap: 12px;
  margin-top: 24px;
  padding-top: 20px;
  border-top: 1px solid #f1f5f9;
}

.btn {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 12px 24px;
  border: none;
  border-radius: 10px;
  font-weight: 600;
  font-size: 14px;
  cursor: pointer;
  transition: all 0.2s ease;
}

.btn-primary {
  background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
  color: white;
  box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
}

.btn-secondary {
  background: #64748b;
  color: white;
}

.btn-secondary:hover {
  background: #475569;
  transform: translateY(-1px);
}

.btn-icon {
  font-size: 16px;
}

.table-stats {
  font-size: 14px;
  color: #64748b;
  font-weight: 500;
}

.table-container {
  overflow-x: auto;
}

.modern-table {
  width: 100%;
  border-collapse: collapse;
}

.modern-table th {
  background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
  color: white;
  padding: 16px 20px;
  font-weight: 600;
  font-size: 13px;
  text-align: left;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.modern-table td {
  padding: 16px 20px;
  border-bottom: 1px solid #f1f5f9;
  font-size: 14px;
}

.table-row:hover {
  background: #f8fafc;
}

.student-cell {
  font-weight: 500;
  color: #0f172a;
}

.period-cell {
  color: #475569;
  font-weight: 500;
}

.absence-cell, .retard-cell {
  text-align: center;
}

.badge {
  display: inline-block;
  padding: 6px 12px;
  border-radius: 20px;
  font-weight: 600;
  font-size: 12px;
}

.absence-badge {
  background: #fef2f2;
  color: #dc2626;
  border: 1px solid #fecaca;
}

.retard-badge {
  background: #fefce8;
  color: #d97706;
  border: 1px solid #fde68a;
}

.actions-cell {
  text-align: center;
}

.icon-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
  margin: 0 2px;
}

.edit-btn {
  background: #fef3c7;
  color: #d97706;
}

.edit-btn:hover {
  background: #fde68a;
  transform: scale(1.1);
}

.delete-btn {
  background: #fee2e2;
  color: #dc2626;
}

.delete-btn:hover {
  background: #fecaca;
  transform: scale(1.1);
}

.btn-emoji {
  font-size: 14px;
}

.empty-state {
  text-align: center;
  padding: 60px 20px;
  color: #64748b;
}

.empty-icon {
  font-size: 48px;
  margin-bottom: 16px;
  opacity: 0.5;
}

.empty-text {
  font-size: 16px;
  font-weight: 500;
}

.error-message {
  color: #ef4444;
  font-size: 13px;
  font-weight: 500;
  margin-top: 8px;
}

.notification {
  position: fixed;
  top: 24px;
  right: 24px;
  padding: 16px 24px;
  border-radius: 12px;
  color: white;
  font-weight: 600;
  z-index: 1000;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
  backdrop-filter: blur(10px);
}

.notification.success {
  background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.notification.error {
  background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.slide-notification-enter-active,
.slide-notification-leave-active {
  transition: all 0.3s ease;
}

.slide-notification-enter-from {
  opacity: 0;
  transform: translateX(100%);
}

.slide-notification-leave-to {
  opacity: 0;
  transform: translateX(100%);
}

@media (max-width: 768px) {
  .modern-container {
    padding: 16px;
  }
  
  .header-section {
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
  }
  
  .form-grid {
    grid-template-columns: 1fr;
  }
  
  .toggle-buttons {
    flex-direction: column;
  }
  
  .card-header {
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
  }
  
  .form-actions {
    flex-direction: column;
  }
}
</style>