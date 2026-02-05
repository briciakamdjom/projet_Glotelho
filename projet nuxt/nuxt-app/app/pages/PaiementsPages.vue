<template>
  <div class="space-y-6 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
      <div>
        <h2 class="text-3xl font-bold text-gray-900">Gestion des Paiements</h2>
        <p class="text-gray-600 mt-1">Enregistrer les transactions clients</p>
      </div>
      <button @click="openForm()" class="px-4 py-2 bg-blue-600 text-white rounded-xl shadow-md hover:bg-blue-700 flex items-center gap-2 transition disabled:opacity-50" :disabled="isLoading">
        <PlusIcon class="w-4 h-4" />
        Nouveau Paiement
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-lg shadow p-6 border-l-4 border-teal-500 relative">
        <p class="text-sm text-gray-600">Total Transactions</p>
        <p class="text-2xl font-bold text-teal-600">{{ paiements.length }}</p>
        <div v-if="isLoading" class="absolute top-2 right-2 animate-spin text-teal-500"><Loader2Icon class="w-4 h-4" /></div>
      </div>
      <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <p class="text-sm text-gray-600">Montant Total Recouvré</p>
        <p class="text-2xl font-bold text-green-600">{{ formatCurrency(totalMontant) }}</p>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden relative">
      <div v-if="isLoading && paiements.length > 0" class="absolute inset-0 bg-white/50 backdrop-blur-[1px] flex items-center justify-center z-10">
        <Loader2Icon class="w-8 h-8 animate-spin text-blue-600" />
      </div>

      <table class="w-full">
        <thead class="bg-gray-50 border-b">
          <tr>
            <th class="text-left p-4">Client</th>
            <th class="text-left p-4">Contact</th>
            <th class="text-left p-4">Montant</th>
            <th class="text-left p-4">Date</th>
            <th class="text-left p-4">Méthode</th>
            <th class="text-right p-4">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="paiements.length === 0 && !isLoading">
            <td colspan="6" class="p-8 text-center text-gray-500 italic">Aucun paiement enregistré.</td>
          </tr>
          <tr v-for="paiement in paiements" :key="paiement.id" class="border-t hover:bg-gray-50 transition">
            <td class="p-4 font-medium">{{ paiement.nom }} {{ paiement.prenom }}</td>
            <td class="p-4 text-sm text-gray-600">{{ paiement.contact || 'N/A' }}</td>
            <td class="p-4 font-bold text-teal-700">{{ formatCurrency(paiement.montant_paye) }}</td>
            <td class="p-4">{{ formatDate(paiement.date_paiement) }}</td>
            <td class="p-4">
              <span :class="getMethodClass(paiement.methode_paiement)" class="px-3 py-1 rounded-full text-xs font-bold">
                {{ paiement.methode_paiement }}
              </span>
            </td>
            <td class="p-4 text-right flex justify-end gap-2">
              <button @click="editPaiement(paiement)" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Modifier">
                <EditIcon class="w-4 h-4" />
              </button>
              <button @click="deletePaiement(paiement.id)" class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition" title="Supprimer">
                <TrashIcon class="w-4 h-4" />
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="isFormOpen" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white p-6 rounded-2xl w-full max-w-lg shadow-2xl">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-xl font-bold">{{ editingId ? 'Modifier le Paiement' : 'Nouveau Paiement Direct' }}</h3>
            <button @click="closeForm" class="text-gray-400 hover:text-gray-600"><XIcon /></button>
        </div>

        <form @submit.prevent="submitForm" class="space-y-4">
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-bold mb-1 text-gray-700">Nom*</label>
              <input type="text" v-model="form.nom" required placeholder="Ex: Diop" class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
            <div>
              <label class="block text-sm font-bold mb-1 text-gray-700">Prénom*</label>
              <input type="text" v-model="form.prenom" required placeholder="Ex: Amadou" class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
          </div>

          <div>
            <label class="block text-sm font-bold mb-1 text-gray-700">Contact / Téléphone</label>
            <input type="text" v-model="form.contact" placeholder="+221 ..." class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none" />
          </div>

          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-bold mb-1 text-gray-700">Montant (FCFA)*</label>
              <input type="number" v-model.number="form.montant_paye" required min="1" class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none" />
            </div>
             <div>
              <label class="block text-sm font-bold mb-1 text-gray-700">Méthode*</label>
              <select v-model="form.methode_paiement" required class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none">
                <option value="Espèces">Espèces</option>
                <option value="Carte Bancaire">Carte Bancaire</option>
                <option value="Mobile Money">Mobile Money</option>
              </select>
            </div>
          </div>

          <div>
            <label class="block text-sm font-bold mb-1 text-gray-700">Date du paiement*</label>
            <input type="date" v-model="form.date_paiement" required class="w-full border rounded-xl p-3 focus:ring-2 focus:ring-blue-500 outline-none" />
          </div>

          <div class="flex justify-end gap-2 pt-4 border-t mt-4">
            <button type="button" @click="closeForm" class="px-4 py-2 text-gray-500 hover:text-gray-700" :disabled="isSubmitting">Annuler</button>
            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-xl font-bold shadow-lg hover:bg-blue-700 transition flex items-center gap-2" :disabled="isSubmitting">
              <Loader2Icon v-if="isSubmitting" class="w-4 h-4 animate-spin" />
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
import { PlusIcon, EditIcon, TrashIcon, XIcon, Loader2Icon } from 'lucide-vue-next'

