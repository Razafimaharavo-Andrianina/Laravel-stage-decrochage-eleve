<template>
    <!-- Cartes principales -->
    <div class="cards-grid">
      <!-- Moyenne -->
      <div class="stat-card average-card">
        <div class="card-header">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-graph-up" viewBox="0 0 16 16">
              <path d="M0 0h1v15h15v1H0V0Zm14.817 3.113a.5.5 0 0 1 .07.704l-4.5 5.5a.5.5 0 0 1-.74.037L7.06 6.767l-3.656 5.027a.5.5 0 0 1-.808-.588l4-5.5a.5.5 0 0 1 .758-.06l2.609 2.61 4.15-5.073a.5.5 0 0 1 .704-.07Z"/>
            </svg>
          </div>
          <h3 class="card-title">Moyenne Générale</h3>
        </div>
        <div class="card-content">
          <p v-if="eleve.moyenne_generale > 0" class="metric-value">{{ eleve.moyenne_generale }}
          <div class="metric-badge" :class="{
            'badge-success': eleve.moyenne_generale >= 12,
            'badge-warning': eleve.moyenne_generale >= 10 && eleve.moyenne_generale < 12,
            'badge-danger': eleve.moyenne_generale < 10
          }">
            <span v-if="eleve.moyenne_generale >= 12">Bon travail 👏</span>
            <span v-else-if="eleve.moyenne_generale >= 10">Peut mieux faire 💪</span>
            <span v-else>Attention aux résultats ⚠️</span>
          </div></p> 
          <p v-else class="text-gray-40" style="font-size: x-large;font-family: Verdana, Geneva, Tahoma, sans-serif;color:grey;">Aucune note enregistrée pour le moment</p>
        </div>
      </div>

      <!-- Risque de décrochage -->
      <div class="stat-card risk-card">
        <div class="card-header">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-exclamation-triangle" viewBox="0 0 16 16">
              <path d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"/>
              <path d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z"/>
            </svg>
          </div>
          <h3 class="card-title">Niveau de Risque</h3>
        </div>
        <div class="card-content">
          <div v-if="eleve.prediction && eleve.prediction.score !== null" class="risk-indicator">
            <div class="progress-container">
              <div class="progress-bar">
                <div
                  class="progress-fill"
                  :style="{
                    width: (eleve.prediction.score || 0) + '%',
                    backgroundColor: colorByLevel(eleve.prediction.niveau),
                  }"
                ></div>
              </div>
              <div class="progress-labels">
                <span>Faible</span>
                <span>Moyen</span>
                <span>Élevé</span>
              </div>
            </div>
            <div class="risk-level" :style="{ color: colorByLevel(eleve.prediction.niveau) }">
              {{ eleve.prediction.niveau }} ({{ eleve.prediction.score }}%)
            </div>
          </div>
        <p v-else class="no-data">Aucun risque évalué pour le moment.</p>
        </div>
      </div>

      <!-- Absences -->
      <div class="stat-card attendance-card">
        <div class="card-header">
          <div class="card-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-calendar-check" viewBox="0 0 16 16">
              <path d="M10.854 7.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7.5 9.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
              <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
            </svg>
          </div>
          <h3 class="card-title">Absences/Retards accumulés</h3>
        </div>
        <div class="card-content">
          <div class="attendance-stats">
            <div class="attendance-item">
              <span class="attendance-label">Absences(jours)</span>
              <span v-if="eleve.absences?.total_absences > 0" class="attendance-value">{{ eleve.absences.total_absences }}</span>
              <span v-else class="attendance-value text-gray-400">—</span>

            </div>
            <div class="attendance-item">
              <span class="attendance-label">Retards(minutes)</span>
              <span v-if="eleve.absences?.total_retards > 0" class="attendance-value">{{ eleve.absences.total_retards }}</span>
              <span v-else class="attendance-value text-gray-400">—</span>

            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Facteurs de suivi -->
    <div class="factors-section">
      <div class="factors-card">
        <div class="factors-header">
          <h3 class="factors-title">Facteurs principales de suivi pris en compte par l'établissement</h3>
          <div class="factors-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-clipboard-data" viewBox="0 0 16 16">
              <path d="M4 11a1 1 0 1 1 2 0v1a1 1 0 1 1-2 0v-1zm6-4a1 1 0 1 1 2 0v5a1 1 0 1 1-2 0V7zM7 9a1 1 0 0 1 2 0v3a1 1 0 1 1-2 0V9z"/>
              <path d="M4 1.5H3a2 2 0 0 0-2 2V14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V3.5a2 2 0 0 0-2-2h-1v1h1a1 1 0 0 1 1 1V14a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3.5a1 1 0 0 1 1-1h1v-1z"/>
              <path d="M9.5 1a.5.5 0 0 1 .5.5v1a.5.5 0 0 1-.5.5h-3a.5.5 0 0 1-.5-.5v-1a.5.5 0 0 1 .5-.5h3zm-3-1A1.5 1.5 0 0 0 5 1.5v1A1.5 1.5 0 0 0 6.5 4h3A1.5 1.5 0 0 0 11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3z"/>
            </svg>
          </div>
        </div>
        <div class="factors-list">
          <div class="factor-item" v-if="eleve.sante">
            <div class="factor-dot health-dot"></div>
            <div class="factor-content">
              <span class="factor-label">Santé</span>
              <span class="factor-value">{{ eleve.sante }}</span>
            </div>
          </div>
          <div class="factor-item" v-if="eleve.famille">
            <div class="factor-dot family-dot"></div>
            <div class="factor-content">
              <span class="factor-label">Situation familiale</span>
              <span class="factor-value">{{ eleve.famille }}</span>
            </div>
          </div>
          <div class="factor-item" v-if="eleve.trajet">
            <div class="factor-dot travel-dot"></div>
            <div class="factor-content">
              <span class="factor-label">Trajet</span>
              <span class="factor-value">{{ eleve.trajet }} min</span>
            </div>
          </div>
          <div class="factor-item" >
            <div class="factor-dot note-dot"></div>
            <div class="factor-content">
              <span class="factor-label">Résultat académique</span>
              <span class="factor-value">Moyenne générale</span>
            </div>
          </div>
          <div class="factor-item" >
            <div class="factor-dot absence-dot"></div>
            <div class="factor-content">
              <span class="factor-label">Taux de présence</span>
              <span class="factor-value">Nombre d'absence et de retard</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { ref, onMounted } from "vue";
