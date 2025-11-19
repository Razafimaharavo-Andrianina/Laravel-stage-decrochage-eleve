<template>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100 py-8 px-4">
      <div class="max-w-lg mx-auto">
        <!-- Bouton de retour amélioré -->
        <button class="back-btn mb-6 flex items-center text-gray-600 hover:text-blue-600 transition-colors group" @click="$inertia.visit('/admin/eleves')">
          <div class="flex items-center justify-center w-8 h-8 bg-white rounded-full shadow-sm group-hover:bg-blue-50 transition-colors mr-2">
            <i class="fas fa-arrow-left text-sm group-hover:text-blue-600 transition-colors"></i>
          </div>
          <span class="font-medium">Retour à la liste</span>
        </button>

        <!-- Carte principale du formulaire -->
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
          <!-- En-tête avec dégradé -->
          <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-7 py-2 text-center">
            <div class="w-16 h-16 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto ">
              <i class="fas fa-user-plus "></i>
            </div>
            <p class="text-blue-100 opacity-90">Remplissez les informations de l'élève</p>
          </div>
          <!-- Message de succès -->
          <div v-if="success" class="mx-8 mb-8 p-4 bg-emerald-50 border border-emerald-200 rounded-xl" style="margin-top: 10px;">
            <div class="flex items-center text-emerald-700">
              <i class="fas fa-check-circle mr-2 text-emerald-500"></i>
              <span class="font-medium">{{ success }}</span>
            </div>
          </div>
          <!-- Formulaire -->
          <form @submit.prevent="submit" class="p-8 space-y-6">
            <!-- Nom -->
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                Nom <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-user text-gray-400"></i>
                </div>
                <input
                  v-model="name"
                  type="text"
                  required
                  placeholder="Nom de l'élève"
                  class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white"
                >
              </div>
            </div>
            
            <!-- Email -->
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                Email <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-envelope text-gray-400"></i>
                </div>
                <input
                  v-model="email"
                  type="email"
                  required
                  placeholder="email@exemple.com"
                  class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white"
                >
              </div>
              <p v-if="errors.email" class="text-red-500 text-sm mt-1 flex items-center">
                <i class="fas fa-exclamation-circle mr-1"></i>
                cette adresse email est déja utilisé par un autre utilisateur
              </p>
            </div>
            <!-- Matricule 
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                Matricule <span class="text-gray-500 text-sm">(optionnel)</span>
              </label>
              <input
                v-model="matricule"
                type="text"
                placeholder="Ex: MAT2025-001"
                class="w-full pl-3 pr-4 py-3 border border-gray-200 rounded-xl bg-gray-50"
              >
            </div>-->
            <!-- Mot de passe -->
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                Mot de passe <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input
                  v-model="password"
                  type="password"
                  required
                  placeholder="••••••••"
                  class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white"
                >
              </div>
              <p v-if="errors.password" class="text-red-500 text-sm mt-1 flex items-center">
                <i class="fas fa-exclamation-circle mr-1"></i>
                {{ errors.password[0] }}
              </p>
            </div>

            <!-- Confirmation mot de passe -->
            <div class="space-y-2">
              <label class="block text-sm font-semibold text-gray-700">
                Confirmer le mot de passe <span class="text-red-500">*</span>
              </label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-gray-400"></i>
                </div>
                <input
                  v-model="password_confirmation"
                  type="password"
                  required
                  placeholder="••••••••"
                  class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white"
                >
              </div>
            </div>

            <!-- Bouton de soumission -->
            <button
              type="submit"
              class="w-full bg-gradient-to-r from-blue-600 to-indigo-700 text-white py-4 rounded-xl font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center group"
            >
              <span class="mr-2">Ajouter un élève </span>
              <i class="fas fa-plus-circle group-hover:scale-110 transition-transform duration-200"></i>
            </button>
          </form>

          
        </div>
      </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue';
defineOptions({ layout: AdminLayout });
const name = ref('')
const email = ref('')
const password = ref('')
const password_confirmation = ref('')
const success = ref('')
const errors = ref({})
const matricule = ref('')

const submit = async () => {
  errors.value = {}
  success.value = ''
  try {
    const response = await axios.post('/admin/users', {
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
      matricule: matricule.value
    })
    success.value = 'élève ajouter avec succès !'
    // Reset formulaire
    name.value=''
    email.value = ''
    password.value = ''
    password_confirmation.value = ''
  } catch (err) {
    if (err.response && err.response.status === 422) {
      // Validation errors
      errors.value = err.response.data.errors
    } else {
      console.error(err)
    }
  }
}
</script>

<style scoped>
/* Styles pour les animations supplémentaires */
.back-btn {
  transition: all 0.3s ease;
}

.back-btn:hover {
  transform: translateX(-2px);
}

/* Style pour les icônes Font Awesome */
.fas {
  font-size: 0.875rem;
}
</style>