import { defineStore } from 'pinia'
import { ref, computed } from 'vue'

export interface DashboardResponse {
  stats: any[]
  clients: any[]
  creances: any[]
  garanties: any[]
}

export const useDashboardStore = defineStore('dashboard', () => {
  const stats = ref<any[]>([])
  const clients = ref<any[]>([])
  const creances = ref<any[]>([])
  const garanties = ref<any[]>([])
  const loading = ref(false)
  const error = ref<string | null>(null)

  const activeFilter = ref('toutes')

  // Créances filtrées
  const filteredCreances = computed(() => {
    if (activeFilter.value === 'toutes') return creances.value
    return creances.value.filter(c => c.status.toLowerCase() === activeFilter.value)
  })

  // Formater montant FCFA
  const formatMontant = (montant: number) => {
    return new Intl.NumberFormat('fr-FR', {
      style: 'decimal',
      minimumFractionDigits: 0,
      maximumFractionDigits: 0,
    }).format(montant) + ' FCFA'
  }

  // Charger les données depuis Laravel
  const fetchDashboard = async () => {
    loading.value = true
    error.value = null
    try {
      const { data, error: fetchError } = await useFetch<DashboardResponse>('/api/dashboard')
      if (fetchError.value) throw fetchError.value

      stats.value = data.value?.stats || []
      clients.value = data.value?.clients || []
      creances.value = data.value?.creances || []
      garanties.value = data.value?.garanties || []
    } catch (err: any) {
      console.error('Erreur dashboard:', err)
      error.value = 'Impossible de charger les données'
    } finally {
      loading.value = false
    }
  }

  return {
    stats,
    clients,
    creances,
    garanties,
    loading,
    error,
    activeFilter,
    filteredCreances,
    formatMontant,
    fetchDashboard,
  }
})
