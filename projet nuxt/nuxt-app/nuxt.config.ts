export default defineNuxtConfig({
  devtools: { enabled: true },
  
  modules: ['@pinia/nuxt', '@nuxtjs/tailwindcss', 'nuxt-auth-utils'],

  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://localhost:8000/api',
      apiUrl: process.env.NUXT_PUBLIC_API_URL || 'http://localhost:8000'
    },
    
    oauth: {
      github: {
        clientId: "Ov23liPpRKIo0OpyKUTw", 
        clientSecret: "e00c33aef301f7099c3dd79366047e8b7d401ac5", 
      },
    },
  },

  app: {
    head: {
      title: 'Mon Application',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'Application Laravel + Nuxt' }
      ]
    }
  }
})