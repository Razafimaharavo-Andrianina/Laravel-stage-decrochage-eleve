<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>
<template>
  
  <div class="min-h-screen flex bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 relative overflow-hidden">
    <!-- Partie gauche : Titre et description -->
    <div class="flex-1 flex flex-col justify-center  items-start px-16 lg:px-20"style="margin-left:150px;">
      <div class="max-w-lg">
        <!-- Titre principal -->
        <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold leading-tight mb-6">
          <span class="bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 bg-clip-text text-transparent">
            Prédiction de<br>Décrochage Scolaire
          </span>
        </h1>

        <!-- Description -->
        <p class="text-lg lg:text-xl text-gray-600 leading-relaxed mb-8">
          Une solution intelligente pour identifier et accompagner les élèves à risque grâce à l'analyse prédictive avancée.
        </p>

        <!-- Points clés -->
        <div class="space-y-3">
          <div class="flex items-center gap-3 text-gray-500">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            <span>Détection précoce des risques</span>
          </div>
          <div class="flex items-center gap-3 text-gray-500">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            <span>Accompagnement personnalisé</span>
          </div>
          <div class="flex items-center gap-3 text-gray-500">
            <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
            </svg>
            <span>Interface intuitive et sécurisée</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Partie droite : Formulaire -->
    <div class="flex-1 flex justify-center items-center px-8 lg:px-12" style="margin-left:-400px;">
      <div class="relative w-full max-w-md">
        <!-- Effet de brillance sur la carte
        <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl blur opacity-30 group-hover:opacity-100 transition duration-1000 group-hover:duration-200"></div>
         -->
        <!-- Carte du formulaire -->
        <div  class="relative w-full px-8 py-10 bg-white/95 backdrop-blur-sm shadow-2xl rounded-2xl border border-white/20" >

          <!--formulaire de login -->
          <slot />

        </div>
      </div>
    </div>

  </div>
</template>