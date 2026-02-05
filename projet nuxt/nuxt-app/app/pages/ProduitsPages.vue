<template>
  <div class="space-y-6 p-6">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
      <div>
        <h2 class="text-3xl font-bold text-gray-900">Gestion des Produits</h2>
        <p class="text-gray-600 mt-1">Gérez votre catalogue de produits</p>
      </div>
      <button @click="openForm()" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 flex items-center gap-2 transition-colors">
        <Plus class="w-4 h-4" />
        Nouveau Produit
      </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-600">Total Produits</p>
          <p class="text-2xl font-bold text-purple-600">{{ products.length }}</p>
        </div>
        <div class="p-3 bg-purple-100 rounded-lg"><Box class="w-6 h-6 text-purple-600" /></div>
      </div>
      
      <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-600">Types Uniques</p>
          <p class="text-2xl font-bold text-indigo-600">{{ types.length }}</p>
        </div>
        <div class="p-3 bg-indigo-100 rounded-lg"><Tag class="w-6 h-6 text-indigo-600" /></div>
      </div>
      
      <div class="bg-white rounded-lg shadow p-6 flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-600">Prix Moyen</p>
          <p class="text-2xl font-bold text-yellow-600">{{ formatCurrency(averagePrice) }}</p>
        </div>
        <div class="p-3 bg-yellow-100 rounded-lg"><DollarSign class="w-6 h-6 text-yellow-600" /></div>
      </div>
    </div>

    <div class="bg-white rounded-lg shadow p-4">
      <div class="relative max-w-md">
        <input v-model="searchTerm" type="text" placeholder="Rechercher par nom..." class="w-full pl-4 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 outline-none" />
      </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full">
          <thead class="bg-gray-50 border-b">
            <tr>
              <th class="text-left p-4 font-semibold text-gray-700">Nom</th>
              <th class="p-4 text-left font-semibold text-gray-700">Prix</th>
              <th class="p-4 text-left font-semibold text-gray-700">Type</th>
              <th class="p-4 text-left font-semibold text-gray-700">Marque</th>
              <th class="p-4 text-right font-semibold text-gray-700">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="product in filteredProducts" :key="product.id" class="border-t hover:bg-gray-50 transition">
              <td class="p-4 font-medium">{{ product.nom }}</td>
              <td class="p-4 font-bold text-green-700">{{ formatCurrency(product.prix) }}</td>
              <td class="p-4 text-sm">{{ getTypeName(product.type_id) }}</td>
              <td class="p-4 text-sm text-gray-600">{{ getMarqueName(product.marque_id) }}</td>
              <td class="p-4 text-right">
                <div class="flex justify-end gap-2">
                  <button @click="openForm(product)" class="p-2 hover:bg-blue-50 text-blue-600 rounded-lg"><Edit2 class="w-4 h-4" /></button>
                  <button @click="deleteProduct(product.id)" class="p-2 hover:bg-red-50 text-red-600 rounded-lg"><Trash2 class="w-4 h-4" /></button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <div v-if="isFormOpen" class="fixed inset-0 bg-black/40 backdrop-blur-sm flex items-center justify-center z-50 p-4">
      <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-purple-600 p-4 text-white">
          <h3 class="text-xl font-bold">{{ editingId ? 'Modifier le Produit' : 'Ajouter un Produit' }}</h3>
        </div>
        <form @submit.prevent="submitForm" class="p-6 space-y-4">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Nom du Produit*</label>
            <input type="text" v-model="form.nom" required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-purple-500 outline-none" />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Prix (FCFA)*</label>
            <input type="number" v-model.number="form.prix" required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-purple-500 outline-none" />
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">Type*</label>
              <select v-model="form.type_id" required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                <option value="" disabled>Sélectionner un type</option>
                <option v-for="t in types" :key="t.id" :value="t.id">{{ t.nom }}</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-semibold text-gray-700 mb-1">Marque*</label>
              <select v-model="form.marque_id" required class="w-full border rounded-lg p-2.5 focus:ring-2 focus:ring-purple-500 outline-none bg-white">
                <option value="" disabled>Sélectionner une marque</option>
                <option v-for="m in marques" :key="m.id" :value="m.id">{{ m.nom }}</option>
              </select>
            </div>
          </div>
          
          <div class="flex justify-end gap-3 pt-6">
            <button type="button" @click="closeForm" class="px-5 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Annuler</button>
            <button type="submit" class="px-5 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 font-bold shadow-lg transition-transform active:scale-95">
              Enregistrer
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, computed, onMounted } from 'vue'
import { Plus, Edit2, Trash2, Box, Tag, DollarSign } from 'lucide-vue-next'

