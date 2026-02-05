<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50/30 to-indigo-50/30 p-4 md:p-6 space-y-6">
    <!-- HEADER -->
    <div class="bg-white/80 backdrop-blur-sm rounded-2xl shadow-sm border border-gray-200 p-6">
      <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
          <h1 class="text-3xl md:text-4xl font-bold bg-gradient-to-r from-blue-600 via-indigo-600 to-purple-600 bg-clip-text text-transparent flex items-center gap-3">
            <Settings class="w-8 h-8 md:w-10 md:h-10 text-indigo-600" />
            Configuration Système
          </h1>
          <p class="text-gray-600 mt-2 flex items-center gap-2">
            <Zap class="w-4 h-4" />
            Gestion des types et marques
          </p>
        </div>
      </div>
    </div>

    <!-- ACTIONS -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <button
        @click="openModal('type')"
        class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition flex items-center gap-4"
      >
        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
          <Tag class="w-6 h-6" />
        </div>
        <div>
          <p class="font-bold">Types</p>
          <p class="text-sm text-blue-600">{{ types.length }} configuré(s)</p>
        </div>
      </button>

      <button
        @click="openModal('marque')"
        class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:shadow-md transition flex items-center gap-4"
      >
        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center">
          <Award class="w-6 h-6" />
        </div>
        <div>
          <p class="font-bold">Marques</p>
          <p class="text-sm text-indigo-600">{{ marques.length }} configurée(s)</p>
        </div>
      </button>
    </div>

    <!-- LISTES -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <!-- TYPES -->
      <div class="bg-white rounded-2xl shadow border">
        <div class="p-4 border-b flex justify-between items-center">
          <h3 class="font-bold">Types</h3>
          <button @click="openModal('type')" class="text-blue-600">
            <Plus class="w-4 h-4" />
          </button>
        </div>
        <div class="p-4 space-y-2">
          <div
            v-for="type in types"
            :key="type.id"
            class="flex justify-between items-center p-2 border rounded-lg"
          >
            <span>{{ type.nom }}</span>
            <div class="flex gap-2">
              <button @click="editItem('type', type)">
                <Edit class="w-4 h-4 text-blue-600" />
              </button>
              <button @click="removeItem('type', type.id)">
                <Trash2 class="w-4 h-4 text-red-600" />
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- MARQUES -->
      <div class="bg-white rounded-2xl shadow border">
        <div class="p-4 border-b flex justify-between items-center">
          <h3 class="font-bold">Marques</h3>
          <button @click="openModal('marque')" class="text-indigo-600">
            <Plus class="w-4 h-4" />
          </button>
        </div>
        <div class="p-4 space-y-2">
          <div
            v-for="marque in marques"
            :key="marque.id"
            class="flex justify-between items-center p-2 border rounded-lg"
          >
            <div>
              <p class="font-medium">{{ marque.nom }}</p>
              <p class="text-xs text-gray-500">
                {{ getTypeName(marque.type_id || marque.id_type) }}
              </p>
            </div>
            <div class="flex gap-2">
              <button @click="editItem('marque', marque)">
                <Edit class="w-4 h-4 text-indigo-600" />
              </button>
              <button @click="removeItem('marque', marque.id)">
                <Trash2 class="w-4 h-4 text-red-600" />
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL -->
    <div v-if="showModal" class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
      <div class="bg-white rounded-xl w-full max-w-md">
        <div class="p-4 font-bold border-b flex justify-between">
          {{ isEditing ? 'Modifier' : 'Ajouter' }}
          <button @click="closeModal"><X /></button>
        </div>

        <div class="p-4 space-y-4">
          <input
            v-model="currentItem.nom"
            placeholder="Nom"
            class="w-full border px-3 py-2 rounded"
          />

          <textarea
            v-if="modalType === 'type'"
            v-model="currentItem.description"
            placeholder="Description"
            class="w-full border px-3 py-2 rounded"
          />

          <select
            v-if="modalType === 'marque'"
            v-model="currentItem.type_id"
            class="w-full border px-3 py-2 rounded"
          >
            <option value="">Sélectionner un type</option>
            <option v-for="t in types" :key="t.id" :value="t.id">
              {{ t.nom }}
            </option>
          </select>

          <div class="flex gap-2">
            <button @click="closeModal" class="flex-1 border rounded py-2">
              Annuler
            </button>
            <button
              @click="saveItem"
              :disabled="!isFormValid"
              class="flex-1 bg-blue-600 text-white rounded py-2 disabled:bg-gray-300"
            >
              Enregistrer
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useAuthStore } from '~/stores/Auth'
import { Plus, Trash2, Tag, Award, Settings, Zap, Edit, X } from 'lucide-vue-next'

const auth = useAuthStore()
const config = useRuntimeConfig()
const apiUrl = config.public.apiUrl || 'http://localhost:8000'

const types = ref<any[]>([])
const marques = ref<any[]>([])

const showModal = ref(false)
const modalType = ref<'type' | 'marque'>('type')
const isEditing = ref(false)
const currentItem = ref<any>({})
const editingId = ref<number | null>(null)

const fetchData = async () => {
  const [t, m] = await Promise.all([
    $fetch<any>(`${apiUrl}/api/type`, { credentials: 'include' }),
    $fetch<any>(`${apiUrl}/api/marque`, { credentials: 'include' })
  ])
  types.value = t.data || t
  marques.value = m.data || m
}

const openModal = (type: 'type' | 'marque', item?: any) => {
  modalType.value = type
  isEditing.value = !!item
  editingId.value = item?.id || null
  currentItem.value = item
    ? { ...item }
    : type === 'type'
      ? { nom: '', description: '' }
      : { nom: '', type_id: '' }
  showModal.value = true
}

const isFormValid = computed(() =>
  modalType.value === 'type'
    ? !!currentItem.value.nom
    : !!currentItem.value.nom && !!currentItem.value.type_id
)

const saveItem = async () => {
  await auth.initCsrf()
  const token = useCookie('XSRF-TOKEN').value
  const method = isEditing.value ? 'PUT' : 'POST'
  const url = isEditing.value
    ? `${apiUrl}/api/${modalType.value}/${editingId.value}`
    : `${apiUrl}/api/${modalType.value}`

  await $fetch(url, {
    method,
    body: currentItem.value,
    credentials: 'include',
    headers: { 'X-XSRF-TOKEN': token ? decodeURIComponent(token) : '' }
  })

  await fetchData()
  closeModal()
}

const removeItem = async (type: string, id: number) => {
  if (!confirm('Supprimer ?')) return
  await auth.initCsrf()
  const token = useCookie('XSRF-TOKEN').value
  await $fetch(`${apiUrl}/api/${type}/${id}`, {
    method: 'DELETE',
    credentials: 'include',
    headers: { 'X-XSRF-TOKEN': token ? decodeURIComponent(token) : '' }
  })
  fetchData()
}

const editItem = (type: any, item: any) => openModal(type, item)
const closeModal = () => { showModal.value = false; currentItem.value = {} }
const getTypeName = (id: any) => types.value.find(t => t.id == id)?.nom || ''
onMounted(fetchData)
</script>
