<template>
  <div class="space-y-6 p-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center gap-4 mb-6">
      <div class="flex-1">
        <h2 class="text-3xl font-bold text-gray-900">Gestion des Clients</h2>
        <p class="text-gray-600 mt-1">Gérez vos clients et leurs scores</p>
      </div>

      <div class="flex-shrink-0">
        <button
          @click="openForm"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700"
        >
          Nouveau Client
        </button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-600">Total Clients</p>
        <p class="text-2xl font-bold text-blue-600">{{ clients.length }}</p>
      </div>

      <div class="bg-white rounded-lg shadow p-6">
        <p class="text-sm text-gray-600">Score Élevé (>= 80)</p>
        <p class="text-2xl font-bold text-green-600">{{ clientsScoreHaut }}</p>
      </div>
    </div>

    <!-- Search -->
    <div class="bg-white rounded-lg shadow p-6">
      <input
        v-model="searchTerm"
        type="text"
        placeholder="Rechercher par nom ou contact..."
        class="w-full border rounded-lg p-2"
      />
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
      <table class="w-full">
        <thead class="bg-gray-50">
          <tr>
            <th class="p-4 text-left">ID</th>
            <th class="p-4 text-left">Nom</th>
            <th class="p-4 text-left">Contact</th>
            <th class="p-4 text-left">Score</th>
            <th class="p-4 text-left">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="client in filteredClients"
            :key="client.id"
            class="border-t hover:bg-gray-50"
          >
            <td class="p-4 text-blue-600">{{ client.id }}</td>
            <td class="p-4">{{ client.nom }}</td>
            <td class="p-4">{{ client.contact || 'N/A' }}</td>
            <td class="p-4 font-bold" :class="getScoreClass(client.score)">
              {{ client.score || 0 }}
            </td>
            <td class="p-4 flex gap-2">
              <button
                @click="editClient(client)"
                class="text-blue-600 hover:underline"
              >
                Modifier
              </button>
              <button
                @click="deleteClient(client.id)"
                class="text-red-600 hover:underline"
              >
                Supprimer
              </button>
            </td>
          </tr>

          <tr v-if="filteredClients.length === 0">
            <td colspan="5" class="p-8 text-center text-gray-500">
              Aucun client trouvé
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <!-- Modal Form -->
    <div
      v-if="isFormOpen"
      class="fixed inset-0 bg-black/30 flex items-center justify-center z-50"
    >
      <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h3 class="text-xl font-bold mb-4">
          {{ editingClient ? 'Modifier Client' : 'Nouveau Client' }}
        </h3>

        <form @submit.prevent="submitForm" class="space-y-4">
          <div>
            <label class="block mb-1">Nom *</label>
            <input
              v-model="form.nom"
              required
              class="w-full border rounded-lg p-2"
            />
          </div>

          <div>
            <label class="block mb-1">Contact</label>
            <input
              v-model="form.contact"
              class="w-full border rounded-lg p-2"
            />
          </div>

          <div>
            <label class="block mb-1">Score</label>
            <input
              type="number"
              v-model.number="form.score"
              min="0"
              max="100"
              class="w-full border rounded-lg p-2"
            />
          </div>

          <div class="flex justify-end gap-2 pt-4">
            <button
              type="button"
              @click="closeForm"
              class="px-4 py-2 border rounded-lg"
              :disabled="saving"
            >
              Annuler
            </button>

            <button
              type="submit"
              :disabled="saving"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg flex items-center gap-2 disabled:opacity-60"
            >
              <span
                v-if="saving"
                class="h-4 w-4 animate-spin border-2 border-white border-t-transparent rounded-full"
              ></span>

              <span>
                {{ saving ? 'Enregistrement...' : (editingClient ? 'Modifier' : 'Ajouter') }}
              </span>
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

const auth = useAuthStore()

const clients = ref([])
const searchTerm = ref('')
const isFormOpen = ref(false)
const editingClient = ref(null)
const saving = ref(false)

const form = ref({
  nom: '',
  contact: '',
  score: 0
})

/* ---------------- API ---------------- */

const fetchClients = async () => {
  try {
    const res = await $fetch('http://localhost:8000/api/clients', {
      credentials: 'include'
    })
    clients.value = Array.isArray(res) ? res : res.data || []
  } catch (e) {
    console.error(e)
  }
}

const submitForm = async () => {
  saving.value = true
  try {
    await auth.initCsrf()
    const xsrfToken = useCookie('XSRF-TOKEN').value

    const url = editingClient.value
      ? `http://localhost:8000/api/clients/${editingClient.value.id}`
      : 'http://localhost:8000/api/clients'

    const method = editingClient.value ? 'PUT' : 'POST'

    await $fetch(url, {
      method,
      body: form.value,
      credentials: 'include',
      headers: {
        'X-XSRF-TOKEN': xsrfToken || '',
        'X-Requested-With': 'XMLHttpRequest'
      }
    })

    await fetchClients()
    closeForm()
  } catch (e) {
    console.error('Erreur sauvegarde', e)
  } finally {
    saving.value = false
  }
}

const deleteClient = async (id) => {
  if (!confirm('Supprimer ce client ?')) return
  try {
    await auth.initCsrf()
    const xsrfToken = useCookie('XSRF-TOKEN').value

    await $fetch(`http://localhost:8000/api/clients/${id}`, {
      method: 'DELETE',
      credentials: 'include',
      headers: { 'X-XSRF-TOKEN': xsrfToken || '' }
    })

    await fetchClients()
  } catch (e) {
    console.error(e)
  }
}

/* ---------------- UI ---------------- */

// 🔹 Modification ici : tri par ID décroissant (du plus récent au plus ancien)
const filteredClients = computed(() => {
  const search = searchTerm.value.toLowerCase()

  let result = clients.value.filter(c =>
    c.nom?.toLowerCase().includes(search) ||
    c.contact?.toLowerCase().includes(search)
  )

  result.sort((a, b) => b.id - a.id) // tri décroissant

  return result
})

const clientsScoreHaut = computed(() =>
  clients.value.filter(c => c.score >= 80).length
)

const openForm = () => {
  form.value = { nom: '', contact: '', score: 0 }
  editingClient.value = null
  isFormOpen.value = true
}

const closeForm = () => {
  isFormOpen.value = false
  editingClient.value = null
}

const editClient = (client) => {
  editingClient.value = client
  form.value = {
    nom: client.nom,
    contact: client.contact,
    score: client.score
  }
  isFormOpen.value = true
}

const getScoreClass = (score) => {
  if (score >= 80) return 'text-green-600'
  if (score >= 50) return 'text-yellow-600'
  return 'text-red-600'
}

onMounted(fetchClients)
</script>
