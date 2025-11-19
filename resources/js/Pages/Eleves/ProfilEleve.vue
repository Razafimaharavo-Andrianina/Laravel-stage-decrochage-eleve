<template>
  <div class="modern-container">
    <button class="back-btn" @click="$inertia.visit('/admin/eleves')">
      <i class="fas fa-arrow-left btn-icon"></i>
      Retour à la liste
    </button>
    <button class="delete-btn" @click="deleteEleve" style="margin-left: 585px;">
      <i class="fas fa-trash"></i> Supprimer cet élève
    </button>

    <div v-if="eleve">
      <div class="profile-header">
        <div class="avatar">
          <i class="fas fa-user-graduate"></i>
        </div>
        <div class="profile-info">
          <h1 class="profile-name">{{ eleve.matricule}}  || {{ eleve.nom }} {{ eleve.prenom }}</h1>
          <p class="profile-establishment">{{ eleve.etablissement }}</p>
        </div>
      </div>
      <!-- Absences -->
      <div class="info-card">
        <div class="card-header">
          <i class="fas fa-calendar-times card-icon"></i>
          Absences
        </div>
        <div class="card-content" v-if="eleve.absence?.length">
          <div class="absence-list">
            <div v-for="abs in eleve.absence.filter(abs => Number(abs.periode) > 0).sort((a, b) => b.periode - a.periode)" :key="abs.id" class="absence-item">
              <div class="absence-period">Année {{ abs.periode }}</div>
              <div class="absence-details">
                <span class="badge absence-badge">
                  <i class="fas fa-clock"></i>
                  {{ abs.total_absences }} absences
                </span>
                <span class="badge delay-badge">
                  <i class="fas fa-hourglass-half"></i>
                  {{ abs.total_retards }} retards
                </span>
              </div>
            </div>
          </div>
        <!-- Bouton Éditer Absences -->
        <div class="edit-btn-container">
    <button class="edit-btn" @click="$inertia.visit(route('admin.absences', { eleve: eleve.id }))">
      <i class="fas fa-edit"></i> Éditer les absences
    </button>
        </div>
        </div>
        <div v-else class="empty-state">
          <i class="fas fa-calendar-check empty-icon"></i>
          Aucune absence enregistrée
           <!-- Bouton Éditer Absences -->
        <div class="edit-btn-container">
    <button class="edit-btn" @click="$inertia.visit(route('admin.absences', { eleve: eleve.id }))">
      <i class="fas fa-edit"></i> Éditer les absences
    </button>
        </div>
        </div>
         
      </div>

      <!-- Notes -->
      <div class="info-card">
        <div class="card-header">
          <i class="fas fa-chart-line card-icon"></i>
          Notes
        </div>
        <div class="card-content" v-if="eleve.note?.length">
          <div class="notes-list">
            <!--<div v-for="n in eleve.note.filter(n => n.annee)" :key="n.id" class="note-item">-->
              <div v-for="n in eleve.note.filter(n => Number(n.annee) > 0).sort((a, b) => b.annee - a.annee)" :key="n.id" class="note-item">
              <div class="note-year">Année {{ n.annee }}</div>
              <div class="trimesters">
                <div class="trimester">
                  <label>Trimestre1</label>
                  <span class="grade">{{ n.trimestre1 ?? '-' }}</span>
                </div>
                <div class="trimester">
                  <label>Trimetre2</label>
                  <span class="grade">{{ n.trimestre2 ?? '-' }}</span>
                </div>
                <div class="trimester">
                  <label>Trimestre3</label>
                  <span class="grade">{{ n.trimestre3 ?? '-' }}</span>
                </div>
              </div>
            </div>
          </div>
        <!-- Bouton Éditer Notes -->
        <div class="edit-btn-container">
    <button class="edit-btn" @click="$inertia.visit(route('admin.notes', { eleve: eleve.id }))">
      <i class="fas fa-edit"></i> Éditer les notes
    </button>
        </div>
        </div>
        <div v-else class="empty-state">
          <i class="fas fa-chart-bar empty-icon"></i>
          Aucune note enregistrée
          <!-- Bouton Éditer Notes -->
        <div class="edit-btn-container">
    <button class="edit-btn" @click="$inertia.visit(route('admin.notes', { eleve: eleve.id }))">
      <i class="fas fa-edit"></i> Éditer les notes
    </button>
        </div>
        </div>
          
      </div>

      <!-- Informations personnelles -->
      <div class="info-card">
        <div class="card-header">
          <i class="fas fa-user card-icon"></i>
          Informations personnelles
        </div>
        <div class="card-content">
          <div class="info-grid">
            <div class="info-item">
              <label>Établissement d'origine</label>
              <p>{{ eleve.etablissement }}</p>
            </div>
            <div class="info-item">
              <label>Date de naissance</label>
              <p>{{ eleve.date_naissance || '-' }}</p>
            </div>
            <div class="info-item">
              <label>Adresse</label>
              <p>{{ eleve.adresse || '-' }}</p>
            </div>
            <div class="info-item">
              <label>Email</label>
              <p>{{ eleve.email || '-' }}</p>
            </div>
            <div class="info-item">
            <label>Matricule</label>
             <input
               type="text"
               v-model="eleve.matricule"
               class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
             />
            <button class="edit-btn" @click="updateMatricule">
              <i class="fas fa-edit"></i> Modifier matricule
            </button>

            </div>
          </div>
        </div>
      </div>

      <!-- Santé -->
      <div class="info-card">
        <div class="card-header">
          <i class="fas fa-heartbeat card-icon"></i>
          Santé
        </div>
        <div class="card-content" v-if="eleve.sante">
          <div class="info-grid">
            <div class="info-item">
              <label>Condition</label>
              <p>{{ eleve.sante.condition }}</p>
            </div>
            <div class="info-item full-width">
              <label>Remarques</label>
              <p>{{ eleve.sante.remarques || '-' }}</p>
            </div>
          </div>
        </div>
        <div v-else class="empty-state">
          <i class="fas fa-stethoscope empty-icon"></i>
          Aucune donnée santé enregistrée
        </div>
      </div>

      <!-- Trajet -->
      <div class="info-card">
        <div class="card-header">
          <i class="fas fa-route card-icon"></i>
          Trajet
        </div>
        <div class="card-content" v-if="eleve.trajet">
          <div class="info-grid">
            <div class="info-item">
              <label>Durée de trajet</label>
              <p>{{ eleve.trajet.duree_minutes }} minutes</p>
            </div>
            <div class="info-item">
              <label>Moyen de transport</label>
              <p>{{ eleve.trajet.moyen_transport }}</p>
            </div>
          </div>
        </div>
        <div v-else class="empty-state">
          <i class="fas fa-map-marker-alt empty-icon"></i>
          Aucun trajet enregistré
        </div>
      </div>

      <!-- Famille -->
      <div class="info-card">
        <div class="card-header">
          <i class="fas fa-home card-icon"></i>
          Situation familiale
        </div>
        <div class="card-content" v-if="eleve.famille">
          <div class="info-grid">
            <div class="info-item">
              <label>Situation financière</label>
              <p>{{ eleve.famille.situation_financiere || '-' }}</p>
            </div>
            <div class="info-item">
              <label>Profession des parents</label>
              <p>{{ eleve.famille.profession_parents || '-' }}</p>
            </div>
            <div class="info-item">
              <label>Nombre d'enfants</label>
              <p>{{ eleve.famille.nombre_enfants || '-' }}</p>
            </div>
          </div>
        </div>
        <div v-else class="empty-state">
          <i class="fas fa-users empty-icon"></i>
          Aucune donnée familiale enregistrée
        </div>
      </div>
    </div>

    <div v-else class="loading-state">
      <div class="spinner"></div>
      <p>Chargement du profil...</p>
    </div>
  </div>
