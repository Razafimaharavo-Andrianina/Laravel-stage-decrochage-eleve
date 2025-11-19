<script setup>
import { ref, onMounted } from 'vue';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';

const showingNavigationDropdown = ref(false);
const eleve = ref({});

// Récupération des infos de l'élève
onMounted(async () => {
  try {
    const { data } = await axios.get('/dashboard-data');
    eleve.value = data;
  } catch (error) {
    console.error('Erreur chargement dashboard :', error);
  }
});
</script>

<template>
  <div class="flex min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <!-- Sidebar -->
    <aside class="  top-5 w-72 bg-gradient-to-b from-blue-900 to-indigo-900 text-white flex flex-col justify-between shadow-xl"style="width: 233px;">
      <div>
        <!-- Profil utilisateur -->
        <div class="fixed top-0 bottom-5 left-10 text-center mt-8 px-6">
          <div class="w-24 h-24 mx-auto bg-gradient-to-br from-blue-500 to-indigo-600 rounded-full flex items-center justify-center text-3xl font-bold shadow-lg border-4 border-white/20">
            {{ $page.props.auth.user.email.charAt(0).toUpperCase() }}
          </div>
          <p class="text-sm text-blue-200 mt-2">
             {{ $page.props.auth.user.email }}
          </p>
          
        </div>

        <!-- Menu -->
        <nav class="fixed  mt-1 px-3.5 top-40 " style="margin-left: -37px;">
          <ul class="space-y-2">
            <li>
              <Link
                :href="route('dashboard')"
                class="flex items-center px-6 py-4 rounded-xl transition-all duration-300 hover:bg-white/10 hover:scale-[1.02] group"
                :class="route().current('dashboard') ? 'bg-white/10 shadow-lg scale-[1.02]' : ''"
              >
                <div class="w-8 h-8 flex items-center justify-center bg-blue-500/20 rounded-lg mr-4 group-hover:bg-blue-400/30 transition-colors">
                  <i class="fa-solid fa-house text-gray-300"></i>
                </div>
                <span class="font-medium text-sm text-gray-200">Accueil</span>
              </Link>
            </li>
            <li>
              <Link
                :href="route('info-perso')"
                class="flex items-center px-6 py-4 rounded-xl transition-all duration-300 hover:bg-white/10 hover:scale-[1.02] group"
                :class="route().current('info-perso') ? 'bg-white/10 shadow-lg scale-[1.02]' : ''"
              >
                <div class="w-8 h-8 flex items-center justify-center bg-green-500/20 rounded-lg mr-4 group-hover:bg-green-400/30 transition-colors">
                  <i class="fa-solid fa-id-card text-gray-300"></i>
                </div>
                <span class="font-medium text-sm text-gray-200">Mon Profil</span>
              </Link>
            </li>
            <li>
              <Link
                :href="route('notes')"
                class="flex items-center px-6 py-4 rounded-xl transition-all duration-300 hover:bg-white/10 hover:scale-[1.02] group"
                :class="route().current('notes') ? 'bg-white/10 shadow-lg scale-[1.02]' : ''"
              >
                <div class="w-8 h-8 flex items-center justify-center bg-green-500/20 rounded-lg mr-4 group-hover:bg-green-400/30 transition-colors">
                  <i class="fa-solid fa-book text-gray-300"></i>
                </div>
                <span class="font-medium text-sm text-gray-200">Séction Note</span>
              </Link>
            </li>

            <li>
              <Link
                :href="route('absences')"
                class="flex items-center px-6 py-4 rounded-xl transition-all duration-300 hover:bg-white/10 hover:scale-[1.02] group"
                :class="route().current('absences') ? 'bg-white/10 shadow-lg scale-[1.02]' : ''"
              >
                <div class="w-8 h-8 flex items-center justify-center bg-green-500/20 rounded-lg mr-4 group-hover:bg-green-400/30 transition-colors">
                  <i class="fa-solid fa-clock text-gray-300"></i>
                </div>
                <span class="font-medium text-sm text-gray-200">Absence et Retard</span>
              </Link>
            </li>

            
          </ul>
        </nav>
      </div>

      
    </aside>

    <!-- Contenu principal -->
    <main class="flex-1 p-8 overflow-y-auto pt-[50px]">
       <header
  class="fixed top-2  right-7 z-[999] 
  flex items-center justify-between bg-white/80 backdrop-blur-sm
  rounded-2xl shadow-md px-6 py-4 mb-6 border border-gray-100"
style="width: 1250px;"> 
  <!-- Logo -->
  <div class="flex items-center gap-3">
    <img src="/images/men-logo.jpg" alt="Logo" class="w-[90px] h-[80px]object-contain rounded-lg" />
     <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">
      {{ eleve.matricule }}||{{ eleve.nom }} {{ eleve.prenom }}
    </h1>
  </div>


  <!-- Actions -->
  <div class="flex flex-col gap-2 items-end">
    <!-- Profil -->
    <Link
      :href="route('profile.edit')"
      class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-xl shadow hover:shadow-lg transition-all duration-300 hover:scale-105"
    >
      <i class="fa-solid fa-user-circle text-sm"></i>
      <span class="text-sm font-medium">Compte</span>
    </Link>

    <!-- Déconnexion -->
    <Link
      method="post"
      href="/logout"
      as="button"
      class="flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-xl shadow hover:shadow-lg transition-all duration-300 hover:scale-105"
    >
      <i class="fa-solid fa-right-from-bracket text-sm"></i>
      <span class="text-sm font-medium">Déconnexion</span>
    </Link>
  </div>
</header>


      <!-- Zone de contenu 
      <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100 transition-all duration-300 hover:shadow-2xl">-->
      <div style="margin-top: 13%;">
        <slot />
      </div>
      
    </main>
  </div>
</template>

<style>
@import "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css";

/* Animation douce pour le chargement */
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from, .fade-leave-to {
  opacity: 0;
}

/* Scrollbar personnalisée */
::-webkit-scrollbar {
  width: 6px;
}

::-webkit-scrollbar-track {
  background: #f1f1f1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb {
  background: #c1c1c1;
  border-radius: 10px;
}

::-webkit-scrollbar-thumb:hover {
  background: #a8a8a8;
}
a:link{
  text-decoration: none;
}
</style>