// plugins/auth.client.js
import { useAuth } from '~/composables/useAuth'

export default defineNuxtPlugin((nuxtApp) => {
  const auth = useAuth()
  auth.initAuth()
  
  return {
    provide: {
      auth
    }
  }
})





