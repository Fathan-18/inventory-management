import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import { authService } from '@/services/authService'

export const useAuthStore = defineStore('auth', () => {
  const token = ref(localStorage.getItem('auth_token'))
  const user = ref(JSON.parse(localStorage.getItem('auth_user') || 'null'))
  const loading = ref(false)

  const isAuthenticated = computed(() => Boolean(token.value))

  function persistAuth(newToken, newUser) {
    token.value = newToken
    user.value = newUser
    localStorage.setItem('auth_token', newToken)
    localStorage.setItem('auth_user', JSON.stringify(newUser))
  }

  function clearAuth() {
    token.value = null
    user.value = null
    localStorage.removeItem('auth_token')
    localStorage.removeItem('auth_user')
  }

  async function login(credentials) {
    loading.value = true
    try {
      const response = await authService.login(credentials)
      persistAuth(response.data.token, response.data.user)
      return response
    } finally {
      loading.value = false
    }
  }

  async function logout() {
    try {
      if (token.value) {
        await authService.logout()
      }
    } finally {
      clearAuth()
    }
  }

  async function fetchUser() {
    if (!token.value) return null

    const response = await authService.me()
    user.value = response.data
    localStorage.setItem('auth_user', JSON.stringify(response.data))
    return response.data
  }

  return {
    token,
    user,
    loading,
    isAuthenticated,
    login,
    logout,
    fetchUser,
    clearAuth,
  }
})