// Accès au store auth pour le CSRF (à adapter selon votre nom de store)
const auth = useAuthStore() 

// State
const products = ref([])
const types = ref([])
const marques = ref([])
const isFormOpen = ref(false)
const editingId = ref(null)
const searchTerm = ref('')

const form = ref({
  nom: '',
  prix: 0,
  type_id: '',
  marque_id: ''
})

// --- CHARGEMENT DES DONNÉES (FETCH) ---

const loadData = async () => {
  try {
    const baseUrl = 'http://localhost:8000/api'
    const config = { credentials: 'include' }

    const [prodRes, typeRes, marqueRes] = await Promise.all([
      $fetch(`${baseUrl}/produit`, config),
      $fetch(`${baseUrl}/type`, config),
      $fetch(`${baseUrl}/marque`, config)
    ])
    
    // Normalisation des données comme dans votre logique client
    products.value = Array.isArray(prodRes) ? prodRes : prodRes.data || []
    types.value = Array.isArray(typeRes) ? typeRes : typeRes.data || []
    marques.value = Array.isArray(marqueRes) ? marqueRes : marqueRes.data || []
    
  } catch (e) {
    console.error('❌ Erreur fetch catalogue', e)
  }
}

// --- SOUMISSION AVEC SÉCURITÉ CSRF ---

const submitForm = async () => {
  try {
    // 1. Initialiser le CSRF (Sanctum)
    await auth.initCsrf() 
    
    // 2. Récupérer le token depuis le cookie
    const xsrfToken = useCookie('XSRF-TOKEN').value

    const url = editingId.value 
      ? `http://localhost:8000/api/produit/${editingId.value}`
      : 'http://localhost:8000/api/produit'

    const method = editingId.value ? 'PUT' : 'POST'

    // 3. Requête configurée avec headers de sécurité
    await $fetch(url, {
      method: method,
      body: {
        nom: form.value.nom,
        prix: String(form.value.prix),
        type_id: parseInt(form.value.type_id),
        marque_id: parseInt(form.value.marque_id)
      },
      credentials: 'include',
      headers: {
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-XSRF-TOKEN': xsrfToken || ''
      }
    })

    // 4. Rafraîchir et fermer
    await loadData()
    closeForm()
    console.log('✅ Produit enregistré avec succès')
  } catch (e) {
    console.error('❌ Erreur soumission produit', e)
    if (e.response?._data) console.log('Détails validation:', e.response._data)
  }
}

// --- SUPPRESSION ---

const deleteProduct = async (id) => {
  if (!confirm('Supprimer ce produit ?')) return
  try {
    await auth.initCsrf()
    const xsrfToken = useCookie('XSRF-TOKEN').value

    await $fetch(`http://localhost:8000/api/produit/${id}`, { 
      method: 'DELETE',
      credentials: 'include',
      headers: {
        'X-XSRF-TOKEN': xsrfToken || ''
      }
    })
    await loadData()
  } catch (e) {
    console.error('❌ Erreur suppression', e)
  }
}

// --- HELPERS INTERFACE ---

const openForm = (prod = null) => {
  if (prod) {
    editingId.value = prod.id
    form.value = { 
      nom: prod.nom, 
      prix: prod.prix, 
      type_id: prod.type_id, 
      marque_id: prod.marque_id 
    }
  } else {
    editingId.value = null
    form.value = { nom: '', prix: 0, type_id: '', marque_id: '' }
  }
  isFormOpen.value = true
}

const closeForm = () => { isFormOpen.value = false }

const getTypeName = (id) => types.value.find(t => t.id === id)?.nom || `Type ${id}`
const getMarqueName = (id) => marques.value.find(m => m.id === id)?.nom || `Marque ${id}`

const formatCurrency = (v) => new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'XOF', minimumFractionDigits: 0 }).format(v)

const averagePrice = computed(() => {
  if (products.value.length === 0) return 0
  return products.value.reduce((acc, p) => acc + Number(p.prix), 0) / products.value.length
})

const filteredProducts = computed(() => {
  return products.value.filter(p => p.nom.toLowerCase().includes(searchTerm.value.toLowerCase()))
})

onMounted(loadData)

</script>