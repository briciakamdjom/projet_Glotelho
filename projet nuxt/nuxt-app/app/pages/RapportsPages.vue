<template>
  <div class="p-6 max-w-7xl mx-auto space-y-6">

    <!-- HEADER -->
    <div class="flex flex-col md:flex-row justify-between items-center bg-white p-6 rounded-3xl shadow border gap-4">
      <div>
        <h1 class="text-2xl font-black text-gray-900 flex items-center gap-3">
          <FileBarChart class="w-8 h-8 text-indigo-600" />
          Rapports d'Analyse
        </h1>
        <p class="text-gray-500 font-medium">
          Total des impayés :
          <span class="text-indigo-600 font-bold">
            {{ formatCurrency(totalImpaye) }}
          </span>
        </p>
      </div>

      <button
        @click="openForm"
        class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-2xl flex items-center gap-2 font-bold shadow"
      >
        <PlusIcon class="w-5 h-5" /> Générer une Analyse
      </button>
    </div>

    <!-- 🔥 RAPPORT GÉNÉRAL AMÉLIORÉ -->
    <div class="bg-gradient-to-r from-indigo-50 to-purple-50 p-6 rounded-3xl shadow-lg border-2 border-indigo-200">
      <h2 class="text-lg font-black text-gray-800 mb-4 flex items-center gap-2">
        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
        </svg>
        Rapport Général des Créances
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
        <!-- Total Créances -->
        <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-blue-500">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-xs text-gray-500 uppercase font-bold">Total Créances</p>
          </div>
          <p class="text-2xl font-black text-blue-600">
            {{ formatCurrency(totalCreances) }}
          </p>
          <p class="text-[10px] text-gray-400 mt-1 font-semibold">
            Montant total avec intérêts
          </p>
        </div>

        <!-- Montant Initial Investi -->
        <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-purple-500">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <p class="text-xs text-gray-500 uppercase font-bold">Investissement</p>
          </div>
          <p class="text-2xl font-black text-purple-600">
            {{ formatCurrency(totalInvestissement) }}
          </p>
          <p class="text-[10px] text-gray-400 mt-1 font-semibold">
            Capital initial investi
          </p>
        </div>

        <!-- Total Déjà Payé -->
        <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-green-500">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-xs text-gray-500 uppercase font-bold">Déjà Payé</p>
          </div>
          <p class="text-2xl font-black text-green-600">
            {{ formatCurrency(totalPaye) }}
          </p>
          <p class="text-[10px] text-gray-400 mt-1 font-semibold">
            Somme des tranches payées
          </p>
        </div>

        <!-- Reste à Payer -->
        <div class="bg-white p-5 rounded-2xl shadow-md border-l-4 border-red-500">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-xs text-gray-500 uppercase font-bold">Reste à Payer</p>
          </div>
          <p class="text-2xl font-black text-red-600">
            {{ formatCurrency(totalRestant) }}
          </p>
          <p class="text-[10px] text-gray-400 mt-1 font-semibold">
            Montant en attente
          </p>
        </div>

        <!-- Taux de Récupération -->
        <div class="bg-gradient-to-br from-orange-500 to-pink-500 p-5 rounded-2xl shadow-md text-white">
          <div class="flex items-center gap-2 mb-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
            </svg>
            <p class="text-xs uppercase font-bold opacity-90">Récupération</p>
          </div>
          <p class="text-3xl font-black">
            {{ tauxRecuperation }} %
          </p>
          <p class="text-[10px] mt-1 font-semibold opacity-80">
            Du total créances
          </p>
        </div>
      </div>

      <!-- Barre de progression -->
      <div class="mt-6 bg-white p-4 rounded-xl shadow">
        <div class="flex justify-between text-xs font-bold mb-2">
          <span class="text-gray-600">Progression du recouvrement</span>
          <span class="text-indigo-600">{{ tauxRecuperation }}%</span>
        </div>
        <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
          <div 
            class="h-full bg-gradient-to-r from-green-400 to-green-600 transition-all duration-500"
            :style="{ width: tauxRecuperation + '%' }"
          ></div>
        </div>
        <div class="flex justify-between text-[10px] text-gray-500 mt-1 font-semibold">
          <span>0%</span>
          <span>50%</span>
          <span>100%</span>
        </div>
      </div>

      <!-- Statistiques détaillées -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-xs text-gray-500 uppercase font-bold mb-2">Bénéfice Potentiel</p>
          <p class="text-xl font-black text-indigo-600">
            {{ formatCurrency(beneficePotentiel) }}
          </p>
          <p class="text-[10px] text-gray-400 font-semibold">
            Intérêts totaux (10%)
          </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-xs text-gray-500 uppercase font-bold mb-2">Bénéfice Réalisé</p>
          <p class="text-xl font-black text-green-600">
            {{ formatCurrency(beneficeRealise) }}
          </p>
          <p class="text-[10px] text-gray-400 font-semibold">
            Intérêts déjà perçus
          </p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow border">
          <p class="text-xs text-gray-500 uppercase font-bold mb-2">ROI Actuel</p>
          <p class="text-xl font-black text-purple-600">
            {{ roiActuel }} %
          </p>
          <p class="text-[10px] text-gray-400 font-semibold">
            Retour sur investissement
          </p>
        </div>
      </div>
    </div>

    <!-- TABLE RAPPORTS -->
    <div class="bg-white rounded-3xl shadow border overflow-hidden">
      <div class="p-4 bg-gray-50 border-b">
        <h3 class="text-lg font-black text-gray-800">Analyses par Client</h3>
      </div>
      
      <div v-if="isLoadingRapports" class="flex justify-center items-center py-12">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      </div>

      <table v-else class="w-full text-left">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="p-5 text-xs font-black text-gray-400 uppercase">Client</th>
            <th class="p-5 text-xs font-black text-gray-400 uppercase text-center">Score</th>
            <th class="p-5 text-xs font-black text-gray-400 uppercase">Impayé</th>
            <th class="p-5 text-xs font-black text-gray-400 uppercase text-center">Retards</th>
            <th class="p-5 text-xs font-black text-gray-400 uppercase text-right">Actions</th>
          </tr>
        </thead>

        <tbody>
          <tr
            v-for="r in rapports"
            :key="r.id"
            class="border-b hover:bg-indigo-50 transition"
          >
            <td class="p-5">
              <div>
                <p class="font-bold text-gray-900">{{ getClientName(r.client_id) }}</p>
                <p class="text-xs text-gray-500">ID: #{{ r.client_id }}</p>
              </div>
            </td>

            <td class="p-5 text-center">
              <span :class="getScoreClass(r.score)" class="px-3 py-1 rounded-full text-xs font-black">
                {{ r.score || 'Standard' }}
              </span>
            </td>

            <td class="p-5 font-black text-red-600">
              {{ formatCurrency(r.montant_impaye) }}
            </td>

            <td class="p-5 text-center">
              <span class="bg-gray-100 px-3 py-1 rounded-lg font-bold text-xs">
                {{ r.nombre_paiement_retard }} incidents
              </span>
            </td>

            <td class="p-5 text-right">
              <div class="flex justify-end gap-2">
                <button @click="viewDetails(r)" class="text-indigo-600 hover:text-indigo-800" title="Détails">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
                <button @click="deleteRapport(r.id)" class="text-red-600 hover:text-red-800" title="Supprimer">
                  <TrashIcon class="w-5 h-5" />
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-if="!isLoadingRapports && rapports.length === 0" class="text-center py-10 text-gray-500 italic">
        Aucun rapport disponible
      </div>
    </div>

    <!-- MODAL GÉNÉRATION -->
    <div
      v-if="isFormOpen"
      class="fixed inset-0 bg-black/60 flex items-center justify-center z-50"
    >
      <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">
        <div class="flex justify-between mb-4">
          <h2 class="text-xl font-black">Nouvelle Analyse</h2>
          <button @click="closeForm" class="text-gray-400 hover:text-gray-600">
            <XIcon class="w-6 h-6" />
          </button>
        </div>

        <form @submit.prevent="generateAutomaticReport" class="space-y-4">
          <div>
            <label class="block text-xs font-bold text-gray-500 uppercase mb-2">
              Sélectionner un client
            </label>
            <select
              v-model="selectedClientId"
              required
              class="w-full p-3 rounded-xl bg-gray-100 font-bold border-2 border-gray-200 focus:border-indigo-500 outline-none"
            >
              <option :value="null" disabled>Choisir un client</option>
              <option v-for="c in clients" :key="c.id" :value="c.id">
                {{ c.nom }}
              </option>
            </select>
          </div>

          <button
            type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-black transition"
            :disabled="loading"
          >
            {{ loading ? 'Analyse en cours...' : 'Lancer Analyse' }}
          </button>
        </form>
      </div>
    </div>

  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { PlusIcon, TrashIcon, XIcon, FileBarChart } from 'lucide-vue-next'