</template>

<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import axios from "axios";
import { ref, onMounted } from 'vue';

defineOptions({ layout: AdminLayout });

const props = defineProps({
  id: [Number, String]
});

const eleve = ref(null);
onMounted(() => {
  axios.get(`/admin/eleves/${props.id}/details`)
    .then(({ data }) => eleve.value = data)
    .catch(err => console.error(err));
});
const updateMatricule = async () => {
  try {
    // Conversion sécurisée de l’ID
    const eleveId = Number(props.id);

    // Envoi de la requête PUT à Laravel
    await axios.put(`/admin/eleves/${eleveId}/matricule`, {
      matricule: eleve.value.matricule
    });

    alert("✅ Matricule mis à jour avec succès !");
  } catch (error) {
    console.error(error);
    if (error.response?.status === 422) {
      alert("❌ Le matricule est déjà utilisé ou invalide.");
    } else {
      alert("❌ Erreur lors de la mise à jour du matricule.");
    }
  }
};
const deleteEleve = async () => {
  if (!confirm(`Voulez-vous vraiment supprimer ${eleve.value.nom} ${eleve.value.prenom} ?`)) return;

  try {
    await axios.delete(`/admin/eleves/${props.id}`);
    alert("🗑️ Élève supprimé avec succès !");
    window.location.href = "/admin/eleves"; // Retour vers la liste
  } catch (error) {
    console.error(error);
    alert("❌ Erreur lors de la suppression de l'élève.");
  }
};


