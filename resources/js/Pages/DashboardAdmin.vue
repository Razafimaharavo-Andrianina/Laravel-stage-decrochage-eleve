<template>
  <AdminLayout>
    <div class="p-8 bg-gradient-to-br from-gray-50 via-white to-blue-50 min-h-screen">

      <!-- Main Content Grid -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Profile Growth Section -->
          <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Informations Générales</h2>
              <p class="text-ml font-bold text-gray-800 mb-4">Niveau de rique décrochage</p>
             <!-- Statistiques principales -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-10">
    
        <div class="stat-card gradient-red">
          <div>
            <h3>Risque élevé</h3>
            <p>{{ stats.risqueEleveCount }}</p>
          </div>
          <i class="fas fa-exclamation-triangle icon"></i>
        </div>

        <div class="stat-card gradient-yellow">
          <div>
            <h3>Risque moyen</h3>
            <p>{{ stats.risqueMoyenCount }}</p>
          </div>
          <i class="fas fa-exclamation-circle icon"></i>
        </div>

        <div class="stat-card gradient-green">
          <div>
            <h3>Risque faible</h3>
            <p>{{ stats.risqueFaibleCount }}</p>
          </div>
          <i class="fas fa-check-circle icon"></i>
        </div>
      </div>
      <p class="text-ml font-bold text-gray-800 mb-4">Généralité</p>
            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
              <!-- Stat Card 1 -->
              <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl p-4 text-white shadow-lg">
                <div class="text-center">
                  <h3 class="text-blue-100 ">Élèves Total</h3>
                  <p class="text-3xl font-bold text-grey-600">{{ stats.elevesCount }}</p>
                  
                </div>
              </div>

              <!-- Stat Card 2 -->
              <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl p-4 text-white shadow-lg">
                <div>
                  <h3 class="text-lg font-semibold text-gray-800">Taux de réussite</h3>
                  <p class="text-3xl font-bold text-gry-600">{{ stats.tauxReussite }}%</p>
                </div>
              </div>

              <!-- Stat Card 3 -->
              <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl p-4 text-white shadow-lg">
                <div>
                  <h3 class="text-lg font-semibold text-gray-800">Taux de présence</h3>
                  <p class="text-3xl font-bold text-gray-800">{{ stats.engagement }}%</p>
                </div>
              </div>
            </div>
          </div>


          <!-- Your existing chart section -->
          <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="card-header">
              <h3>Distribution des niveaux de risque</h3>
              <i class="fa-solid fa-chart-pie text-indigo-400 text-xl"></i>
            </div>
            <div class="h-64">
              <canvas id="riskChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-6">
          <!-- Enhanced Actions rapides -->
          <div class="bg-white rounded-2xl shadow-lg p-6 border border-gray-100">
            <div class="card-header">
              <h3 class="text-lg font-semibold text-gray-800">Actions Rapides</h3>
              <i class="fa-solid fa-bolt text-yellow-500 text-xl"></i>
            </div>

            <div class="space-y-4">
              <Link :href="route('ajout-eleve')" class="quick-action-btn bg-gradient-to-r from-blue-500 to-blue-600">
                <div class="flex items-center justify-between w-full">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                      <i class="fas fa-user-plus text-white text-sm"></i>
                    </div>
                    <span class="text-white font-medium">Ajouter un élève</span>
                  </div>
                  <i class="fa-solid fa-arrow-right text-white/70 text-sm"></i>
                </div>
              </Link>

              <Link :href="route('admin.predictions')" class="quick-action-btn bg-gradient-to-r from-purple-500 to-purple-600">
                <div class="flex items-center justify-between w-full">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                      <i class="fa-solid fa-chart-line text-white text-sm"></i>
                    </div>
                    <span class="text-white font-medium">Prédictions</span>
                  </div>
                  <i class="fa-solid fa-arrow-right text-white/70 text-sm"></i>
                </div>
              </Link>

              <Link :href="route('admin.eleves')" class="quick-action-btn bg-gradient-to-r from-green-500 to-green-600">
                <div class="flex items-center justify-between w-full">
                  <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                      <i class="fa-solid fa-clipboard-user text-white text-sm"></i>
                    </div>
                    <span class="text-white font-medium">Liste des élèves</span>
                  </div>
                  <i class="fa-solid fa-arrow-right text-white/70 text-sm"></i>
                </div>
              </Link>
            </div>
          </div>
        </div>
      </div>

      <!-- Your existing statistics cards (hidden but functional) -->
      <div class="hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
          <div class="stat-card gradient-blue">
            <div>
              <h3>Nombre d'élèves</h3>
              <p>{{ stats.elevesCount }}</p>
            </div>
            <i class="fas fa-user-graduate icon"></i>
          </div>

          <div class="stat-card gradient-red">
            <div>
              <h3>Risque élevé</h3>
              <p>{{ stats.risqueEleveCount }}</p>
            </div>
            <i class="fas fa-exclamation-triangle icon"></i>
          </div>

          <div class="stat-card gradient-yellow">
            <div>
              <h3>Risque moyen</h3>
              <p>{{ stats.risqueMoyenCount }}</p>
            </div>
            <i class="fas fa-exclamation-circle icon"></i>
          </div>

          <div class="stat-card gradient-green">
            <div>
              <h3>Risque faible</h3>
              <p>{{ stats.risqueFaibleCount }}</p>
            </div>
            <i class="fas fa-check-circle icon"></i>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import Chart from 'chart.js/auto';
