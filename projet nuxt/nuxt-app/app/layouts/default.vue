<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRouter, useRoute } from '#app'
import HeaderBar from '~/components/HeaderBar.vue'
import Sidebar from '~/components/Sidebar.vue'
import { useAuthStore } from '~/stores/Auth'

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()

const sidebarOpen = ref(true)
const user = computed(() => auth.user)

// Déconnexion
const handleLogout = async () => {
  await auth.logout()
  router.push('/') // redirection vers home
  sidebarOpen.value = false
}

// Détecte les pages publiques
const publicPages = ['/login', '/register']
const isPublicPage = computed(() => publicPages.includes(route.path))
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Header uniquement si ce n'est pas une page publique -->
    <HeaderBar
      v-if="!isPublicPage"
      
      @toggleSidebar="sidebarOpen = !sidebarOpen"
      @logout="handleLogout"
    />

    <div class="flex">
      <!-- Sidebar uniquement si ce n'est pas une page publique -->
      <Sidebar v-if="!isPublicPage" :open="sidebarOpen" @close="sidebarOpen = false" />

      <!-- Contenu principal -->
      <main class="flex-1 p-6 lg:p-8">
        <div class="max-w-7xl mx-auto">
          <slot />
        </div>
      </main>
    </div>

    <!-- Overlay mobile uniquement si sidebar visible et pas page publique -->
    <div
      v-if="sidebarOpen && !isPublicPage"
      class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden"
      @click="sidebarOpen = false"
    />
  </div>
</template>
