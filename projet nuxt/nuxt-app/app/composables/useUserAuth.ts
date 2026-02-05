import { useAuthStore } from '@/stores/Auth'
import { computed } from 'vue'
import { useRouter } from '#app'

export const useUserAuth = () => {
  const auth = useAuthStore()
  const router = useRouter()

  if (import.meta.client && !auth.user) {
    auth.fetchUser()
  }

  const login = (email: string, password: string) => auth.login({ email, password })
  const register = (data: { name: string; email: string; password: string; password_confirmation: string }) =>
    auth.register(data)
  const logout = async () => {
    auth.logout()
    await router.push('/login')
  }

  return {
    user: computed(() => auth.user),
    isAuthenticated: computed(() => auth.user !== null),
    login,
    register,
    logout
  }
}
