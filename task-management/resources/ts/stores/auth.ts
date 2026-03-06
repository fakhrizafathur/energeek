import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import api from '@/services/api'
import type { User } from '@/types/user'

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const token = ref<string | null>(null)
  const loading = ref(false)
  const error = ref<string | null>(null)

  const isAuthenticated = computed(() => !!user.value && !!token.value)

  const setToken = (t: string) => {
    token.value = t
    localStorage.setItem('auth_token', t)
    api.defaults.headers.common['Authorization'] = `Bearer ${t}`
  }

  const clearToken = () => {
    token.value = null
    user.value = null
    localStorage.removeItem('auth_token')
    delete api.defaults.headers.common['Authorization']
  }

  const login = async (email: string, password: string) => {
    loading.value = true
    error.value = null
    try {
      const response = await api.post('/auth/login', { email, password })
      if (response.data.success) {
        setToken(response.data.data.token)
        user.value = response.data.data.user
        return response.data.data
      }
    } catch (err: any) {
      error.value = err.response?.data?.message || 'Login failed'
      throw err
    } finally {
      loading.value = false
    }
  }

  const logout = async () => {
    loading.value = true
    try {
      await api.post('/auth/logout')
    } catch (err) {
      console.error('Logout error:', err)
    } finally {
      clearToken()
      loading.value = false
    }
  }

  const fetchUser = async () => {
    try {
      const response = await api.get('/auth/user')
      if (response.data.success) {
        user.value = response.data.data
        return response.data.data
      }
    } catch (err: any) {
      clearToken()
      throw err
    }
  }

  return {
    user,
    token,
    loading,
    error,
    isAuthenticated,
    setToken,
    clearToken,
    login,
    logout,
    fetchUser,
  }
})
