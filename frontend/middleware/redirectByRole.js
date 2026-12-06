export default defineNuxtRouteMiddleware((to, from) => {
  const authToken = useCookie('auth_token').value
  const role = useCookie('user_role').value

  if (!authToken) return navigateTo('/login')

  if (role === 'client' && to.path !== '/tickets') {
    return navigateTo('/tickets')
  }

  if (role === 'support' && to.path !== '/dashboard') {
    return navigateTo('/dashboard')
  }
})
