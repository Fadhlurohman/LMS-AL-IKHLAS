<template>
  <div class="min-h-screen bg-slate-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center">
      <div class="w-16 h-16 bg-emerald-600 rounded-2xl mx-auto flex items-center justify-center text-white font-bold text-2xl shadow-lg shadow-emerald-600/20 mb-4">
        MI
      </div>
      <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">LMS MI Al-Ikhlas</h2>
      <p class="mt-2 text-sm text-gray-600">Sistem Informasi Pembelajaran & Akademik Madrasah</p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
      <div class="bg-white py-8 px-4 shadow-sm border border-gray-100 sm:rounded-2xl sm:px-10">
        <!-- Error Alert -->
        <div v-if="errorMessage" class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-start space-x-2">
          <span>{{ errorMessage }}</span>
        </div>

        <form class="space-y-5" @submit.prevent="handleLogin">
          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Email atau Username</label>
            <input 
              v-model="form.login" 
              type="text" 
              required 
              placeholder="Contoh: admin atau nama@alikhlas.sch.id"
              class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition text-sm text-gray-800"
            />
          </div>

          <div>
            <label class="block text-sm font-semibold text-gray-700 mb-1">Kata Sandi</label>
            <input 
              v-model="form.password" 
              type="password" 
              required 
              placeholder="Masukkan password"
              class="w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition text-sm text-gray-800"
            />
          </div>

          <button 
            type="submit" 
            :disabled="loading"
            class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition disabled:opacity-50"
          >
            <span v-if="!loading">Masuk ke Sistem</span>
            <span v-else>Memverifikasi...</span>
          </button>
        </form>

        <!-- Quick Demo Accounts Helper -->
        <div class="mt-6 pt-6 border-t border-gray-100">
          <p class="text-xs font-semibold text-gray-500 mb-2 uppercase tracking-wider text-center">Akun Uji Coba Cepat</p>
          <div class="grid grid-cols-3 gap-2">
            <button 
              type="button" 
              @click="setDemo('admin', 'admin123')"
              class="text-xs py-1.5 px-2 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 font-medium rounded border border-gray-200 transition text-center"
            >
              Admin
            </button>
            <button 
              type="button" 
              @click="setDemo('guru_ahmad', 'password123')"
              class="text-xs py-1.5 px-2 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 font-medium rounded border border-gray-200 transition text-center"
            >
              Guru
            </button>
            <button 
              type="button" 
              @click="setDemo('ortu_hendra', 'password123')"
              class="text-xs py-1.5 px-2 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 font-medium rounded border border-gray-200 transition text-center"
            >
              Orang Tua
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const authStore = useAuthStore()
const router = useRouter()

const form = reactive({
  login: '',
  password: '',
})

const loading = ref(false)
const errorMessage = ref('')

const setDemo = (user, pass) => {
  form.login = user
  form.password = pass
}

const handleLogin = async () => {
  loading.value = true
  errorMessage.value = ''
  try {
    const user = await authStore.login(form)
    if (user.role === 'admin') {
      router.push('/admin/dashboard')
    } else if (user.role === 'teacher') {
      router.push('/teacher/dashboard')
    } else if (user.role === 'parent') {
      router.push('/parent/dashboard')
    } else {
      router.push('/')
    }
  } catch (err) {
    errorMessage.value = err.response?.data?.message || 'Login gagal, periksa email/username dan kata sandi.'
  } finally {
    loading.value = false
  }
}
</script>