import { useAuthStore } from '~/stores/Auth'

const auth = useAuthStore()
const config = useRuntimeConfig()

/* STATE */
const rapports = ref([])
const clients = ref([])
const creances = ref([])
const tranches = ref([])
const isFormOpen = ref(false)
const isLoadingRapports = ref(false)
const selectedClientId = ref(null)
const loading = ref(false)

/* FETCH DATA */
const fetchRapports = async () => {
  isLoadingRapports.value = true
  try {
    const res = await $fetch(`${config.public.apiUrl}/api/rapport`, { credentials: 'include' })
    rapports.value = res.data || res
  } catch (e) {
    console.error('❌ Erreur chargement rapports', e)
  } finally {
    isLoadingRapports.value = false
  }
}





const fetchClients = async () => {
  try {
    const res = await $fetch(`${config.public.apiUrl}/api/clients`, { credentials: 'include' })
    clients.value = res.data || res
  } catch (e) {
    console.error('❌ Erreur chargement clients', e)
  }
}

const fetchCreances = async () => {
  try {
    const res = await $fetch(`${config.public.apiUrl}/api/creance`, { credentials: 'include' })
    creances.value = res.data || res
  } catch (e) {
    console.error('❌ Erreur chargement créances', e)
  }
}

const fetchTranches = async () => {
  try {
    const res = await $fetch(`${config.public.apiUrl}/api/tranche`, { credentials: 'include' })
    tranches.value = res.data || res
  } catch (e) {
    console.error('❌ Erreur chargement tranches', e)
  }
}



