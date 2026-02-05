<script setup lang="ts">
import { ref, onMounted } from 'vue';
import { User, Mail, MapPin, ShieldCheck, Save, Trash2 } from 'lucide-vue-next';
import { useAuthStore } from '@/stores/Auth';

definePageMeta({
  layout: 'default',
});

const auth = useAuthStore();

// Données du formulaire liées au store auth
const form = ref({
  name: auth.user?.name || '',
  email: auth.user?.email || '',
  
});

// Fonction pour sauvegarder les modifications (appelle votre ProfileController@update)
const updateProfile = async () => {
  try {
    // Exemple d'appel API vers votre contrôleur Laravel
    await $fetch('/api/user/profile-information', {
      method: 'PUT',
      body: form.value,
    });
    alert('Profil mis à jour !');
  } catch (error) {
    console.error('Erreur lors de la mise à jour', error);
  }
};

onMounted(() => {
  auth.restoreSession();
});
</script>

<template>
  <div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-4xl mx-auto space-y-6">
      
      <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 flex flex-col md:flex-row items-center gap-6">
        <div class="w-24 h-24 bg-gradient-to-tr from-blue-600 to-purple-600 rounded-full flex items-center justify-center text-white text-3xl font-bold shadow-lg">
          {{ auth.user?.name?.substring(0, 2).toUpperCase() }}
        </div>
        <div class="text-center md:text-left">
          <h1 class="text-2xl font-bold text-gray-900">{{ auth.user?.name }}</h1>
          <p class="text-gray-500 flex items-center justify-center md:justify-start gap-2">
            <ShieldCheck class="w-4 h-4 text-green-500" />
            Utilisateur vérifié
          </p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="md:col-span-1 space-y-6">
          <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <h3 class="font-bold text-gray-900 mb-4">Coordonnées</h3>
            <div class="space-y-4">
              <div class="flex items-center gap-3 text-gray-600">
                <Mail class="w-5 h-5 text-blue-500" />
                <span class="text-sm">{{ auth.user?.email }}</span>
              </div>
              
            </div>
          </div>
        </div>

        <div class="md:col-span-2">
          <form @submit.prevent="updateProfile" class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 space-y-6">
            <h3 class="font-bold text-gray-900 border-b pb-4">Paramètres du compte</h3>
            
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                <div class="relative">
                  <User class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" />
                  <input v-model="form.name" type="text" class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" />
                </div>
              </div>

              <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Adresse Email</label>
                <div class="relative">
                  <Mail class="absolute left-3 top-2.5 w-5 h-5 text-gray-400" />
                  <input v-model="form.email" type="email" class="w-full pl-10 pr-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 outline-none" />
                </div>
              </div>

              </div>

            <div class="flex justify-end gap-3 pt-4">
              <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition flex items-center gap-2">
                <Save class="w-4 h-4" />
                Enregistrer les changements
              </button>
            </div>
          </form>

          <div class="mt-6 bg-red-50 border border-red-100 p-6 rounded-2xl flex justify-between items-center">
            <div>
              <h4 class="text-red-800 font-bold">Supprimer le compte</h4>
              <p class="text-red-600 text-sm">Cette action est irréversible.</p>
            </div>
            <button class="bg-red-600 text-white p-2 rounded-lg hover:bg-red-700 transition">
              <Trash2 class="w-5 h-5" />
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>