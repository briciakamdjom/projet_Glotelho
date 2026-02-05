<script setup>
import { ref, onMounted, computed } from 'vue'
import { useRouter, useRuntimeConfig } from '#app'
import { useAuthStore } from '@/stores/Auth'

import {
  Users,
  FileText,
  Shield,
  DollarSign,
  AlertCircle,
  TrendingUp,
  TrendingDown,
  CheckCircle,
  Clock,
  Eye
} from 'lucide-vue-next'

definePageMeta({
  layout: 'default',
})

const router = useRouter()
const auth = useAuthStore()

onMounted(() => {
  auth.restoreSession()
})

/* ========================
   DONNÉES
======================== */
const stats = ref([
  { title: 'Clients Totaux', value: '0', icon: Users, color: 'blue', trend: '+0%', trendUp: true },
  { title: 'Créances Actives', value: '0', icon: FileText, color: 'orange', trend: '+0%', trendUp: false },
  { title: 'Montant Recouvrable', value: '0 FCFA', icon: DollarSign, color: 'green', trend: '+0%', trendUp: true },
  { title: 'Garanties Validées', value: '0', icon: Shield, color: 'purple', trend: '+0%', trendUp: true },
])

const clients = ref([])
const debts = ref([])        // ✅ créances
const guarantees = ref([])   // ✅ garanties
const activeFilter = ref('toutes')

/* ========================
   HELPERS
======================== */
const formatMontant = (montant) =>
  new Intl.NumberFormat('fr-FR').format(montant) + ' FCFA'

const statusClasses = {
  'actif': 'bg-emerald-100 text-emerald-700',
  'en cours': 'bg-blue-100 text-blue-700',
  'en retard': 'bg-red-100 text-red-700',
  'payée': 'bg-green-100 text-green-700',
  'validée': 'bg-purple-100 text-purple-700',
}

/* ========================
   FILTRAGE
======================== */
const filteredDebts = computed(() => {
  if (activeFilter.value === 'toutes') return debts.value
  return debts.value.filter(d =>
    d.status.toLowerCase() === activeFilter.value
  )
})

/* ========================
   API CALL
======================== */
const config = useRuntimeConfig()
const apiUrl = config.public.apiUrl || 'http://localhost:8000'

const fetchDashboardData = async () => {
  try {
    const response = await $fetch(`${apiUrl}/api/dashboard/stats`, {
      credentials: 'include',
    })

    // Stats
    response.stats.forEach((s, i) => {
      if (!stats.value[i]) return
      stats.value[i].value =
        s.title === 'Montant Recouvrable'
          ? formatMontant(s.value)
          : s.value.toString()
    })

    // Listes
    clients.value = response.clients
    debts.value = response.creances      // ✅ FIX
    guarantees.value = response.garanties // ✅ FIX

  } catch (error) {
    console.error('Erreur Dashboard API :', error)
  }
}

/* ========================
   MOUNT
======================== */
onMounted(() => {
  fetchDashboardData() // ✅ APPEL API
})
</script>


