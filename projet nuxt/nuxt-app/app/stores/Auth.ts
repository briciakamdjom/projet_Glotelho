import { defineStore } from 'pinia'

interface User {
  id: number
  name: string
  email: string
  email_verified_at: string | null
  created_at: string
  updated_at: string
}

interface RegisterForm {
  name: string
  email: string
  password: string
  password_confirmation: string
}

interface LoginForm {
  email: string
  password: string
}

interface ValidationErrors {
  [key: string]: string[]
}

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: null as User | null,
    loading: false,
    errors: {} as ValidationErrors
  }),

  getters: {
    isAuthenticated: (state) => !!state.user
  },

  actions: {
    clearErrors() {
      this.errors = {}
    },

    async initCsrf() {
      const config = useRuntimeConfig()
      await $fetch(`${config.public.apiUrl}/sanctum/csrf-cookie`, {
        credentials: 'include'
      })
    },

    // -------- RESTORE SESSION (Nouveau) --------
    // Cette fonction est appelée par votre dashboard.vue
    async restoreSession(): Promise<boolean> {
      return await this.fetchUser()
    },

    // -------- FETCH USER --------
    async fetchUser(): Promise<boolean> {
      try {
        const config = useRuntimeConfig()
        // Laravel renvoie souvent l'objet User directement sur /api/user
        const response = await $fetch<any>(
          `${config.public.apiUrl}/api/user`,
          {
            credentials: 'include',
            headers: { 
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest'
            }
          }
        )

        // On gère si Laravel renvoie { user: ... } ou l'objet direct
        this.user = response.user ? response.user : response
        return true

      } catch (error) {
        this.user = null
        return false
      }
    },

    // -------- REGISTER --------
    async register(data: RegisterForm): Promise<boolean> {
      this.loading = true
      this.clearErrors()

      try {
        const config = useRuntimeConfig()
        await this.initCsrf()

        const response = await $fetch<any>(
          `${config.public.apiUrl}/api/register`,
          {
            method: 'POST',
            body: data,
            credentials: 'include',
            headers: {
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || ''
            }
          }
        )

        this.user = response.user ? response.user : response
        return true

      } catch (error: any) {
        const errorData = error.response?._data
        this.errors = errorData?.errors || {
          general: [errorData?.message || 'Erreur inscription']
        }
        return false
      } finally {
        this.loading = false
      }
    },

    // -------- LOGIN --------
    async login(credentials: LoginForm): Promise<boolean> {
      this.loading = true
      this.clearErrors()

      try {
        const config = useRuntimeConfig()
        await this.initCsrf()

        const response = await $fetch<any>(
          `${config.public.apiUrl}/api/login`,
          {
            method: 'POST',
            body: credentials,
            credentials: 'include',
            headers: {
              Accept: 'application/json',
              'X-Requested-With': 'XMLHttpRequest',
              'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || ''
            }
          }
        )

        this.user = response.user ? response.user : response
        return true

      } catch (error: any) {
        const errorData = error.response?._data
        this.errors = errorData?.errors || {
          general: [errorData?.message || 'Identifiants incorrects']
        }
        return false
      } finally {
        this.loading = false
      }
    },

    // -------- LOGOUT --------
    async logout(): Promise<boolean> {
      try {
        const config = useRuntimeConfig()
        await this.initCsrf() // Optionnel mais recommandé

        await $fetch(`${config.public.apiUrl}/api/logout`, {
          method: 'POST',
          credentials: 'include',
          headers: { 
            Accept: 'application/json',
            'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || ''
          }
        })

        this.user = null
        return true

      } catch {
        this.user = null
        return false
      }
    }
  }
})