/* CALCULS RAPPORT GÉNÉRAL */

// Total de toutes les créances (avec intérêts)
const totalCreances = computed(() => 
  creances.value.reduce((sum, c) => sum + Number(c.montant || 0), 0)
)

// Montant initial investi (sans intérêts)
const totalInvestissement = computed(() =>
  creances.value.reduce((sum, c) => sum + Number(c.montant_initial || 0), 0)
)

// Total des tranches déjà payées
const totalPaye = computed(() => 
  tranches.value
    .filter(t => t.statut === 'payée' || t.statut === 'payee')
    .reduce((sum, t) => sum + Number(t.montant || 0), 0)
)

// Reste à payer
const totalRestant = computed(() => 
  Math.max(totalCreances.value - totalPaye.value, 0)
)

// Taux de récupération (pourcentage du montant total créances déjà payé)
const tauxRecuperation = computed(() => 
  totalCreances.value > 0
    ? ((totalPaye.value / totalCreances.value) * 100).toFixed(2)
    : '0.00'
)

// Bénéfice potentiel (tous les intérêts possibles)
const beneficePotentiel = computed(() => 
  totalCreances.value - totalInvestissement.value
)

// Bénéfice réalisé (intérêts déjà perçus)
const beneficeRealise = computed(() => {
  const montantInitialPaye = (totalPaye.value / totalCreances.value) * totalInvestissement.value
  return totalPaye.value - montantInitialPaye
})

