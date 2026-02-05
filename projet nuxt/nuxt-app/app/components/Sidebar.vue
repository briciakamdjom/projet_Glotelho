<script setup lang="ts">
import { useRouter, useRoute } from '#app'
import { useAuthStore } from '~/stores/Auth' // Import du store

const props = defineProps<{ open: boolean }>()
const emit = defineEmits(['close'])

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()

// Récupération de l'utilisateur (ajustez selon votre structure de store)
const user = computed(() => auth.user)

const tabs = [
  { id: 'dashboard', label: 'Tableau de bord', icon: 'solar:widget-2-outline', activeIcon: 'solar:widget-2-bold' },
  { id: 'ClientsPages', label: 'Clients', icon: 'solar:users-group-two-rounded-outline', activeIcon: 'solar:users-group-two-rounded-bold' },
  { id: 'ProduitsPages', label: 'Produits', icon: 'solar:box-minimalistic-outline', activeIcon: 'solar:box-minimalistic-bold' },
  { id: 'GarantiesPages', label: 'Garanties', icon: 'solar:shield-check-outline', activeIcon: 'solar:shield-check-bold' },
   { id: 'PaiementsPages', label: 'Paiements', icon: 'solar:card-2-outline', activeIcon: 'solar:card-2-bold' },
  { id: 'CreancesPages', label: 'Créances', icon: 'solar:bill-list-outline', activeIcon: 'solar:bill-list-bold' },
  { id: 'TranchesPages', label: 'Tranches', icon: 'solar:stack-three-outline', activeIcon: 'solar:stack-three-bold' },
  { id: 'RappelsPages', label: 'Rappels', icon: 'solar:bell-binging-outline', activeIcon: 'solar:bell-binging-bold' },
  { id: 'RapportsPages', label: 'Rapports', icon: 'solar:graph-up-outline', activeIcon: 'solar:graph-up-bold' },
  { id: 'ConfigurationsPages', label: 'Configuration', icon: 'solar:settings-outline', activeIcon: 'solar:settings-bold' }
]

const go = (id: string) => {
  router.push('/' + id)
  if (window.innerWidth < 1024) emit('close')
}

const isActive = (id: string) => route.path.includes(id)

const logout = async () => {
  await auth.logout()
  router.push('/login')
  emit('close')
}
</script>

<template>
  <aside
    :class="[
      open ? 'translate-x-0' : '-translate-x-full',
      'fixed lg:static inset-y-0 left-0 z-40 w-72 bg-white border-r border-gray-100 flex flex-col transition-transform duration-300 shadow-xl lg:shadow-none'
    ]"
  >
    <div class="p-6 border-b border-gray-50">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-100">
          <Icon name="solar:Suitcase-bold" class="w-6 h-6" />
        </div>
        <div>
          <h2 class="text-sm font-bold text-gray-900 leading-tight">Recouvrement KB</h2>
          <p class="text-[10px] text-blue-500 font-bold uppercase tracking-wider">Gestion Cloud</p>
        </div>
      </div>
    </div>

    <nav class="flex-1 p-4 space-y-1 overflow-y-auto custom-scrollbar">
      <button
        v-for="tab in tabs"
        :key="tab.id"
        @click="go(tab.id)"
        :class="[
          'w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 group',
          isActive(tab.id) 
            ? 'bg-blue-50 text-blue-600 font-bold shadow-sm shadow-blue-50' 
            : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900'
        ]"
      >
        <Icon 
          :name="isActive(tab.id) ? tab.activeIcon : tab.icon" 
          :class="['w-5 h-5', isActive(tab.id) ? 'scale-110' : 'group-hover:scale-110 transition-transform']" 
        />
        <span class="text-sm">{{ tab.label }}</span>
      </button>
    </nav>

    <div class="p-4 border-t border-gray-50 bg-gray-50/50">
      <div class="flex flex-col gap-2">
        <button 
          @click="router.push('/Profil')"
          class="flex items-center gap-3 p-2 rounded-xl hover:bg-white hover:shadow-sm transition-all text-left group"
        >
          <div class="w-10 h-10 rounded-full bg-blue-100 border-2 border-white flex items-center justify-center text-blue-600 font-bold text-xs shadow-sm">
            {{ user?.name?.substring(0, 2).toUpperCase() || 'KB' }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-xs font-bold text-gray-900 truncate">{{ user?.name || 'Utilisateur' }}</p>
            <p class="text-[10px] text-gray-500 truncate">Administrateur</p>
          </div>
          <Icon name="solar:alt-arrow-right-outline" class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors" />
        </button>

        <button
          @click="logout"
          class="flex items-center gap-3 px-4 py-2 rounded-lg text-red-500 hover:bg-red-50 transition-colors group"
        >
          <Icon name="solar:logout-3-outline" class="w-5 h-5 group-hover:translate-x-1 transition-transform" />
          <span class="text-xs font-bold uppercase tracking-widest">Déconnexion</span>
        </button>
      </div>
    </div>
  </aside>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
  width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
  background: #f1f1f1;
  border-radius: 10px;
}
.custom-scrollbar:hover::-webkit-scrollbar-thumb {
  background: #e2e8f0;
}
</style>