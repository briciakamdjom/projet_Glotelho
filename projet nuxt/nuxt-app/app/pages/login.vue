<script setup lang="ts">
import { ref } from 'vue'
import { useRouter, navigateTo } from '#imports'
import { useAuthStore } from '~/stores/Auth'

const auth = useAuthStore()
const router = useRouter()

interface LoginForm {
  email: string
  password: string
}

const form = ref<LoginForm>({
  email: '',
  password: '',
})

const submitLogin = async () => {
  console.log('Tentative de connexion', form.value)

  // Appel au store Pinia
  const success = await auth.login({
    email: form.value.email,
    password: form.value.password,
  })

  if (success) {
    // Redirection vers dashboard si connexion réussie
    navigateTo('/dashboard')
  } else {
    console.log('Erreur de connexion', auth.errors)
  }
}
definePageMeta({
  layout: false
})
</script>

<template>
  <LoginForm />
  <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md">
      
      <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-gray-900">🔐 Connexion</h1>
        <p class="text-gray-600 mt-2">Bienvenue ! Connectez-vous à votre compte</p>
      </div>

      <!-- Message d'erreur général -->
      <div v-if="auth.errors.general" class="mb-4 p-3 bg-red-50 border border-red-200 rounded-lg">
        <p class="text-sm text-red-600">{{ auth.errors.general[0] }}</p>
      </div>

      <!-- Formulaire de connexion -->
      <form @submit.prevent="submitLogin" class="space-y-4">
        
        <!-- Email -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
          <input 
            v-model="form.email"
            type="email" 
            placeholder="votre@email.com"
            required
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
            required
            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition"
            :class="{'border-red-500': auth.errors.password}"
          />
          <p v-if="auth.errors.password" class="text-xs text-red-600 mt-1">{{ auth.errors.password[0] }}</p>
        </div>

        <!-- Lien mot de passe oublié -->
        <div class="text-right">
          <NuxtLink to="/forgot-password" class="text-sm text-blue-600 hover:underline">
            Mot de passe oublié ?
          </NuxtLink>
        </div>

        <button 
          type="submit" 
          :disabled="auth.loading"
          class="w-full py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed transition font-medium shadow-md"
        >
          {{ auth.loading ? 'Connexion en cours...' : 'Se connecter' }}
        </button>
      </form>

      <!-- Lien vers register -->
      <div class="mt-8 pt-4 border-t border-gray-100 text-center">
        <p class="text-sm text-gray-600">
          Pas encore de compte ?
          <NuxtLink to="/register" class="text-blue-600 hover:underline font-semibold transition">
            S'inscrire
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
      <!-- Tu peux ajouter ton bouton GitHub ici -->

    </div>
  </div>
</template>
