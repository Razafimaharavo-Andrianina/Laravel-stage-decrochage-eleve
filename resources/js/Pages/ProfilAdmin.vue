<script setup>
import { ref } from 'vue'
import { useForm, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

defineOptions({ layout: AdminLayout })

// Données du user passées depuis Laravel (dans Inertia::render)
const props = defineProps({
  user: Object,
  status: String,
})

// Formulaire avec Inertia
const form = useForm({
  name: props.user.name,
  email: props.user.email,
})

const updateProfile = () => {
  form.patch(route('profile.update'), {
    preserveScroll: true,
  })
}
</script>

<template>
  <div class="max-w-2xl mx-auto bg-white shadow rounded-xl p-6">
    <h1 class="text-2xl font-semibold mb-4">Profil Administrateur</h1>

    <!-- Message de succès -->
    <div v-if="status === 'profile-updated'" class="alert alert-success mb-3">
      Profil mis à jour avec succès ✅
    </div>

    <form @submit.prevent="updateProfile">
      <div class="mb-4">
        <label class="form-label">Nom</label>
        <input
          v-model="form.name"
          type="text"
          class="form-control"
          :class="{ 'is-invalid': form.errors.name }"
        />
        <div v-if="form.errors.name" class="invalid-feedback">{{ form.errors.name }}</div>
      </div>

      <div class="mb-4">
        <label class="form-label">Email</label>
        <input
          v-model="form.email"
          type="email"
          class="form-control"
          :class="{ 'is-invalid': form.errors.email }"
        />
        <div v-if="form.errors.email" class="invalid-feedback">{{ form.errors.email }}</div>
      </div>

      <div class="flex justify-between items-center">
        <button
          type="submit"
          class="btn btn-primary"
          :disabled="form.processing"
        >
          Sauvegarder
        </button>

        <Link :href="route('logout')" method="post" as="button" class="btn btn-danger">
          Déconnexion
        </Link>
      </div>
    </form>
  </div>
</template>
