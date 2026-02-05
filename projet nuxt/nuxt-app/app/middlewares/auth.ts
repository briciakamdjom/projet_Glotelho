export default defineNuxtRouteMiddleware(async () => {
  const auth = useAuthStore()

  // Essaie de récupérer l'utilisateur si non chargé
  if (!auth.user) {
    await auth.fetchUser()
  }

  // Si toujours pas d'utilisateur -> redirection vers home
  if (!auth.user) {
    return navigateTo('/')
  }
})