// ROI actuel (retour sur investissement en %)
const roiActuel = computed(() => 
  totalInvestissement.value > 0
    ? (((totalPaye.value - totalInvestissement.value) / totalInvestissement.value) * 100).toFixed(2)
    : '0.00'
)

// Total impayé (pour l'en-tête)
const totalImpaye = computed(() =>
  rapports.value.reduce((sum, r) => sum + Number(r.montant_impaye || 0), 0)
)

/* ACTIONS */
const generateAutomaticReport = async () => {
  if (!selectedClientId.value) return;
  loading.value = true;

  try {
    // 1. Calculate data for this specific client
    const clientCreances = creances.value.filter(c => c.client_id === selectedClientId.value);
    const clientTranches = tranches.value.filter(t => 
      clientCreances.some(c => c.id === t.creance_id)
    );

    const montantImpaye = clientCreances.reduce((sum, c) => sum + Number(c.montant || 0), 0) - 
                         clientTranches.filter(t => t.statut === 'payée').reduce((sum, t) => sum + Number(t.montant || 0), 0);
    
    const retards = clientTranches.filter(t => t.statut === 'en_retard').length;

    // 2. Prepare the payload the backend expects
    const payload = {
      client_id: selectedClientId.value,
      score: montantImpaye > 100000 ? "Risqué" : "Bon", // Logic example
      montant_impaye: montantImpaye,
      nombre_paiement_retard: retards,
      date_dernier_paiement: new Date().toISOString().split('T')[0] // or actual last payment date
    };

    await auth.initCsrf();
    await $fetch(`${config.public.apiUrl}/api/rapport`, {
      method: 'POST',
      body: payload, // Sending the full object now
      credentials: 'include',
      headers: { 'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value }
    });

    closeForm();
    await fetchRapports();
  } catch (e) {
    console.error('❌ Erreur:', e.data?.errors || e);
    alert('Erreur: ' + JSON.stringify(e.data?.errors));
  } finally {
    loading.value = false;
  }
};

const deleteRapport = async (id) => {
  if (!confirm('Supprimer ce rapport ?')) return
  try {
    await auth.initCsrf()
    await $fetch(`${config.public.apiUrl}/api/rapport/${id}`, {
      method: 'DELETE',
      credentials: 'include',
      headers: { 'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value }
    })
    await fetchRapports()
  } catch (e) {
    console.error('❌ Erreur suppression rapport', e)
  }
}

const viewDetails = (rapport) => {
  // TODO: Implémenter modal de détails
  console.log('Détails du rapport:', rapport)
}

/* UI HELPERS */
const openForm = () => {
  selectedClientId.value = null
  isFormOpen.value = true
}

const closeForm = () => {
  isFormOpen.value = false
  selectedClientId.value = null
}

const getClientName = (clientId) => {
  const client = clients.value.find(c => c.id === clientId)
  return client ? client.nom : `Client #${clientId}`
}

const formatCurrency = (v) =>
  new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(v || 0)

const getScoreClass = (s) => {
  if (s === 'Excellent') return 'bg-green-100 text-green-700'
  if (s === 'Bon') return 'bg-blue-100 text-blue-700'
  if (s === 'Moyen') return 'bg-yellow-100 text-yellow-700'
  if (s === 'Risqué') return 'bg-red-100 text-red-700'
  return 'bg-gray-100 text-gray-700'
}

/* LIFECYCLE */
onMounted(async () => {
  await Promise.all([
    fetchRapports(),
    fetchClients(),
    fetchCreances(),
    fetchTranches()
  ])
})
</script>
