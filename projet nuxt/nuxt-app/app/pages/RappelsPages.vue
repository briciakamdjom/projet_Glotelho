<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import {
  Plus, Edit, Trash2, Search, Filter, Send, Mail, MessageSquare,
  Phone, FileText, BellOff, ChevronLeft, ChevronRight,
  ChevronDown, X
} from 'lucide-vue-next'

// --- Types (Harmonisés avec Laravel) ---
interface Reminder {
  id: string | number
  date_rappel: string // Correspond à votre Ressource Laravel
  type: string
  contenu: string
  statut: string
  // Champs optionnels pour la gestion locale
  id_creance?: string | number 
}

// --- Configuration API ---
const config = useRuntimeConfig()
const apiUrl = config.public.apiUrl || 'http://localhost:8000'

// --- États ---
const reminders = ref<Reminder[]>([])
const loading = ref(false)
const searchTerm = ref('')
const filterType = ref('tous')
const filterStatut = ref('tous')
const filterDateFrom = ref('')
const filterDateTo = ref('')
const showAdvancedFilters = ref(false)
const showForm = ref(false)
const editingReminder = ref<Reminder | null>(null)
const currentPage = ref(1)
const itemsPerPage = 10

const formData = ref({
  id_creance: '',
  date_rappel: '',
  type: 'Email',
  contenu: '',
})

// --- Appels API ---

const fetchReminders = async () => {
  loading.value = true
  try {
    // Appel vers votre route Laravel (ex: GET /api/rappels)
    const response = await $fetch<any>(`${apiUrl}/api/rappels`, { credentials: 'include' })
    reminders.value = response.data // On récupère les données formatées par RappelResource
  } catch (e) {
    console.error("Erreur lors du chargement des rappels", e)
  } finally {
    loading.value = false
  }
}

const handleSubmit = async () => {
  try {
    const url = editingReminder.value 
      ? `${apiUrl}/api/rappels/${editingReminder.value.id}` 
      : `${apiUrl}/api/rappels`
    
    const method = editingReminder.value ? 'PUT' : 'POST'

    await $fetch(url, {
      method,
      body: {
        ...formData.value,
        // Conversion de la date pour Laravel si nécessaire
        date_rappel: formData.value.date_rappel.replace('T', ' ')
      },
      credentials: 'include'
    })

    await fetchReminders() // Rafraîchir la liste
    cancelForm()
  } catch (e) {
    alert("Erreur lors de l'enregistrement")
  }
}

const deleteReminder = async (id: number | string) => {
  if (!confirm('Supprimer ce rappel ?')) return
  try {
    await $fetch(`${apiUrl}/api/rappels/${id}`, { method: 'DELETE', credentials: 'include' })
    await fetchReminders()
  } catch (e) {
    console.error(e)
  }
}

// --- Logique locale (inchangée mais adaptée aux noms de champs) ---

onMounted(fetchReminders)

const filteredReminders = computed(() => {
  return reminders.value.filter(reminder => {
    const matchesSearch = !searchTerm.value || 
      reminder.contenu.toLowerCase().includes(searchTerm.value.toLowerCase())
    const matchesType = filterType.value === 'tous' || reminder.type === filterType.value
    const matchesStatut = filterStatut.value === 'tous' || reminder.statut === filterStatut.value
    return matchesSearch && matchesType && matchesStatut
  })
})

const paginatedReminders = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage
  return filteredReminders.value.slice(start, start + itemsPerPage)
})

const totalPages = computed(() => Math.ceil(filteredReminders.value.length / itemsPerPage))

// --- Helpers ---
const formatDateShort = (dateString: string) => {
  if (!dateString) return ''
  return new Date(dateString).toLocaleDateString('fr-FR', {
    day: '2-digit', month: '2-digit', hour: '2-digit', minute: '2-digit'
  })
}

const getStatusVariant = (statut: string) => {
  const s = statut.toLowerCase()
  if (s.includes('envoyé')) return 'success'
  if (s.includes('échoué')) return 'destructive'
  return 'warning'
}

