// composables/useAuth.js
import { ref, computed } from 'vue'

export const useAuth = () => {
  const user = ref(null)
  const loading = ref(false)
  const error = ref(null)

  const isAuthenticated = computed(() => !!user.value)
  const isSupport = computed(() => user.value?.role === 'support')
  const isClient = computed(() => user.value?.role === 'client')

  const createApiClient = () => {
    const baseURL = 'https://tickets-api-eb7o.onrender.com/api'

    const request = async (endpoint, options = {}) => {
      const authToken = localStorage.getItem('auth_token')

      const config = {
        method: options.method || 'GET',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          ...(authToken && { Authorization: `Bearer ${authToken}` }),
          ...options.headers
        },
        ...options
      }

      if (options.body && ['POST', 'PUT', 'PATCH'].includes(config.method)) {
        config.body = JSON.stringify(options.body)
      }

      try {
        const response = await fetch(`${baseURL}${endpoint}`, config)

        if (!response.ok) {
          if (response.status === 401 && process.client) {
            logout()
            window.location.href = '/login'
          }

          let errorMessage = `HTTP error! status: ${response.status}`
          try {
            const errorData = await response.json()
            errorMessage = errorData.message || errorData.error || errorMessage
          } catch {}
          throw new Error(errorMessage)
        }

        return await response.json()
      } catch (err) {
        console.error('Request error:', err)
        throw err
      }
    }

    return {
      get: (endpoint) => request(endpoint),
      post: (endpoint, data) => request(endpoint, { method: 'POST', body: data }),
      put: (endpoint, data) => request(endpoint, { method: 'PUT', body: data }),
      delete: (endpoint) => request(endpoint, { method: 'DELETE' })
    }
  }

  const api = createApiClient()

  const getAuthToken = () => {
    return localStorage.getItem('auth_token')
  }

  const initAuth = async () => {
    if (process.client) {
      const authToken = localStorage.getItem('auth_token')

      if (!authToken) {
        user.value = null
        return
      }

      try {
        const res = await api.get('/user')
        user.value = res.user || res.data || res
        localStorage.setItem('user', JSON.stringify(user.value))
      } catch (err) {
        console.error('Failed to fetch user in initAuth:', err)
        logout()
      }
    }
  }

  const login = async (credentials) => {
    loading.value = true
    error.value = null

    try {
      const res = await api.post('/login', credentials)

      const authToken = res.token || res.access_token
      const userData = res.user || res.data

      if (!authToken || !userData) {
        throw new Error('Invalid response from server')
      }

      localStorage.setItem('auth_token', authToken)
      localStorage.setItem('user', JSON.stringify(userData))

      user.value = userData

      return { success: true, user: userData }
    } catch (err) {
      error.value = err.message || 'Login failed'
      return { success: false, error: error.value }
    } finally {
      loading.value = false
    }
  }

  const register = async (userData) => {
    loading.value = true
    error.value = null

    try {
      const res = await api.post('/register', userData)

      const authToken = res.token || res.access_token
      const userInfo = res.user || res.data

      if (!authToken || !userInfo) {
        throw new Error('Invalid response from server')
      }

      localStorage.setItem('auth_token', authToken)
      localStorage.setItem('user', JSON.stringify(userInfo))

      user.value = userInfo

      return { success: true, user: userInfo }
    } catch (err) {
      error.value = err.message || 'Registration failed'
      return { success: false, error: error.value }
    } finally {
      loading.value = false
    }
  }

  const logout = () => {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
    user.value = null
    error.value = null
  }

  const fetchUser = async () => {
    try {
      const res = await api.get('/user')
      user.value = res.user || res.data || res
    } catch (err) {
      console.error('Error fetching user:', err)
    }
  }

  const clearError = () => {
    error.value = null
  }

  // Ticket Replies APIs
  const getTicketReplies = async (ticketId) => {
    try {
      const res = await api.get(`/tickets/${ticketId}/replies`)
      return res.data || []
    } catch {
      throw new Error('فشل في تحميل الردود')
    }
  }

  const addTicketReply = async (ticketId, message) => {
    try {
      const res = await api.post(`/tickets/${ticketId}/replies`, { message })
      return res.data
    } catch {
      throw new Error('فشل في إضافة الرد')
    }
  }

  const updateTicketReply = async (replyId, message) => {
    try {
      const res = await api.put(`/replies/${replyId}`, { message })
      return res.data
    } catch {
      throw new Error('فشل في تحديث الرد')
    }
  }

  const deleteTicketReply = async (replyId) => {
    try {
      await api.delete(`/replies/${replyId}`)
      return true
    } catch {
      throw new Error('فشل في حذف الرد')
    }
  }

  return {
    user,
    loading,
    error,
    isAuthenticated,
    isSupport,
    isClient,
    login,
    register,
    logout,
    fetchUser,
    initAuth,
    clearError,
    api,
    getAuthToken,
    getTicketReplies,
    addTicketReply,
    updateTicketReply,
    deleteTicketReply
  }
}