const auth = useAuthStore()
const config = useRuntimeConfig()

// Status states
const isLoading = ref(false)
const isSubmitting = ref(false)
const isFormOpen = ref(false)
const editingId = ref(null)

// Data state
const paiements = ref([])

const form = ref({
  nom: '',
  prenom: '',
  contact: '',
  montant_paye: 0,
  date_paiement: new Date().toISOString().split('T')[0],
  methode_paiement: 'Espèces',
  user_id: null
})

/* --- LOGIQUE API --- */

const fetchData = async () => {
  isLoading.value = true
  try {
    const opts = { credentials: 'include' }
    const res = await $fetch(`${config.public.apiUrl}/api/paiement`, opts)
    paiements.value = res.data || res
  } catch (e) {
    console.error('Erreur chargement:', e)
  } finally {
    isLoading.value = false
  }
}

const submitForm = async () => {
  isSubmitting.value = true
  try {
    await auth.initCsrf()
    
    const currentUserId = auth.user?.id || auth.user?.data?.id || 4;

    const payload = {
      ...form.value,
      montant_paye: Number(form.value.montant_paye),
      user_id: currentUserId 
    }

    const method = editingId.value ? 'PUT' : 'POST'
    const url = editingId.value 
      ? `${config.public.apiUrl}/api/paiement/${editingId.value}`
      : `${config.public.apiUrl}/api/paiement`

    await $fetch(url, {
      method,
      body: payload,
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || ''
      }
    })

    await fetchData()
    closeForm()
  } catch (e) {
    alert("Erreur lors de l'enregistrement. Vérifiez les données.")
    console.error(e)
  } finally {
    isSubmitting.value = false
  }
}

const deletePaiement = async (id) => {
  if (!confirm('Supprimer cette transaction ?')) return
  isLoading.value = true
  try {
    await auth.initCsrf()
    await $fetch(`${config.public.apiUrl}/api/paiement/${id}`, {
      method: 'DELETE',
      credentials: 'include',
      headers: { 'X-XSRF-TOKEN': useCookie('XSRF-TOKEN').value || '' }
    })
    await fetchData()
  } catch (e) {
    console.error('Erreur suppression:', e)
    isLoading.value = false
  }
}

/* --- HELPERS --- */

const openForm = () => {
  resetForm()
  isFormOpen.value = true
}

const closeForm = () => {
  isFormOpen.value = false
  resetForm()
}

const editPaiement = (p) => {
  editingId.value = p.id
  form.value = {
    nom: p.nom,
    prenom: p.prenom,
    contact: p.contact || '',
    montant_paye: p.montant_paye,
    date_paiement: p.date_paiement?.split('T')[0],
    methode_paiement: p.methode_paiement,
    user_id: p.user_id
  }
  isFormOpen.value = true
}

const resetForm = () => {
  editingId.value = null
  form.value = {
    nom: '',
    prenom: '',
    contact: '',
    montant_paye: 0,
    date_paiement: new Date().toISOString().split('T')[0],
    methode_paiement: 'Espèces',
    user_id: auth.user?.id || null
  }
}

const formatCurrency = (v) => new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF' }).format(v)
const formatDate = (d) => d ? new Date(d).toLocaleDateString('fr-FR') : 'N/A'
const totalMontant = computed(() => paiements.value.reduce((s, p) => s + Number(p.montant_paye || 0), 0))

const getMethodClass = (m) => {
  const styles = { 
    'Espèces': 'bg-green-100 text-green-700', 
    'Carte Bancaire': 'bg-blue-100 text-blue-700', 
    'Mobile Money': 'bg-orange-100 text-orange-700' 
  }
  return styles[m] || 'bg-gray-100 text-gray-700'
}

onMounted(fetchData)
</script>