</script>

<style scoped>
.edit-btn-container {
  text-align: right;
  padding: 1rem 0 0 0;
}

.edit-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1rem;
  background: #3b82f6;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 0.9rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.edit-btn:hover {
  background: #2563eb;
}

.modern-container {
  max-width: 1000px;
  margin: 0 auto;
  padding: 2rem;
}

.back-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.75rem 1.5rem;
  background: #6b7280;
  color: white;
  border: none;
  border-radius: 10px;
  font-size: 0.95rem;
  cursor: pointer;
  transition: all 0.3s ease;
  margin-bottom: 2rem;
  text-decoration: none;
}

.back-btn:hover {
  background: #4b5563;
  transform: translateY(-1px);
}

.profile-header {
  display: flex;
  align-items: center;
  gap: 1.5rem;
  margin-bottom: 2rem;
  padding: 2rem;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border-radius: 16px;
  color: white;
}

.avatar {
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.2);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2rem;
}

.profile-info {
  flex: 1;
}

.profile-name {
  font-size: 2rem;
  font-weight: 700;
  margin: 0 0 0.5rem 0;
}

.profile-establishment {
  font-size: 1.1rem;
  opacity: 0.9;
  margin: 0;
}

.info-card {
  background: white;
  border-radius: 16px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
  margin-bottom: 1.5rem;
  border: 1px solid #f1f5f9;
  overflow: hidden;
}

.card-header {
  background: linear-gradient(135deg, #f8fafc, #f1f5f9);
  padding: 1.25rem 1.5rem;
  font-weight: 600;
  color: #475569;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  align-items: center;
  gap: 0.75rem;
}

.card-icon {
  color: #667eea;
  width: 16px;
}

.card-content {
  padding: 1.5rem;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1.5rem;
}

.info-item {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.info-item.full-width {
  grid-column: 1 / -1;
}

.info-item label {
  font-weight: 600;
  color: #64748b;
  font-size: 0.9rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.info-item p {
  margin: 0;
  color: #334155;
  font-size: 1rem;
}

.empty-state {
  padding: 3rem 2rem;
  text-align: center;
  color: #94a3b8;
}

.empty-icon {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  opacity: 0.5;
}

.absence-list,
.notes-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.absence-item,
.note-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem;
  background: #f8fafc;
  border-radius: 10px;
  border-left: 4px solid #667eea;
}

.absence-period,
.note-year {
  font-weight: 600;
  color: #475569;
}

.absence-details {
  display: flex;
  gap: 0.75rem;
}

.badge {
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 0.75rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 500;
}

.absence-badge {
  background: #fef3c7;
  color: #92400e;
}

.delay-badge {
  background: #dbeafe;
  color: #1e40af;
}

.trimesters {
  display: flex;
  gap: 1.5rem;
}

.trimester {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0.25rem;
}

.trimester label {
  font-size: 0.8rem;
  color: #64748b;
  font-weight: 600;
}

.grade {
  font-weight: 700;
  color: #475569;
  font-size: 1.1rem;
}

.loading-state {
  text-align: center;
  padding: 4rem 2rem;
  color: #64748b;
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
.delete-btn {
  background: #7902cd;
  color: white;
  border: none;
  border-radius: 8px;
  padding: 0.8rem 1rem;
  font-size: 0.9rem;
  cursor: pointer;
  transition: 0.3s;
}

.delete-btn:hover {
  background: #f60098;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

@media (max-width: 768px) {
  .modern-container {
    padding: 1rem;
  }
  
  .profile-header {
    flex-direction: column;
    text-align: center;
    padding: 1.5rem;
  }
  
  .info-grid {
    grid-template-columns: 1fr;
  }
  
  .absence-item,
  .note-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
  }
  
  .trimesters {
    justify-content: space-between;
    width: 100%;
  }
}
</style>