<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 p-6 space-y-6">
    <!-- En-tête amélioré -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
      <div>
        <h2 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
          Tableau de Bord
        </h2>
      </div>
      <div class="flex gap-3">
        
        <button @click="router.push('/RapportsPages')" class="px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-200 shadow-md hover:shadow-lg flex items-center gap-2">
          <Eye class="w-4 h-4" />
          <span class="hidden sm:inline">Rapport</span>
        </button>
      </div>
    </div>

    <!-- Statistiques avec design moderne -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
      <div 
        v-for="(stat, index) in stats" 
        :key="index" 
        class="group bg-white rounded-xl p-6 shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-200 hover:border-blue-300 cursor-pointer transform hover:-translate-y-1"
      >
        <div class="flex items-start justify-between">
          <div class="flex-1">
            <p class="text-gray-600 text-sm font-medium mb-2">{{ stat.title }}</p>
            <p class="text-3xl font-bold text-gray-900 mb-3">{{ stat.value }}</p>
            <div class="flex items-center gap-2">
              <span 
                :class="[
                  'text-xs font-semibold px-2 py-1 rounded-full flex items-center gap-1',
                  stat.trendUp ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'
                ]"
              >
                <component :is="stat.trendUp ? TrendingUp : TrendingDown" class="w-3 h-3" />
                {{ stat.trend }}
              </span>
              <span class="text-xs text-gray-500">vs mois dernier</span>
            </div>
          </div>
          <div 
            :class="[
              'p-4 rounded-xl transition-all duration-300',
              `bg-${stat.color}-100 group-hover:bg-${stat.color}-200`
            ]"
          >
            <component 
              :is="stat.icon" 
              :class="[
                'w-7 h-7 transition-transform duration-300 group-hover:scale-110',
                `text-${stat.color}-600`
              ]" 
            />
          </div>
        </div>
      </div>
    </div>

    <!-- Section Clients et Créances -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
      <!-- Tous les Clients -->
      <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-5 border-b border-gray-200">
          <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <Users class="w-5 h-5 text-blue-600" />
            Tous les Clients
          </h3>
        </div>
        <div class="max-h-96 overflow-y-auto">
          <div v-if="clients.length === 0" class="text-center p-12 text-gray-500">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <Users class="w-8 h-8 text-gray-400" />
            </div>
            <p class="font-medium">Aucun client trouvé</p>
            <p class="text-sm mt-1">Chargez les données depuis l'API</p>
          </div>
          <div v-else class="divide-y divide-gray-100">
            <div 
              v-for="client in clients" 
              :key="client.id" 
              class="flex items-center justify-between p-4 hover:bg-gradient-to-r hover:from-blue-50 hover:to-transparent transition-all duration-200 cursor-pointer group"
            >
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                  {{ client.avatar || client.nom.substring(0, 2).toUpperCase() }}
                </div>
                <p class="text-gray-900 font-medium group-hover:text-blue-600 transition-colors">
                  {{ client.nom }}
                </p>
              </div>
              <span 
                :class="[
                  'px-3 py-1 rounded-full text-xs font-semibold',
                  statusClasses[client.status?.toLowerCase()] || 'bg-gray-100 text-gray-700'
                ]"
              >
                {{ client.status }}
              </span>
            </div>
          </div>
        </div>
      </div>
      <!-- Créances Actives -->
      <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="bg-gradient-to-r from-orange-50 to-red-50 p-5 border-b border-gray-200">
          <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
              <FileText class="w-5 h-5 text-orange-600" />
              Créances Actives
            </h3>
            <div class="flex gap-2 flex-wrap">
              <button 
                v-for="filter in ['toutes', 'en cours', 'en retard', 'payée']" 
                :key="filter"
                @click="activeFilter = filter"
                :class="[
                  'px-3 py-1 rounded-lg text-xs font-medium transition-all duration-200',
                  activeFilter === filter 
                    ? 'bg-blue-600 text-white shadow-md' 
                    : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200'
                ]"
              >
                {{ filter.charAt(0).toUpperCase() + filter.slice(1) }}
              </button>
            </div>
          </div>
        </div>
        <div class="p-5">
          <div v-if="debts.length === 0" class="text-center p-12 text-gray-500">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <FileText class="w-8 h-8 text-gray-400" />
            </div>
            <p class="font-medium">Aucune créance enregistrée</p>
            <p class="text-sm mt-1">Les créances s'afficheront ici</p>
          </div>
          <div v-else class="overflow-x-auto">
            <table class="min-w-full">
              <thead>
                <tr class="text-left text-xs font-semibold text-gray-600 uppercase tracking-wider border-b-2 border-gray-200">
                  <th class="py-3 px-4">Client</th>
                  <th class="py-3 px-4">Montant</th>
                  <th class="py-3 px-4">Échéance</th>
                  <th class="py-3 px-4 text-right">Statut</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr 
                  v-for="debt in filteredDebts" 
                  :key="debt.id" 
                  class="text-sm hover:bg-gradient-to-r hover:from-gray-50 hover:to-transparent transition-all duration-200 cursor-pointer group"
                >
                  <td class="py-4 px-4">
                    <span class="font-medium text-gray-900 group-hover:text-blue-600 transition-colors">
                      {{ debt.client }}
                    </span>
                  </td>
                  <td class="py-4 px-4">
                    <span class="font-bold text-gray-900">
                      {{ formatMontant(debt.montant) }}
                    </span>
                  </td>
                  <td class="py-4 px-4">
                    <span class="flex items-center gap-1 text-gray-600">
                      <Clock class="w-3 h-3" />
                      {{ debt.echeance }}
                    </span>
                  </td>
                  <td class="py-4 px-4 text-right">
                    <span 
                      :class="[
                        'inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold',
                        statusClasses[debt.status?.toLowerCase()] || 'bg-gray-100 text-gray-700'
                      ]"
                    >
                      <component 
                        :is="debt.status === 'payée' ? CheckCircle : (debt.status === 'en retard' ? AlertCircle : Clock)" 
                        class="w-3 h-3" 
                      />
                      {{ debt.status }}
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Toutes les Garanties -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
      <div class="bg-gradient-to-r from-purple-50 to-pink-50 p-5 border-b border-gray-200">
        <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
          <Shield class="w-5 h-5 text-purple-600" />
          Toutes les Garanties
        </h3>
      </div>
      <div class="p-5">
        <div v-if="guarantees.length === 0" class="text-center p-12 text-gray-500">
          <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
            <Shield class="w-8 h-8 text-gray-400" />
          </div>
          <p class="font-medium">Aucune garantie enregistrée</p>
          <p class="text-sm mt-1">Les garanties s'afficheront ici</p>
        </div>
        <div v-else class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
          <div 
            v-for="guarantee in guarantees" 
            :key="guarantee.id" 
            class="group p-5 rounded-xl border-2 border-gray-200 hover:border-purple-300 hover:shadow-lg transition-all duration-300 cursor-pointer bg-gradient-to-br from-white to-purple-50/30"
          >
            <div class="flex items-start justify-between mb-3">
              <div class="flex items-center gap-3">
                <div class="p-3 bg-purple-100 rounded-lg group-hover:bg-purple-200 transition-colors">
                  <Shield class="w-5 h-5 text-purple-600" />
                </div>
                <div>
                  <span class="font-bold text-gray-900 block">{{ guarantee.type }}</span>
                  <p class="text-xs text-gray-500 mt-1">{{ guarantee.client }}</p>
                </div>
              </div>
              <span 
                :class="[
                  'px-2 py-1 rounded-full text-xs font-semibold',
                  statusClasses[guarantee.status?.toLowerCase()] || 'bg-gray-100 text-gray-700'
                ]"
              >
                {{ guarantee.status }}
              </span>
            </div>
            <div class="pt-3 border-t border-gray-200">
              <p class="text-sm font-semibold text-gray-900">
                {{ formatMontant(guarantee.montant || 0) }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<style scoped>
  
/* Animations personnalisées */
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.group:hover {
  animation: slideIn 0.3s ease-out;
}
</style>