import axios from "axios";
defineOptions({ layout: AuthenticatedLayout });

const eleve = ref({});

onMounted(async () => {
  try {
    const { data } = await axios.get("/dashboard-data");
    eleve.value = data;
  } catch (e) {
    console.error(e);
    alert("Erreur lors du chargement du tableau de bord.");
  }
});

const colorByLevel = (niveau) => {
  if (niveau === "Élevé") return "#e53e3e";
  if (niveau === "Moyen") return "#f6ad55";
  return "#48bb78";
};
</script>

<style scoped>
/* Grille de cartes */
.cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

/* Cartes de statistiques */
.stat-card {
  background: white;
  border-radius: 1.5rem;
  padding: 1.5rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  border: 1px solid #e2e8f0;
  transition: all 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
}

.card-header {
  display: flex;
  align-items: center;
  margin-bottom: 1rem;
}

.card-icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-right: 1rem;
}

.average-card .card-icon {
  background: linear-gradient(135deg, #48bb78, #38a169);
  color: white;
}

.risk-card .card-icon {
  background: linear-gradient(135deg, #ed8936, #dd6b20);
  color: white;
}

.attendance-card .card-icon {
  background: linear-gradient(135deg, #4299e1, #3182ce);
  color: white;
}

.card-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #2d3748;
  margin: 0;
}

/* Contenu des cartes */
.metric-value {
  font-size: 2.5rem;
  font-weight: 800;
  color: #1a202c;
  margin-bottom: 0.5rem;
}

.metric-badge {
  display: inline-block;
  padding: 0.5rem 1rem;
  border-radius: 2rem;
  font-size: 0.9rem;
  font-weight: 600;
}

.badge-success {
  background: #c6f6d5;
  color: #22543d;
}

.badge-warning {
  background: #feebc8;
  color: #744210;
}

.badge-danger {
  background: #fed7d7;
  color: #742a2a;
}

/* Indicateur de risque */
.risk-indicator {
  text-align: center;
}

.progress-container {
  margin-bottom: 1rem;
}

.progress-bar {
  width: 100%;
  height: 12px;
  background: #edf2f7;
  border-radius: 10px;
  overflow: hidden;
  margin-bottom: 0.5rem;
}

.progress-fill {
  height: 100%;
  border-radius: 10px;
  transition: all 0.5s ease;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.progress-labels {
  display: flex;
  justify-content: space-between;
  font-size: 0.8rem;
  color: #718096;
  font-weight: 500;
}

.risk-level {
  font-size: 1.1rem;
  font-weight: 700;
  margin-top: 0.5rem;
}

/* Statistiques de présence */
.attendance-stats {
  display: flex;
  gap: 1.5rem;
  justify-content: center;
}

.attendance-item {
  text-align: center;
}

.attendance-label {
  display: block;
  font-size: 0.9rem;
  color: #718096;
  margin-bottom: 0.25rem;
}

.attendance-value {
  display: block;
  font-size: 2rem;
  font-weight: 700;
  color: #2d3748;
}

/* Section des facteurs */
.factors-section {
  margin-top: 2rem;
}

.factors-card {
  background: white;
  border-radius: 1.5rem;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  border: 1px solid #e2e8f0;
}

.factors-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 1.5rem;
}

.factors-title {
  font-size: 1.25rem;
  font-weight: 700;
  color: #2d3748;
  margin: 0;
}

.factors-icon {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: linear-gradient(135deg, #9f7aea, #805ad5);
  color: white;
  display: flex;
  align-items: center;
  justify-content: center;
}

/* Liste des facteurs */
.factors-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.factor-item {
  display: flex;
  align-items: center;
  padding: 1rem;
  background: #f7fafc;
  border-radius: 12px;
  border-left: 4px solid;
}

.factor-dot {
  width: 12px;
  height: 12px;
  border-radius: 50%;
  margin-right: 1rem;
}

.health-dot {
  background: #48bb78;
  border-color: #48bb78;
}

.family-dot {
  background: #ed8936;
  border-color: #ed8936;
}

.travel-dot {
  background: #4299e1;
  border-color: #4299e1;
}
.note-dot {
  background: #ec2bc2;
  border-color: #ec2bc2;
}
.absence-dot {
  background: #ddf21c;
  border-color: #ddf21c;
}
.factor-content {
  flex: 1;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.factor-label {
  font-weight: 600;
  color: #4a5568;
}

.factor-value {
  color: #718096;
  font-weight: 500;
}

.no-data {
  text-align: center;
  color: #a0aec0;
  font-style: italic;
  padding: 2rem 0;
}

/* Responsive */
@media (max-width: 768px) {
  .dashboard-container {
    padding: 1rem;
  }
  
  .welcome-title {
    font-size: 2rem;
  }
  
  .cards-grid {
    grid-template-columns: 1fr;
  }
  
  .attendance-stats {
    flex-direction: column;
    gap: 1rem;
  }
  
  .factor-content {
    flex-direction: column;
    align-items: flex-start;
    gap: 0.25rem;
  }
}
</style>