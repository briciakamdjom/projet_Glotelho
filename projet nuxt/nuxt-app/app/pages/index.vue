<script setup>
// On utilise le layout blank pour ne pas afficher le header/sidebar habituel
definePageMeta({
  layout: 'blank'
});
</script>

<template>
  <div class="min-h-screen bg-slate-50 flex flex-col items-center justify-center px-6 relative overflow-hidden">
    
    <div class="absolute -top-24 -left-24 w-96 h-96 bg-indigo-100 rounded-full blur-3xl opacity-50"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-blue-100 rounded-full blur-3xl opacity-50"></div>

    <div class="max-w-2xl text-center z-10">
      <span class="inline-block px-4 py-1.5 mb-6 text-sm font-semibold tracking-wide text-indigo-600 uppercase bg-indigo-50 rounded-full">
        Gestion de recouvrement 2.0
      </span>

      <h1 class="text-5xl md:text-6xl font-extrabold text-slate-900 mb-6 tracking-tight">
        Bienvenue sur <span class="text-indigo-600">RecoverPro</span>
      </h1>

      <p class="text-lg md:text-xl text-slate-600 mb-10 leading-relaxed">
        Gerer vos recouvrements et suivre vos créances en toute simplicite.
      </p>

      <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
        <NuxtLink 
          to="/register" 
          class="w-full sm:w-auto px-8 py-4 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:-translate-y-1 transition-all duration-200 text-center"
        >
          Créer un compte
        </NuxtLink>
        
        <NuxtLink 
          to="/login" 
          class="w-full sm:w-auto px-8 py-4 bg-white text-slate-700 font-bold rounded-xl border border-slate-200 hover:bg-slate-50 hover:border-slate-300 transition-all duration-200 text-center"
        >
          Se connecter
        </NuxtLink>
      </div>

      <p class="mt-12 text-sm text-slate-400 flex items-center justify-center gap-2">
        <span class="flex -space-x-2">
          <span class="w-6 h-6 rounded-full bg-slate-200 border-2 border-white"></span>
          <span class="w-6 h-6 rounded-full bg-slate-300 border-2 border-white"></span>
          <span class="w-6 h-6 rounded-full bg-slate-400 border-2 border-white"></span>
        </span>
        Rejoignez plus de 500 entreprises aujourd'hui.
      </p>
    </div>
  </div>
</template>

<style scoped>
/* Animation légère d'apparition */
.max-w-2xl {
  animation: fadeIn 0.8s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>