import axios from 'axios';
import { Link } from '@inertiajs/vue3';

const stats = ref({
  usersCount: 0,
  elevesCount: 0,
  redoubleCount: 0,
  risqueEleveCount: 0,
  risqueMoyenCount: 0,
  risqueFaibleCount: 0,
});

const loadDashboard = async () => {
  try {
    const res = await axios.get('/admin/dashboard-stats');
    stats.value = res.data.stats;

    const ctx = document.getElementById('riskChart').getContext('2d');
    new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['Faible', 'Moyen', 'Élevé'],
        datasets: [
          {
            data: [
              stats.value.risqueFaibleCount,
              stats.value.risqueMoyenCount,
              stats.value.risqueEleveCount,
            ],
            backgroundColor: ['#10B981', '#F59E0B', '#EF4444'],
            borderWidth: 0,
          },
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: { padding: 16, usePointStyle: true },
          },
        },
        cutout: '70%',
      },
    });
  } catch (err) {
    console.error('Erreur dashboard:', err);
  }
};

onMounted(() => loadDashboard());
</script>

<style scoped>
/* Cartes de statistiques */
.stat-card {
  padding: 1.5rem;
  border-radius: 1rem;
  color: white;
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}
.stat-card:hover {
  transform: scale(1.02);
  box-shadow: 0 15px 25px -5px rgba(0, 0, 0, 0.15);
}
.stat-card h3 {
  font-weight: 500;
  opacity: 0.8;
}
.stat-card p {
  font-size: 1.875rem;
  font-weight: 700;
  margin-top: 0.5rem;
}
.stat-card .icon {
  font-size: 2rem;
  opacity: 0.8;
}

/* Dégradés des cartes */
.gradient-blue {
  background: linear-gradient(to right, #3b82f6, #4f46e5);
}
.gradient-red {
  /*background: linear-gradient(to right, #ef4444, #e11d48);*/
  background: linear-gradient(to right, #ef4444, #da6d6d);
}
.gradient-yellow {
  /*background: linear-gradient(to right, #f59e0b, #fbbf24);*/
  background: linear-gradient(to right, #f59f0b, #e4a553);
}
.gradient-green {
  background: linear-gradient(to right, #10b981, #0d9488);
}

/* Cartes blanches */
.chart-card {
  background-color: white;
  border-radius: 1rem;
  padding: 2rem;
  border: 1px solid #f3f4f6;
  box-shadow: 0 8px 16px -6px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease;
}
.chart-card:hover {
  box-shadow: 0 10px 25px -8px rgba(0, 0, 0, 0.15);
}

.card-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 1.5rem;
}
.card-header h3 {
  font-size: 1.125rem;
  font-weight: 600;
  color: #374151;
}

/* Enhanced Quick Action Buttons */
.quick-action-btn {
  display: block;
  padding: 1rem 1.25rem;
  border-radius: 0.75rem;
  color: white;
  text-decoration: none;
  transition: all 0.3s ease;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.quick-action-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 15px rgba(0, 0, 0, 0.2);
}

/* Original action buttons (kept for compatibility) */
.action-btn {
  width: 100%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
  padding: 0.75rem 1.5rem;
  border-radius: 0.75rem;
  color: white;
  font-weight: 600;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  background: linear-gradient(to right, #3b82f6, #4f46e5);
  transition: all 0.3s ease;
}
.action-btn:hover {
  opacity: 0.9;
  transform: scale(1.02);
}

.action-link {
  width: 100%;
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.75rem 1.5rem;
  border-radius: 0.75rem;
  font-weight: 500;
  border: 1px solid #e5e7eb;
  transition: all 0.2s ease;
}
.action-link.red {
  color: #ef4444;
}
.action-link.red:hover {
  background-color: #fef2f2;
}
.action-link.indigo {
  color: #4f46e5;
}
.action-link.indigo:hover {
  background-color: #eef2ff;
}
</style>