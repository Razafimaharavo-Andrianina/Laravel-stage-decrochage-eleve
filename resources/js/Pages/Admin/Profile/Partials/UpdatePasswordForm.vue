<script setup>
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const passwordInput = ref(null);
const currentPasswordInput = ref(null);

const form = useForm({
    current_password: '',
    password: '',
    password_confirmation: '',
});

const updatePassword = () => {
    form.put(route('password.update'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
        onError: () => {
            if (form.errors.password) {
                form.reset('password', 'password_confirmation');
                passwordInput.value.focus();
            }
            if (form.errors.current_password) {
                form.reset('current_password');
                currentPasswordInput.value.focus();
            }
        },
    });
};
</script>

<template>
    <section class="bg-white p-8 rounded-2xl shadow-lg transition-all duration-300 hover:shadow-xl border border-gray-100">
        <header class="border-b pb-4 mb-6">
            <h2 class="text-2xl font-semibold text-indigo-700 flex items-center gap-2">
                <i class="fas fa-lock text-indigo-500 text-3xl"></i>
               Mettre à jour votre mots de passe 
            </h2>

            <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                Utiliser un mots de passe avec au moins 8 caractères 
            </p>
        </header>

        <form @submit.prevent="updatePassword" class="mt-6 space-y-6">
            <!-- Mot de passe actuel -->
            <div>
                <InputLabel for="current_password" value="Mot de passe actuel" class="text-gray-700 font-medium" />

                <TextInput
                    id="current_password"
                    ref="currentPasswordInput"
                    v-model="form.current_password"
                    type="password"
                    class="mt-2 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm transition-all duration-200"
                    autocomplete="current-password"
                />

                <InputError :message="form.errors.current_password" class="mt-2 text-red-600 text-sm" />
            </div>

            <!-- Nouveau mot de passe -->
            <div>
                <InputLabel for="password" value="Nouveau mot de passe" class="text-gray-700 font-medium" />

                <TextInput
                    id="password"
                    ref="passwordInput"
                    v-model="form.password"
                    type="password"
                    class="mt-2 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm transition-all duration-200"
                    autocomplete="new-password"
                />

                <InputError :message="form.errors.password" class="mt-2 text-red-600 text-sm" />
            </div>

            <!-- Confirmation du mot de passe -->
            <div>
                <InputLabel for="password_confirmation" value="Confirmation du mot de passe" class="text-gray-700 font-medium" />

                <TextInput
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    type="password"
                    class="mt-2 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-lg shadow-sm transition-all duration-200"
                    autocomplete="new-password"
                />

                <InputError :message="form.errors.password_confirmation" class="mt-2 text-red-600 text-sm" />
            </div>

            <!-- Bouton de sauvegarde -->
            <div class="flex items-center  justify-content-center gap-4">
                <PrimaryButton
                    :disabled="form.processing"
                    class="px-6 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg shadow-md transition-all duration-300"
                >
                    Enregistrer les modifications
                </PrimaryButton>

                <Transition
                    enter-active-class="transition ease-in-out"
                    enter-from-class="opacity-0"
                    leave-active-class="transition ease-in-out"
                    leave-to-class="opacity-0"
                >
                    <p v-if="form.recentlySuccessful" class="text-sm text-green-600 font-medium animate-pulse">✓ Mots de passe modifier avec succé</p>
                </Transition>
            </div>
        </form>
    </section>
</template>
