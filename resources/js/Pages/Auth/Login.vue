<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>
<template>
     
    <GuestLayout>
        <Head title="Log in" />

        <!-- Logo centré et moderne -->
        <div class="flex justify-center mb-6">
            <img src="/images/men-logo.jpg" alt="Logo" class="h-24 w-auto rounded-full shadow-xl" />
        </div>

        <div v-if="status" class="mb-4 font-medium text-sm text-green-600 text-center">
            {{ status }}
        </div>

        <!-- Formulaire modernisé -->
        <form @submit.prevent="submit" class="bg-white shadow-lg rounded-xl p-6 sm:p-8 max-w-md mx-auto">
            <div>
                <InputLabel for="email" value="Email" />

                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                    v-model="form.email"
                    required
                    autofocus
                    autocomplete="username"
                />

                <InputError class="mt-2 text-red-500" :message="form.errors.email" />
            </div>

            <div class="mt-4">
                <InputLabel for="password" value="Mots de passe " />

                <TextInput
                    id="password"
                    type="password"
                    class="mt-1 block w-full border-gray-300 rounded-md focus:ring-indigo-500 focus:border-indigo-500"
                    v-model="form.password"
                    required
                    autocomplete="current-password"
                />

                <InputError class="mt-2 text-red-500" :message="form.errors.password" />
            </div>
          <div class="form-options mt-6">
                    <label class="remember-me">
                    <Checkbox name="remember" v-model:checked="form.remember"/>
                    <span class="remember-text">Se souvenir de moi</span>
                    </label>
                </div>
            <div class="flex items-center justify-center mt-6">
                
                <PrimaryButton 
                    class="ms-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg transition-all duration-200 ease-in-out"
                    :class="{ 'opacity-25': form.processing }" 
                    :disabled="form.processing"
                >
                    Se connecter
                </PrimaryButton>
            </div>
        </form>
    </GuestLayout>
</template>