const getTypeIcon = (type: string) => {
  if (type === 'Email') return Mail
  if (type === 'SMS') return MessageSquare
  return Phone
}

const cancelForm = () => {
  showForm.value = false
  editingReminder.value = null
  formData.value = { id_creance: '', date_rappel: '', type: 'Email', contenu: '' }
}

const openEditForm = (reminder: Reminder) => {
  editingReminder.value = reminder
  formData.value = {
    id_creance: reminder.id_creance?.toString() || '',
    date_rappel: reminder.date_rappel.slice(0, 16),
    type: reminder.type,
    contenu: reminder.contenu
  }
  showForm.value = true
}

const stats = computed(() => ({
  total: reminders.value.length,
  pending: reminders.value.filter(r => r.statut.toLowerCase().includes('planifié')).length,
  sent: reminders.value.filter(r => r.statut.toLowerCase().includes('envoyé')).length
}))
</script>

<template>
  <div class="space-y-6 p-4">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">📅 Rappels</h1>
        <p class="text-gray-600">Gérez les notifications clients</p>
      </div>
      
      <div class="flex items-center gap-3">
        <div class="flex bg-white p-2 rounded-lg border shadow-sm">
          <div class="px-4 border-r text-center">
            <div class="text-xl font-bold text-blue-600">{{ stats.total }}</div>
            <div class="text-[10px] uppercase text-gray-400">Total</div>
          </div>
          <div class="px-4 text-center">
            <div class="text-xl font-bold text-green-600">{{ stats.sent }}</div>
            <div class="text-[10px] uppercase text-gray-400">Envoyés</div>
          </div>
        </div>
        <Button @click="showForm = true" class="bg-blue-600 hover:bg-blue-700">
          <Plus class="w-4 h-4 mr-2" /> Nouveau
        </Button>
      </div>
    </div>

    <div class="bg-white p-4 rounded-xl border flex gap-4">
      <div class="flex-1 relative">
        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
        <Input v-model="searchTerm" placeholder="Rechercher dans les messages..." class="pl-10" />
      </div>
      <select v-model="filterStatut" class="border rounded-md px-3 text-sm">
        <option value="tous">Tous les statuts</option>
        <option value="Planifié">Planifiés</option>
        <option value="Envoyé">Envoyés</option>
      </select>
    </div>

    <div class="bg-white rounded-xl border shadow-sm overflow-hidden">
      <table class="w-full text-left">
        <thead class="bg-gray-50 text-xs uppercase text-gray-500 font-semibold border-b">
          <tr>
            <th class="p-4">Date Prévue</th>
            <th class="p-4">Type</th>
            <th class="p-4">Message</th>
            <th class="p-4">Statut</th>
            <th class="p-4">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-for="reminder in paginatedReminders" :key="reminder.id" class="hover:bg-gray-50">
            <td class="p-4 text-sm font-medium">{{ formatDateShort(reminder.date_rappel) }}</td>
            <td class="p-4">
              <div class="flex items-center gap-2 text-sm">
                <component :is="getTypeIcon(reminder.type)" class="w-4 h-4 text-gray-400" />
                {{ reminder.type }}
              </div>
            </td>
            <td class="p-4 text-sm text-gray-600 max-w-xs truncate">{{ reminder.contenu }}</td>
            <td class="p-4">
              <Badge :variant="getStatusVariant(reminder.statut)">{{ reminder.statut }}</Badge>
            </td>
            <td class="p-4">
              <div class="flex gap-2">
                <Button variant="ghost" size="sm" @click="openEditForm(reminder)">
                  <Edit class="w-4 h-4 text-blue-600" />
                </Button>
                <Button variant="ghost" size="sm" @click="deleteReminder(reminder.id)">
                  <Trash2 class="w-4 h-4 text-red-500" />
                </Button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
      <div v-if="loading" class="p-8 text-center text-gray-400">Chargement...</div>
    </div>
  </div>
</template>