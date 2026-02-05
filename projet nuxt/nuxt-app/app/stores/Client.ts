import { defineStore } from 'pinia'
import { ref } from 'vue'
import { useAuthStore } from './Auth'

export const useClientStore = defineStore('client', () => {
  const auth = useAuthStore()

  const clients = ref<any[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const fetchClients = async () => {
    loading.value = true
    error.value = null
    try {
        const res = await $fetch<any>('/api/clients', {
          credentials: 'include',
          headers: { Accept: 'application/json' }
        })
      clients.value = res.data || res
    } catch (err: any) {
      error.value = err.message || 'Erreur chargement clients'
    } finally {
      loading.value = false
    }
  }

  const addClient = async (newClient: any) => {
    try {
      const res = await $fetch<any>('/api/clients', {
        method: 'POST',
        body: newClient,
        credentials: 'include',
        headers: { Accept: 'application/json' }
      })
      clients.value.push(res.data || res)
      return res.data || res
    } catch (err: any) {
      throw err
    }
  }

  return { clients, fetchClients, addClient, loading, error }
})
