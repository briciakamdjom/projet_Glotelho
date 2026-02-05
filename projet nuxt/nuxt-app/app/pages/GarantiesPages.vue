<template>
  <div class="p-6 space-y-6 bg-gray-50 min-h-screen">
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
      <div>
        <h1 class="text-3xl font-extrabold text-gray-900">Gestion des Garanties</h1>
        <p class="text-gray-500">Suivi des sûretés et actifs déposés par les clients</p>
      </div>
      <button 
        @click="openForm" 
        class="flex items-center gap-2 px-6 py-3 bg-indigo-600 text-white rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg shadow-indigo-200"
      >
        <PlusIcon class="w-5 h-5" />
        Nouvelle Garantie
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm font-medium">Valeur Totale Garanties</p>
        <p class="text-2xl font-black text-indigo-600">{{ formatMoney(totalValeur) }}</p>
      </div>
      <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
        <p class="text-gray-500 text-sm font-medium">Garanties Actives</p>
        <p class="text-2xl font-black text-green-600">{{ garantiesActives }}</p>
      </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left">
          <thead class="bg-gray-50 border-b border-gray-100">
            <tr>
              <th class="p-4 font-bold text-gray-600">Client</th>
              <th class="p-4 font-bold text-gray-600">Type de Bien</th>
              <th class="p-4 font-bold text-gray-600">Montant estimé</th>
              <th class="p-4 font-bold text-gray-600">Validité</th>
              <th class="p-4 font-bold text-gray-600">Statut</th>
              <th class="p-4 font-bold text-gray-600 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-50">
            <tr v-for="garantie in garanties" :key="garantie.id" class="hover:bg-indigo-50/30 transition">
              <td class="p-4 font-semibold text-gray-900">{{ garantie.client_id}}</td>
              <td class="p-4 text-gray-600">{{ garantie.type }}</td>
              <td class="p-4 font-mono font-bold">{{ formatMoney(garantie.montant) }}</td>
              <td class="p-4 text-sm text-gray-500">{{ garantie.temps_de_validite || 'N/A' }}</td>
              <td class="p-4">
                <span :class="getStatusBadge(garantie.statut)" class="px-3 py-1 rounded-full text-xs font-bold uppercase">
                  {{ garantie.statut }}
                </span>
              </td>
              <td class="p-4 text-right">
                <div class="flex justify-end gap-2">
                  <button @click="editGarantie(garantie)" class="p-2 text-indigo-600 hover:bg-indigo-100 rounded-lg transition">
                    <EditIcon class="w-4 h-4" />
                  </button>
                  <button @click="deleteGarantie(garantie.id)" class="p-2 text-red-600 hover:bg-red-100 rounded-lg transition">
                    <TrashIcon class="w-4 h-4" />
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="garanties.length === 0">
              <td colspan="6" class="p-10 text-center text-gray-400 italic">Aucune garantie enregistrée</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="isFormOpen" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white w-full max-w-lg rounded-3xl shadow-2xl overflow-hidden animate-in fade-in zoom-in duration-200">
        <div class="bg-indigo-600 p-6 text-white">
          <h3 class="text-xl font-bold">{{ editingId ? 'Modifier la Garantie' : 'Nouvelle Garantie' }}</h3>
          <p class="text-indigo-100 text-sm">Remplissez les informations relatives au gage ou à la caution.</p>
        </div>

        <form @submit.prevent="submitForm" class="p-6 space-y-4">
          <div>
            <label class="block text-sm font-bold">Propriétaire (Client)*</label>
            <select v-model="form.client_id" required class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
              <option value="" disabled>Sélectionner un client</option>
              <option v-for="client in clients" :key="client.id" :value="client.id">
                {{ client.nom }}
              </option>
            </select>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
              <label class="block text-sm font-bold text-gray-700 mb-1">Type de Garantie*</label>
              <input v-model="form.type" type="text" placeholder="Ex: Titre Foncier, Véhicule, Bijoux" required class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition" />
            </div>

            <div>
              <label class="block text-sm font-bold text-gray-700 mb-1">Montant Estimé*</label>
              <input v-model.number="form.montant" type="number" required class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition" />
            </div>

            <div>
              <label class="block text-sm font-bold text-gray-700 mb-1">Statut*</label>
              <select v-model="form.statut" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition">
                <option value="actif">Actif</option>
                <option value="en_attente">En attente</option>
                <option value="restitue">Restitué</option>
                <option value="saisi">Saisi</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-sm font-bold text-gray-700 mb-1">Temps de Validité</label>
            <input v-model="form.temps_de_validite" type="text" placeholder="Ex: 12 mois, Permanent, Jusqu'au 10/10/2026" class="w-full p-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none transition" />
          </div>

          <div class="flex justify-end gap-3 pt-4">
            <button type="button" @click="isFormOpen = false" class="px-6 py-3 text-gray-500 font-bold hover:bg-gray-100 rounded-xl transition">Annuler</button>
            <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 shadow-lg shadow-indigo-100 transition">
              {{ editingId ? 'Mettre à jour' : 'Enregistrer' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '~/stores/Auth'
import { PlusIcon, TrashIcon, EditIcon } from 'lucide-vue-next'

const auth = useAuthStore()
const config = useRuntimeConfig()

// State
const garanties = ref([])
const clients = ref([])
const isFormOpen = ref(false)
const editingId = ref(null)

const form = ref({
  type: '',
  montant: 0,
  temps_de_validite: '',
  statut: 'actif',
  client_id: ''
})

/* --- RÉCUPÉRATION DES DONNÉES --- */

const fetchData = async () => {
  // 1. Charger les CLIENTS (pour le menu déroulant)
  try {
    const resC = await $fetch(`${config.public.apiUrl}/api/clients`, { 
      credentials: 'include' 
    })
    // Extraction flexible (gère resC.data ou resC direct)
    clients.value = resC.data || resC
    console.log("✅ Clients chargés pour le select:", clients.value)
  } catch (e) {
    console.error('❌ Erreur lors du chargement des clients:', e)
  }

  // 2. Charger les GARANTIES (pour le tableau)
  try {
    const resG = await $fetch(`${config.public.apiUrl}/api/garantie`, { 
      credentials: 'include' 
    })
    garanties.value = resG.data || resG
    console.log("✅ Garanties chargées:", garanties.value)
  } catch (e) {
    console.warn('⚠️ Route garanties introuvable (404). Vérifiez votre API Laravel.')
  }
}

const submitForm = async () => {
  try {
    await auth.initCsrf()
    const xsrfToken = useCookie('XSRF-TOKEN').value

    const method = editingId.value ? 'PUT' : 'POST'
    const url = editingId.value 
      ? `${config.public.apiUrl}/api/garantie/${editingId.value}`
      : `${config.public.apiUrl}/api/garantie`

    await $fetch(url, {
      method,
      body: form.value,
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-XSRF-TOKEN': xsrfToken || ''
      }
    })

    await fetchData()
    isFormOpen.value = false
    resetForm()
  } catch (e) {
    console.error('Erreur soumission:', e)
  }
}

const deleteGarantie = async (id) => {
  if (!confirm('Voulez-vous supprimer cette garantie ?')) return
  try {
    await auth.initCsrf()
    await $fetch(`${config.public.apiUrl}/api/garantie/${id}`, {
      method: 'DELETE',
      credentials: 'include',
      headers: { 'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || '' }
    })
    fetchData()
  } catch (e) {
    console.error('Erreur suppression:', e)
  }
}

/* --- HELPERS --- */

const openForm = () => {
  resetForm()
  isFormOpen.value = true
}

const editGarantie = (g) => {
  editingId.value = g.id
  form.value = { ...g, client_id: g.client_id }
  isFormOpen.value = true
}

const resetForm = () => {
  editingId.value = null
  form.value = { type: '', montant: 0, temps_de_validite: '', statut: 'actif', client_id: '' }
}

const formatMoney = (v) => new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(v)

const getStatusBadge = (s) => {
  const styles = {
    actif: 'bg-green-100 text-green-700',
    en_attente: 'bg-orange-100 text-orange-700',
    restitue: 'bg-blue-100 text-blue-700',
    saisi: 'bg-red-100 text-red-700'
  }
  return styles[s] || 'bg-gray-100 text-gray-700'
}

const totalValeur = computed(() => {
  if (!Array.isArray(garanties.value)) return 0
  return garanties.value.reduce((acc, g) => acc + (Number(g.montant) || 0), 0)
})

const garantiesActives = computed(() => {
  if (!Array.isArray(garanties.value)) return 0
  return garanties.value.filter(g => g.statut === 'actif').length
})

onMounted(fetchData)
</script>