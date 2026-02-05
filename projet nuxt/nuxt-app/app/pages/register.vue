<script setup lang="ts">
import axios from 'axios'

const auth = useAuthStore()

definePageMeta({
  layout: false
})

interface User {
  id: number
  name: string
  email: string
}

interface RegisterForm {
  name: string
  email: string
  password: string
  password_confirmation: string
}

const form = ref<RegisterForm>({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

const submitRegister = async () => {
  console.log('Clic sur inscription', form.value)

  const success = await auth.register(form.value)

  if (success) {
    navigateTo('/login')
  }
}
const handleRegister = async () => {
  try {
    // 1. On demande au backend de nous envoyer le cookie CSRF (Set-Cookie)
    await axios.get('/sanctum/csrf-cookie', { withCredentials: true });

    // 2. Ensuite on fait le POST
    const response = await axios.post<{ user: User; message: string }>(
      '/register',
      form.value,
      { withCredentials: true } // INDISPENSABLE pour renvoyer les cookies
    );
    
    console.log(response.data.message);
  } catch (error) {
    console.error(error);
  }
};
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
      
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">📝 Inscription</h1>
        <p class="text-gray-600 mt-2">Créez votre compte en quelques secondes</p>
      </div>

      <!-- Formulaire d'inscription -->
      <form @submit.prevent="submitRegister" class="space-y-4">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        <!-- Nom complet -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Nom complet</label>
          <input 
            v-model="form.name"
            type="text" 
            placeholder="Jean Dupont"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
            :class="{'border-red-500': auth.errors.name}"
          />
          <p v-if="auth.errors.name" class="text-xs text-red-600 mt-1">{{ auth.errors.name[0] }}</p>
        </div>

        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
          <input 
            v-model="form.email"
            type="email" 
            placeholder="votre@email.com"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
            :class="{'border-red-500': auth.errors.email}"
          />
          <p v-if="auth.errors.email" class="text-xs text-red-600 mt-1">{{ auth.errors.email[0] }}</p>
        </div>

        <!-- Mot de passe -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Mot de passe</label>
          <input 
            v-model="form.password"
            type="password" 
            placeholder="••••••••"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
            :class="{'border-red-500': auth.errors.password}"
          />
          <p v-if="auth.errors.password" class="text-xs text-red-600 mt-1">{{ auth.errors.password[0] }}</p>
        </div>

        <!-- Confirmation mot de passe -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Confirmer le mot de passe</label>
          <input 
            v-model="form.password_confirmation"
            type="password" 
            placeholder="••••••••"
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
          />
          <p v-if="auth.errors.password_confirmation" class="text-xs text-red-600 mt-1">{{ auth.errors.password_confirmation[0] }}</p>
        </div>

        <button 
          type="submit" 
          :disabled="auth.loading"
          class="w-full py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition font-medium shadow-md"
        >
          {{ auth.loading ? 'Création du compte...' : 'S\'inscrire' }}
        </button>
      </form>

      <!-- Lien vers login -->
      <div class="mt-8 pt-4 border-t border-gray-100 text-center">
        <p class="text-sm text-gray-600">
          Déjà inscrit ?
          <NuxtLink to="/login" class="text-blue-600 hover:underline font-semibold transition">
            Se connecter
          </NuxtLink>
        </p>
      </div>

      <!-- Séparateur OU -->
      <div class="mt-6 flex items-center justify-center">
        <div class="w-full border-t border-gray-300"></div>
        <span class="px-2 text-gray-500 text-sm">OU</span>
        <div class="w-full border-t border-gray-300"></div>
      </div>

      <!-- Authentification GitHub -->
      <div class="mt-4">
        <a
          href="/auth/github"
          class="w-full inline-flex items-center justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50"
        >
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
            <path fill-rule="evenodd" d="M10 0C4.477 0 0 4.477 0 10c0 4.418 2.866 8.165 6.839 9.48.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.604-3.37-1.341-3.37-1.341-.454-1.157-1.11-1.464-1.11-1.464-.908-.62.068-.608.068-.608 1.004.07 1.531 1.033 1.531 1.033.89 1.528 2.336 1.087 2.903.832.09-.645.35-1.087.636-1.338-2.22-.253-4.555-1.11-4.555-4.943 0-1.091.39-1.984 1.03-2.686-.104-.253-.446-1.27.098-2.651 0 0 .84-.27 2.75 1.025A9.742 9.742 0 0110 5.405c.85.004 1.705.115 2.504.337 1.908-1.295 2.748-1.025 2.748-1.025.542 1.381.2 2.398.1 2.651.64 0.702 1.03 1.595 1.03 2.686 0 3.84-2.339 4.686-4.568 4.945.359.309.678.92.678 1.855 0 1.338-.012 2.417-.012 2.747 0 .267.18.577.688.48A9.957 9.957 0 0020 10c0-5.523-4.477-10-10-10z" clip-rule="evenodd" />
          </svg>
          Continuer avec GitHub
        </a>
      </div>

    </div>
  </div>
</template>
