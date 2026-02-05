export default defineNuxtRouteMiddleware(async (to, from) => {
  const auth = useAuthStore()

  if (auth.user) {
    return navigateTo('/dashboard')
  }
})
