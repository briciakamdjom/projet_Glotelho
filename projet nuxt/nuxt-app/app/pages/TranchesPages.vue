<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-emerald-50/30 to-teal-50/30 p-4 md:p-6 space-y-6">

    <!-- HEADER -->
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-sm border border-gray-200 p-6">
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
          <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-emerald-600 via-teal-600 to-cyan-600 bg-clip-text text-transparent flex items-center gap-3">
            <Calendar class="w-8 h-8 md:w-10 md:h-10 text-teal-600" />
            Gestion des Tranches de Créance
          </h1>
          <p class="text-gray-600 mt-2 flex items-center gap-2">
            <Zap class="w-4 h-4" />
            Créez une créance et générez automatiquement ses tranches de paiement
          </p>
        </div>
      </div>
    </div>

    <!-- FORMULAIRE CREANCE -->
    <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
      <h2 class="font-bold text-xl mb-6 flex items-center gap-2">
        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Créer une Nouvelle Créance
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Client -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Client*</label>
          <select v-model.number="creanceData.client_id" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            <option :value="null" disabled>Sélectionner un client</option>
            <option v-for="client in clients" :key="client.id" :value="client.id">
              {{ client.nom }}
            </option>
          </select>
        </div>

        <!-- Produit -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Produit*</label>
          <select v-model.number="creanceData.produit_id" @change="onProduitChange" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            <option :value="null" disabled>Sélectionner un produit</option>
            <option v-for="produit in produits" :key="produit.id" :value="produit.id">
              {{ produit.nom }} - {{ formatCurrency(produit.prix) }}
            </option>
          </select>
        </div>

        <!-- Montant Initial -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Montant Initial*</label>
          <input 
            v-model.number="creanceData.montant_initial" 
            type="number" 
            step="any"
            readonly
            placeholder="Sélectionnez un produit" 
            class="w-full border border-gray-300 px-4 py-2 rounded-lg bg-gray-100 cursor-not-allowed font-semibold text-gray-700"
          />
          <p v-if="creanceData.montant_initial" class="text-xs text-gray-500 mt-1">
            Prix du produit sélectionné
          </p>
        </div>

        <!-- Montant Total (avec intérêts) -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Montant Total (avec intérêt 10%)*</label>
          <input 
            v-model.number="creanceData.montant" 
            type="number" 
            step="any"
            readonly
            placeholder="Auto-calculé" 
            class="w-full border border-emerald-300 px-4 py-2 rounded-lg bg-emerald-50 cursor-not-allowed font-bold text-emerald-700"
          />
          <p v-if="creanceData.montant_initial" class="text-xs text-green-600 mt-1 font-semibold">
            +{{ formatCurrency(creanceData.montant - creanceData.montant_initial) }} d'intérêt
          </p>
        </div>

        <!-- Nombre de Tranches -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre de Tranches*</label>
          <input 
            v-model.number="creanceData.nombre_tranche" 
            type="number" 
            min="1" 
            required
            placeholder="Ex: 4" 
            class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
          />
          <p v-if="montantParTranche > 0" class="text-xs text-blue-600 mt-1 font-semibold">
            {{ formatCurrency(montantParTranche) }} par tranche
          </p>
        </div>

        <!-- Date de Début -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Date de Début*</label>
          <input 
            v-model="creanceData.date_debut" 
            type="date" 
            required
            class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
          />
        </div>

        <!-- Date d'Échéance -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Date d'Échéance Finale*</label>
          <input 
            v-model="creanceData.date_echeance" 
            type="date" 
            required
            class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
          />
        </div>

        <!-- Garantie -->
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Garantie*</label>
          <select v-model.number="creanceData.garantie_id" required class="w-full border border-gray-300 px-4 py-2 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
            <option :value="null" disabled>Sélectionner une garantie</option>
            <option v-for="garantie in garanties" :key="garantie.id" :value="garantie.id">
              {{ garantie.libelle || garantie.type }}
            </option>
          </select>
        </div>
      </div>

      <!-- Aperçu -->
      <div v-if="creanceData.montant > 0 && creanceData.nombre_tranche > 0" class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <h3 class="font-bold text-blue-900 mb-2">📊 Aperçu de la Créance</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-sm">
          <div>
            <p class="text-blue-600 font-semibold">Montant Initial:</p>
            <p class="font-bold text-gray-900">{{ formatCurrency(creanceData.montant_initial) }}</p>
          </div>
          <div>
            <p class="text-blue-600 font-semibold">Intérêts (10%):</p>
            <p class="font-bold text-green-600">{{ formatCurrency(creanceData.montant - creanceData.montant_initial) }}</p>
          </div>
          <div>
            <p class="text-blue-600 font-semibold">Montant Total:</p>
            <p class="font-bold text-purple-600">{{ formatCurrency(creanceData.montant) }}</p>
          </div>
          <div>
            <p class="text-blue-600 font-semibold">Par Tranche:</p>
            <p class="font-bold text-orange-600">{{ formatCurrency(montantParTranche) }}</p>
          </div>
        </div>
      </div>

      <!-- Bouton Créer -->
      <button 
        @click="createCreance" 
        :disabled="!isFormValid || isCreating" 
        class="mt-6 w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white px-6 py-3 rounded-lg font-bold shadow-lg disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-2"
      >
        <svg v-if="!isCreating" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        <div v-else class="animate-spin rounded-full h-5 w-5 border-b-2 border-white"></div>
        {{ isCreating ? 'Création en cours...' : 'Créer Créance et Générer les Tranches' }}
      </button>
    </div>

    <!-- LISTE DES TRANCHES -->
    <div v-if="tranches.length" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
      <div class="bg-gradient-to-r from-emerald-500 to-teal-600 p-5 flex justify-between items-center">
        <h3 class="text-xl font-bold text-white flex items-center gap-2">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
          </svg>
          Tranches Créées ({{ tranches.length }})
        </h3>
        <span class="bg-white/20 px-3 py-1 rounded-full text-sm font-semibold text-white">
          Total: {{ formatCurrency(totalTranches) }}
        </span>
      </div>

      <div class="p-6 space-y-3 max-h-[600px] overflow-y-auto">
        <div 
          v-for="(tranche, index) in tranches" 
          :key="tranche.id" 
          class="group p-5 bg-gradient-to-br from-white to-emerald-50 border-l-4 border-emerald-500 rounded-xl hover:shadow-md transition-all duration-200"
        >
          <div class="flex items-center justify-between">
            <div class="flex-1">
              <div class="flex items-center gap-3 mb-2">
                <span class="bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full text-sm font-bold">
                  Tranche #{{ index + 1 }}
                </span>
                <span 
                  :class="getStatutClass(tranche.statut)" 
                  class="px-3 py-1 rounded-full text-xs font-bold uppercase"
                >
                  {{ tranche.statut }}
                </span>
              </div>

              <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mt-3">
                <div>
                  <p class="text-xs text-gray-500 uppercase font-semibold">Montant</p>
                  <p class="text-lg font-bold text-emerald-600">{{ formatCurrency(tranche.montant) }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500 uppercase font-semibold">Date d'Échéance</p>
                  <p class="text-sm font-semibold text-gray-900">{{ formatDate(tranche.date_echeance) }}</p>
                </div>
                <div>
                  <p class="text-xs text-gray-500 uppercase font-semibold">Créance ID</p>
                  <p class="text-sm font-semibold text-gray-900">#{{ tranche.creance_id }}</p>
                </div>
              </div>
            </div>

            <div class="ml-4 flex flex-col gap-2">
              <button 
                @click="goToPaiement(tranche.id)" 
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow transition flex items-center gap-2 whitespace-nowrap"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Payer
              </button>
            </div>
          </div>
        </div>
      </div>

      <div class="p-4 bg-gray-50 border-t flex justify-between items-center">
        <p class="text-sm text-gray-600 font-semibold">
          {{ tranches.filter(t => t.statut === 'payée' || t.statut === 'payee').length }} / {{ tranches.length }} tranches payées
        </p>
        <button @click="refreshTranches" class="text-emerald-600 hover:text-emerald-700 font-semibold text-sm flex items-center gap-1">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Actualiser
        </button>
      </div>
    </div>

  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { Calendar, Zap } from 'lucide-vue-next'
import { useAuthStore } from '~/stores/Auth'

const router = useRouter()
const config = useRuntimeConfig()
const auth = useAuthStore()
const apiUrl = config.public.apiUrl || 'http://localhost:8000'

/* STATE */
const clients = ref<Array<any>>([])
const produits = ref<Array<any>>([])
const garanties = ref<Array<any>>([])
const tranches = ref<Array<any>>([])
const isCreating = ref(false)

const creanceData = ref({
  montant: 0,
  montant_initial: 0,
  nombre_tranche: 1,
  date_debut: new Date().toISOString().split('T')[0],
  date_echeance: '',
  client_id: null,
  produit_id: null,
  garantie_id: null,
})

/* COMPUTED */
const montantParTranche = computed(() => {
  if (creanceData.value.montant > 0 && creanceData.value.nombre_tranche > 0) {
    return creanceData.value.montant / creanceData.value.nombre_tranche
  }
  return 0
})

const totalTranches = computed(() => 
  tranches.value.reduce((sum, t) => sum + Number(t.montant || 0), 0)
)

const isFormValid = computed(() => {
  return creanceData.value.montant > 0 &&
         creanceData.value.montant_initial > 0 &&
         creanceData.value.nombre_tranche > 0 &&
         creanceData.value.date_debut &&
         creanceData.value.date_echeance &&
         creanceData.value.client_id !== null &&
         creanceData.value.produit_id !== null &&
         creanceData.value.garantie_id !== null
})

/* METHODS */
const onProduitChange = () => {
  const selectedProduct = produits.value.find(p => p.id === creanceData.value.produit_id)
  if (selectedProduct && selectedProduct.prix) {
    creanceData.value.montant_initial = Number(selectedProduct.prix)
    // Calcul automatique : montant initial + 10% d'intérêt
    creanceData.value.montant = creanceData.value.montant_initial * 1.10
  }
}

const fetchData = async () => {
  try {
    const [resClients, resProduits, resGaranties] = await Promise.all([
      $fetch<any>(`${apiUrl}/api/clients`, { credentials: 'include' }),
      $fetch<any>(`${apiUrl}/api/produit`, { credentials: 'include' }),
      $fetch<any>(`${apiUrl}/api/garantie`, { credentials: 'include' })
    ])
    
    clients.value = (resClients as any)?.data || resClients
    produits.value = (resProduits as any)?.data || resProduits
    garanties.value = (resGaranties as any)?.data || resGaranties
  } catch (error) {
    console.error('❌ Erreur chargement données', error)
  }
}

const createCreance = async () => {
  if (!isFormValid.value) {
    alert('Veuillez remplir tous les champs requis')
    return
  }

  isCreating.value = true

  try {
    await auth.initCsrf()
    const xsrfToken = useCookie('XSRF-TOKEN').value

    // 1. Créer la créance
    const creancePayload = {
      montant: Number(creanceData.value.montant),
      montant_initial: Number(creanceData.value.montant_initial),
      date_echeance: creanceData.value.date_echeance,
      date_debut: creanceData.value.date_debut,
      date_premier_paiement: creanceData.value.date_debut,
      garantie_id: Number(creanceData.value.garantie_id),
      users_id: auth.user?.id || 4,
      client_id: Number(creanceData.value.client_id),
      produit_id: Number(creanceData.value.produit_id),
      nombre_tranche: Number(creanceData.value.nombre_tranche),
      statut: 'en cours',
      is_complete: false
    }

    const creanceResponse = await $fetch<{ data: any }>(`${apiUrl}/api/creance`, {
      method: 'POST',
      body: creancePayload,
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-XSRF-TOKEN': xsrfToken || ''
      }
    })

    const creanceId = creanceResponse.data?.id

    if (!creanceId) {
      throw new Error('ID de créance non reçu')
    }

    // 2. Créer les tranches automatiquement
    const montantParTranche = creanceData.value.montant / creanceData.value.nombre_tranche
    const dateDebut = new Date(creanceData.value.date_debut as string)
    const dateEcheance = new Date(creanceData.value.date_echeance as string)
    const intervalleJours = Math.floor((dateEcheance.getTime() - dateDebut.getTime()) / (creanceData.value.nombre_tranche - 1) / (1000 * 60 * 60 * 24))

    const tranchesPromises = []

    for (let i = 0; i < creanceData.value.nombre_tranche; i++) {
      const dateEcheanceTranche = new Date(dateDebut)
      dateEcheanceTranche.setDate(dateDebut.getDate() + (intervalleJours * i))

      const tranchePayload = {
        creance_id: creanceId,
        montant: montantParTranche,
        date_echeance: dateEcheanceTranche.toISOString().split('T')[0],
        statut: 'en attente',
        penalite: 0
      }

      tranchesPromises.push(
        $fetch(`${apiUrl}/api/tranche`, {
          method: 'POST',
          body: tranchePayload,
          credentials: 'include',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': xsrfToken || ''
          }
        })
      )
    }

    const tranchesResponses = await Promise.all(tranchesPromises)
    tranches.value = tranchesResponses.map((res: any) => res.data || res)

    alert(`✅ Créance créée avec succès ! ${creanceData.value.nombre_tranche} tranches générées.`)
    
    // Reset form
    creanceData.value = {
      montant: 0,
      montant_initial: 0,
      nombre_tranche: 1,
      date_debut: new Date().toISOString().split('T')[0],
      date_echeance: '',
      client_id: null,
      produit_id: null,
      garantie_id: null,
    }

  } catch (error: any) {
    console.error('❌ Erreur création créance', error)
    alert(error.data?.message || 'Erreur lors de la création de la créance')
  } finally {
    isCreating.value = false
  }
}

const refreshTranches = async () => {
  try {
    const response = await $fetch<any>(`${apiUrl}/api/tranche`, { credentials: 'include' })
    tranches.value = (response as any)?.data || response
  } catch (error) {
    console.error('❌ Erreur actualisation tranches', error)
  }
}

const goToPaiement = (trancheId: number) => {
  router.push(`/paiement?tranche_id=${trancheId}`)
}

const formatCurrency = (amt: number) =>
  new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(amt || 0)

const formatDate = (d: string | undefined) => d ? new Date(d).toLocaleDateString('fr-FR') : 'N/A'

const getStatutClass = (statut: string) => {
  const s = statut?.toLowerCase()
  if (s === 'payée' || s === 'payee') return 'bg-green-100 text-green-700'
  if (s === 'en retard') return 'bg-red-100 text-red-700'
  if (s === 'en attente') return 'bg-yellow-100 text-yellow-700'
  return 'bg-blue-100 text-blue-700'
}

/* LIFECYCLE */
onMounted(() => {
  fetchData()
  refreshTranches()
})
</script>