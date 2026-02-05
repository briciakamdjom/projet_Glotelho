<template>
  <div class="space-y-6 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
      <div>
        <h2 class="text-3xl font-bold text-gray-900">Gestion des Créances</h2>
        <p class="text-gray-600 mt-1">Suivez et gérez vos créances clients</p>
      </div>
      <button @click="openForm()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 flex items-center gap-2 shadow-sm transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
        Nouvelle Créance
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <p class="text-sm text-gray-600">Total Créances</p>
        <p class="text-2xl font-bold text-blue-600">{{ formatCurrency(totalCreances) }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6 border-l-4 border-orange-500">
        <p class="text-sm text-gray-600">Restant à Percevoir</p>
        <p class="text-2xl font-bold text-orange-600">{{ formatCurrency(totalRestant) }}</p>
      </div>
      <div class="bg-white rounded-lg shadow p-6 border-l-4 border-red-500">
        <p class="text-sm text-gray-600">En Retard</p>
        <p class="text-2xl font-bold text-red-600">{{ creancesEnRetard }} dossiers</p>
      </div>
    </div>

    <!-- Loader -->
    <div v-if="isLoading" class="flex justify-center items-center py-12">
      <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
    </div>

    <div v-else class="bg-white rounded-lg shadow overflow-hidden border border-gray-100">
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead class="bg-gray-50 border-b">
            <tr>
              <th class="p-4 font-semibold text-gray-700">ID</th>
              <th class="p-4 font-semibold text-gray-700">Client / Produit</th>
              <th class="p-4 font-semibold text-gray-700">Montant</th>
              <th class="p-4 font-semibold text-gray-700">Échéance</th>
              <th class="p-4 font-semibold text-gray-700">Tranches</th>
              <th class="p-4 font-semibold text-gray-700">Statut</th>
              <th class="p-4 font-semibold text-gray-700 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="debt in debts" :key="debt.id" class="border-b hover:bg-gray-50 transition">
              <td class="p-4 text-gray-500 text-sm">#{{ debt.id }}</td>
              <td class="p-4">
                <p class="font-medium text-gray-900">{{ debt.client?.nom || 'Client ID: ' + debt.client_id }}</p>
                <p class="text-xs text-gray-500">Produit: {{ debt.produit?.nom || debt.produit_id }}</p>
              </td>
              <td class="p-4 font-bold text-gray-800">{{ formatCurrency(debt.montant) }}</td>
              <td class="p-4 text-sm text-gray-600">
                {{ formatDate(debt.date_echeance) }}
                <div v-if="debt.id_premier_paiement" class="text-[10px] text-blue-500 font-bold uppercase mt-1">
                  ID 1er Pay : {{ debt.id_premier_paiement }}
                </div>
              </td>
              <td class="p-4 text-center">
                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                  {{ debt.nombre_tranche }}
                </span>
              </td>
              <td class="p-4">
                <span :class="getStatusClass(debt.statut)" class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                  {{ debt.statut }}
                </span>
                <div v-if="debt.is_complete" class="text-[10px] text-green-600 mt-1 font-bold">✓ COMPLET</div>
              </td>
              <td class="p-4 text-right">
                <div class="flex justify-end gap-2">
                  <button @click="openDetailModal(debt)" class="p-2 text-purple-600 hover:bg-purple-50 rounded-lg" title="Détails">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                  <button @click="openForm(debt)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg" title="Modifier">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                  </button>
                  <button @click="deleteDebt(debt.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg" title="Supprimer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-if="debts.length === 0" class="text-center py-10 text-gray-500 italic">Aucune donnée disponible.</div>
      </div>
    </div>

    <!-- Modal Formulaire -->
    <div v-if="isFormOpen" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl max-w-2xl w-full shadow-2xl overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gray-50">
          <h3 class="text-xl font-bold text-gray-800">{{ editingDebt ? 'Modifier' : 'Nouvelle' }} Créance</h3>
          <button @click="closeForm" class="text-gray-400 hover:text-gray-600 text-2xl">✕</button>
        </div>
        
        <form @submit.prevent="submitForm" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Client*</label>
              <select v-model="formData.client_id" required class="w-full px-4 py-2 border rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                <option :value="null" disabled>Sélectionner un client</option>
                <option v-for="c in clients" :key="c.id" :value="c.id">{{ c.nom }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Produit*</label>
              <select v-model="formData.produit_id" @change="onProduitChange" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                <option :value="null" disabled>Sélectionner un produit</option>
                <option v-for="p in produits" :key="p.id" :value="p.id">{{ p.nom }}</option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Montant Initial*</label>
              <input 
                v-model.number="formData.montant_initial" 
                type="number" 
                step="any" 
                required 
                
                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 font-semibold" 
              />
              <p v-if="formData.montant_initial" class="text-xs text-gray-500 mt-1">
                Prix du produit sélectionné
              </p>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Montant Total (avec intérêt 10%)*</label>
              <input v-model.number="formData.montant" type="number" step="any" required readonly class="w-full px-4 py-2 border rounded-lg bg-blue-50 font-bold text-blue-700 cursor-not-allowed" />
              <p v-if="formData.montant_initial" class="text-xs text-green-600 mt-1 font-semibold">
                +{{ formatCurrency(formData.montant - formData.montant_initial) }} d'intérêt
              </p>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Garantie*</label>
              <select v-model="formData.garantie_id" required class="w-full px-4 py-2 border rounded-lg">
                <option :value="null" disabled>Choisir garantie</option>
                <option v-for="g in garanties" :key="g.id" :value="g.id">{{ g.libelle || g.type }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Paiement*</label>
              <select v-model="formData.paiement_id" required class="w-full px-4 py-2 border rounded-lg">
                <option :value="null" disabled>Sélectionner un paiement</option>
                <option v-for="paiement in paiements" :key="paiement.id" :value="paiement.id">
                  #{{ paiement.id }} - {{ formatCurrency(paiement.montant) }} ({{ formatDate(paiement.date_paiement) }})
                </option>
              </select>
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Date Début*</label>
              <input v-model="formData.date_debut" type="date" required class="w-full px-4 py-2 border rounded-lg" />
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Échéance Finale*</label>
              <input v-model="formData.date_echeance" type="date" required class="w-full px-4 py-2 border rounded-lg" />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">ID Premier Paiement</label>
              <input v-model.number="formData.id_premier_paiement" type="number" class="w-full px-4 py-2 border rounded-lg bg-gray-50" />
            </div>
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Nbre Tranches</label>
              <input v-model.number="formData.nombre_tranche" type="number" min="1" class="w-full px-4 py-2 border rounded-lg" />
            </div>
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Statut</label>
              <select v-model="formData.statut" class="w-full px-4 py-2 border rounded-lg">
                <option value="en cours">En cours</option>
                <option value="payée">Payée</option>
                <option value="retard">Retard</option>
              </select>
            </div>
            <div class="flex items-center pt-5">
              <label class="flex items-center cursor-pointer">
                <input type="checkbox" v-model="formData.is_complete" class="w-4 h-4 text-blue-600 rounded">
                <span class="ml-2 text-sm text-gray-600 font-medium">Créance complète</span>
              </label>
            </div>
          </div>

          <div class="flex gap-3 pt-6 border-t">
            <button type="submit" class="flex-1 bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">
              {{ editingDebt ? 'Mettre à jour' : 'Enregistrer' }}
            </button>
            <button type="button" @click="closeForm" class="flex-1 bg-gray-100 text-gray-600 font-bold py-2 rounded-lg hover:bg-gray-200">
              Annuler
            </button>
          </div>
        </form>
      </div>
    </div>
  
    <!-- Modal Détails -->
    <div v-if="isDetailModalOpen" class="fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl max-w-3xl w-full shadow-2xl overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center bg-gradient-to-r from-purple-500 to-purple-600">
          <h3 class="text-xl font-bold text-white flex items-center gap-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            Détails de la Créance #{{ selectedDebt?.id }}
          </h3>
          <button @click="closeDetailModal" class="text-white hover:text-gray-200 text-2xl">✕</button>
        </div>
        
        <div v-if="selectedDebt" class="p-6 space-y-6 max-h-[70vh] overflow-y-auto">
          <!-- Informations principales -->
          <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 rounded-lg">
            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Informations Principales
            </h4>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Client</p>
                <p class="text-base font-bold text-gray-900">{{ selectedDebt.client?.nom || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Produit</p>
                <p class="text-base font-bold text-gray-900">{{ selectedDebt.produit?.nom || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Garantie</p>
                <p class="text-base font-bold text-gray-900">{{ selectedDebt.garantie?.libelle || selectedDebt.garantie?.type || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Statut</p>
                <span :class="getStatusClass(selectedDebt.statut)" class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase">
                  {{ selectedDebt.statut }}
                </span>
              </div>
            </div>
          </div>

          <!-- Informations financières -->
          <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-lg">
            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
              Informations Financières
            </h4>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Montant Initial</p>
                <p class="text-xl font-bold text-blue-600">{{ formatCurrency(selectedDebt.montant_initial || 0) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Intérêt (10%)</p>
                <p class="text-xl font-bold text-green-600">{{ formatCurrency((selectedDebt.montant || 0) - (selectedDebt.montant_initial || 0)) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Montant Total</p>
                <p class="text-2xl font-bold text-purple-600">{{ formatCurrency(selectedDebt.montant) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Nombre de Tranches</p>
                <p class="text-xl font-bold text-gray-900">{{ selectedDebt.nombre_tranche }}</p>
              </div>
            </div>
          </div>

          <!-- Dates importantes -->
          <div class="bg-gradient-to-r from-orange-50 to-yellow-50 p-6 rounded-lg">
            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              Dates Importantes
            </h4>
            <div class="grid grid-cols-3 gap-4">
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Date Début</p>
                <p class="text-base font-bold text-gray-900">{{ formatDate(selectedDebt.date_debut) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Date Échéance</p>
                <p class="text-base font-bold text-gray-900">{{ formatDate(selectedDebt.date_echeance) }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Premier Paiement</p>
                <p class="text-base font-bold text-gray-900">{{ formatDate(selectedDebt.date_premier_paiement) }}</p>
              </div>
            </div>
          </div>

          <!-- Informations complémentaires -->
          <div class="bg-gray-50 p-6 rounded-lg">
            <h4 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
              <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
              </svg>
              Informations Complémentaires
            </h4>
            <div class="grid grid-cols-2 gap-4">
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">ID Premier Paiement</p>
                <p class="text-base font-bold text-gray-900">{{ selectedDebt.id_premier_paiement || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Paiement ID</p>
                <p class="text-base font-bold text-gray-900">{{ selectedDebt.paiement_id || 'N/A' }}</p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Créance Complète</p>
                <p class="text-base font-bold" :class="selectedDebt.is_complete ? 'text-green-600' : 'text-red-600'">
                  {{ selectedDebt.is_complete ? '✓ Oui' : '✗ Non' }}
                </p>
              </div>
              <div>
                <p class="text-xs text-gray-500 uppercase font-semibold">Utilisateur ID</p>
                <p class="text-base font-bold text-gray-900">{{ selectedDebt.users_id || 'N/A' }}</p>
              </div>
            </div>
          </div>
        </div>

        <div class="p-6 border-t bg-gray-50 flex justify-end">
          <button @click="closeDetailModal" class="px-6 py-2 bg-purple-600 text-white font-bold rounded-lg hover:bg-purple-700 transition">
            Fermer
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { useAuthStore } from '@/stores/Auth'

const API_URL = 'http://localhost:8000/api'
const auth = useAuthStore()
const debts = ref([])
const clients = ref([])
const produits = ref([])
const garanties = ref([])
const paiements = ref([])

const isFormOpen = ref(false)
const isDetailModalOpen = ref(false)
const editingDebt = ref(null)
const selectedDebt = ref(null)
const isLoading = ref(false)

// Initialisation vide du formulaire
const formData = ref({
  montant: 0,
  montant_initial: null,
  date_echeance: '',
  date_premier_paiement: new Date().toISOString().split('T')[0],
  date_debut: new Date().toISOString().split('T')[0],
  id_premier_paiement: 0,
  garantie_id: null,
  client_id: null,
  produit_id: null,
  paiement_id: null,
  nombre_tranche: 1,
  statut: 'en cours',
  is_complete: false
})

/* -------------------- CALCUL AUTOMATIQUE DU MONTANT -------------------- */
const onProduitChange = () => {
  const selectedProduct = produits.value.find(p => p.id === formData.value.produit_id)
  if (selectedProduct && selectedProduct.prix) {
    formData.value.montant_initial = Number(selectedProduct.prix)
    // Calcul automatique : montant initial + 10% d'intérêt
    formData.value.montant = formData.value.montant_initial * 1.10
  }
}

// Watcher pour recalculer si montant_initial change manuellement
//

/* -------------------- API -------------------- */

// Chargement initial
const fetchInitialData = async () => {
  isLoading.value = true
  try {
    const config = { credentials: 'include' }
    const [resDebts, resClients, resProds, resGars, resPaiements] = await Promise.all([
      $fetch('http://localhost:8000/api/creance', config),
      $fetch('http://localhost:8000/api/clients', config),
      $fetch('http://localhost:8000/api/produit', config),
      $fetch('http://localhost:8000/api/garantie', config),
      $fetch('http://localhost:8000/api/paiement', config)
    ])
    
    debts.value = resDebts.data || resDebts
    clients.value = resClients.data || resClients
    produits.value = resProds.data || resProds
    garanties.value = resGars.data || resGars
    paiements.value = resPaiements.data || resPaiements
  } catch (e) {
    console.error('❌ Erreur chargement données créances', e)
  } finally {
    isLoading.value = false
  }
}

const submitForm = async () => {
  try {
    await auth.initCsrf() 
    const xsrfToken = useCookie('XSRF-TOKEN').value

    // Nettoyage du payload
    const payload = {
      montant: Number(formData.value.montant),
      montant_initial: Number(formData.value.montant_initial),
      date_echeance: formData.value.date_echeance,
      date_premier_paiement: formData.value.date_premier_paiement,
      date_debut: formData.value.date_debut,
      garantie_id: Number(formData.value.garantie_id),
      users_id: auth.user?.id || 4,
      client_id: Number(formData.value.client_id),
      produit_id: Number(formData.value.produit_id),
      paiement_id: Number(formData.value.paiement_id),
      id_premier_paiement: formData.value.id_premier_paiement ? Number(formData.value.id_premier_paiement) : null,
      nombre_tranche: Number(formData.value.nombre_tranche) || 1,
      is_complete: Boolean(formData.value.is_complete)
    }

    const url = editingDebt.value 
      ? `${API_URL}/creance/${editingDebt.value.id}`
      : `${API_URL}/creance`

    const method = editingDebt.value ? 'PUT' : 'POST'

    await $fetch(url, {
      method: method,
      body: payload,
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-XSRF-TOKEN': xsrfToken || ''
      }
    })

    await fetchInitialData()
    closeForm()
  } catch (e) {
    if (e.response && e.response._data && e.response._data.errors) {
        console.error("🔥 Erreurs de validation Laravel :", e.response._data.errors)
        alert("Erreur de validation : " + Object.values(e.response._data.errors).flat().join('\n'))
    } else {
        console.error("❌ Erreur inconnue", e)
    }
  }
}

const deleteDebt = async (id) => {
  if (!confirm('Supprimer cette créance ?')) return
  try {
    await auth.initCsrf()
    const xsrfToken = useCookie('XSRF-TOKEN').value
    
    await $fetch(`http://localhost:8000/api/creance/${id}`, {
      method: 'DELETE',
      credentials: 'include',
      headers: {
        'X-XSRF-TOKEN': xsrfToken || ''
      }
    })
    await fetchInitialData()
  } catch (e) {
    console.error('❌ Erreur suppression créance', e)
  }
}

/* -------------------- UI HELPERS -------------------- */
const openForm = (debt = null) => {
  if (debt) {
    editingDebt.value = debt
    formData.value = { 
        ...debt,
        // Formatage des dates pour les inputs HTML <date>
        date_debut: debt.date_debut?.split('T')[0],
        date_echeance: debt.date_echeance?.split('T')[0],
        date_premier_paiement: debt.date_premier_paiement?.split('T')[0]
    }
  } else {
    editingDebt.value = null
    formData.value = {
      montant: 0,
      montant_initial: null,
      date_echeance: '',
      date_premier_paiement: new Date().toISOString().split('T')[0],
      date_debut: new Date().toISOString().split('T')[0],
      id_premier_paiement: 0,
      garantie_id: null,
      client_id: null,
      produit_id: null,
      paiement_id: null,
      nombre_tranche: 1,
      statut: 'en cours',
      is_complete: false
    }
  }
  isFormOpen.value = true
}

const closeForm = () => {
  isFormOpen.value = false
  editingDebt.value = null
}

const openDetailModal = (debt) => {
  selectedDebt.value = debt
  isDetailModalOpen.value = true
}

const closeDetailModal = () => {
  isDetailModalOpen.value = false
  selectedDebt.value = null
}

onMounted(fetchInitialData)

// Helpers Formats
const totalCreances = computed(() => debts.value.reduce((sum, d) => sum + Number(d.montant), 0))
const totalRestant = computed(() => debts.value.filter(d => d.statut !== 'payée').reduce((sum, d) => sum + Number(d.montant), 0))
const creancesEnRetard = computed(() => debts.value.filter(d => d.statut === 'retard').length)
const formatCurrency = (v) => new Intl.NumberFormat('fr-FR').format(v) + ' FCFA'
const formatDate = (d) => d ? new Date(d).toLocaleDateString('fr-FR') : 'N/A'

const getStatusClass = (statut) => {
  const s = statut?.toLowerCase()
  if (s === 'payée') return 'bg-green-100 text-green-700'
  if (s === 'retard') return 'bg-red-100 text-red-700'
  return 'bg-blue-100 text-blue-700'
}
</script>