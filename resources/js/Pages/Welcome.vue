<template>
    <Head title="Bienvenue" />

    <div class="relative min-h-screen flex items-center justify-center overflow-hidden">

        <!-- Image de fond très mise en valeur -->
        <div
            class="absolute inset-0 bg-cover bg-center bg-no-repeat transform scale-110"
            :style="{ backgroundImage: `url('/images/men-profil.jpg')` }"
        ></div>


        <!-- Vignettes légères pour guider le regard -->
        <div class="absolute inset-0 bg-gradient-to-t from-black/15 via-transparent to-black/5"></div>

        <!-- Contenu principal -->
        <div class="relative z-10 text-center max-w-4xl px-6">
            
            <!-- Carte de contenu avec effet glassmorphisme léger -->
            <div style="background-color: whitesmoke;" class=" rounded-3xl p-8 md:p-12 border border-white/20 shadow-2xl">

                <!-- Titre principal avec gradient élégant -->
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-tight mb-6">
                    <span class="bg-gradient-to-r from-blue-700 via-purple-700 to-indigo-700 bg-clip-text text-transparent drop-shadow-2xl">
                        Système de Prédiction de<br>Décrochage Scolaire
                    </span>
                </h1>

                <!-- Description -->
                <p class="text-lg md:text-xl text-black/90 leading-relaxed mb-8 font-medium drop-shadow-lg max-w-2xl mx-auto">
                    Accéder à votre espace personnel pour gérer vos informations académiques et suivre votre niveau potentiel de risque de décrochage  
                </p>
                <!-- Boutons -->
                <div class="flex flex-col sm:flex-row justify-center gap-4">

                    <!-- Si déjà connecté -->
                    <Link
                        v-if="auth?.user"
                        :href="route('dashboard')"
                        class="group relative px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 via-purple-500 to-indigo-500 text-gray-900 font-bold shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:scale-105 flex items-center justify-center gap-3 overflow-hidden border border-white/30"
                    >
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-blue-100/50 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                        <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                        </svg>
                        <span class="relative z-10">Accéder au Tableau de Bord</span>
                    </Link>

                    <!-- Sinon, boutons login/register -->
                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="group relative px-8 py-4 rounded-2xl bg-gradient-to-r from-blue-500 via-purple-500 to-indigo-500 text-gray-900 font-bold shadow-2xl hover:shadow-3xl transition-all duration-500 transform hover:scale-105 flex items-center justify-center gap-3 overflow-hidden border border-white/30"
                        >
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-indigo-100/50 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                            <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                            </svg>
                            <span class="relative z-10">Connexion</span>
                        </Link>

                        <!--<Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="group relative px-8 py-4 rounded-2xl bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-bold shadow-2xl hover:shadow-3xl transition-all duration-300 transform hover:scale-105 hover:from-indigo-700 hover:to-indigo-800 flex items-center justify-center gap-3 overflow-hidden"
                        >
                            <div class="absolute inset-0 bg-white/10 transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                            <svg class="w-5 h-5 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                            </svg>
                            <span class="relative z-10">Créer un compte</span>
                        </Link>-->
                    </template>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link } from "@inertiajs/vue3";

defineProps({
    auth: Object,
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<style>
/* Animation de l'effet shimmer amélioré */
.group:hover .absolute {
    animation: shimmer 1.2s ease-in-out;
}

@keyframes shimmer {
    0% {
        transform: skewX(-12deg) translateX(-100%);
    }
    100% {
        transform: skewX(-12deg) translateX(200%);
    }
}

/* Amélioration du rendu des textes */
h1 {
    text-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
}

/* Ombres portées améliorées */
.shadow-3xl {
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
}

/* Optimisation des performances */
* {
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}

/* Animation subtile pour les cartes de features */
.flex.items-center.gap-4 {
    transition: all 0.3s ease;
}

.flex.items-center.gap-4:hover {
    transform: translateY(-2px);
    background: rgba(255, 255, 255, 0.1) !important;
}
</style>