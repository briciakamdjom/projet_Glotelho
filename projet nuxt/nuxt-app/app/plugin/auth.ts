import { useAuthStore } from '@/stores/Auth'
export default defineNuxtPlugin(async () => {
  const authStore = useAuthStore()
  
  // Initialiser l'auth au démarrage de l'app
  await authStore.fetchUser()
})