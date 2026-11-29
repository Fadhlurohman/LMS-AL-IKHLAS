import { defineStore } from 'pinia'
import api from '../services/api'

export const useAuthStore = defineStore('auth', {
  state: () => ({
    user: JSON.parse(localStorage.getItem('user') || 'null'),
    token: localStorage.getItem('token') || null,
    loading: false,
    error: null,
  }),
  getters: {
    isAuthenticated: (state) => !!state.token,
    role: (state) => state.user?.role || null,
    isAdmin: (state) => state.user?.role === 'admin',
    isTeacher: (state) => state.user?.role === 'teacher',
    isParent: (state) => state.user?.role === 'parent',
  },
  actions: {
    async login(loginPayload) {
      this.loading = true
      this.error = null
      try {
        const response = await api.post('/auth/login', loginPayload)
        const { user, token } = response.data.data
        this.user = user
        this.token = token
        localStorage.setItem('token', token)
        localStorage.setItem('user', JSON.stringify(user))
        return user
      } catch (err) {
        this.error = err.response?.data?.message || 'Gagal login ke sistem.'
        throw err
      } finally {
        this.loading = false
      }
    },
    async fetchUser() {
      if (!this.token) return null
      try {
        const res = await api.get('/auth/me')
        this.user = res.data.data
        localStorage.setItem('user', JSON.stringify(this.user))
        return this.user
      } catch (err) {
        this.logout()
      }
    },
    async logout() {
      try {
        if (this.token) {
          await api.post('/auth/logout')
        }
      } catch (err) {
        // ignore
      } finally {
        this.user = null
        this.token = null
        localStorage.removeItem('token')
        localStorage.removeItem('user')
      }
    }
  }
})
