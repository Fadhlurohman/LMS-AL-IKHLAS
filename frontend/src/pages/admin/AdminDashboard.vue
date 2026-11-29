<template>
  <DashboardLayout>
    <div class="space-y-6">
      <!-- Title & Greeting -->
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Dashboard Utama</h1>
        <p class="text-sm text-gray-500">Ringkasan aktivitas dan statistik data akademik madrasah</p>
      </div>

      <!-- Loading State -->
      <div v-if="loading" class="text-center py-12 text-gray-500">
        Memuat data statistik...
      </div>

      <!-- Stats Grid -->
      <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
            <GraduationCap class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Siswa</p>
            <p class="text-2xl font-bold text-gray-900">{{ stats.total_students || 0 }}</p>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
            <Users class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Guru</p>
            <p class="text-2xl font-bold text-gray-900">{{ stats.total_teachers || 0 }}</p>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
            <School class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Kelas</p>
            <p class="text-2xl font-bold text-gray-900">{{ stats.total_classes || 0 }}</p>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
            <UserCheck class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Orang Tua / Wali</p>
            <p class="text-2xl font-bold text-gray-900">{{ stats.total_parents || 0 }}</p>
          </div>
        </div>
      </div>

      <!-- Information Card -->
      <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <h3 class="font-bold text-gray-900 mb-2">Informasi Penting</h3>
        <p class="text-sm text-gray-600 leading-relaxed">
          Selamat datang di panel pengelolaan LMS MI Al-Ikhlas. Seluruh data akademik siswa, guru, orang tua, dan penugasan kelas dapat dikelola secara terpusat melalui menu di bilah navigasi samping kiri.
        </p>
      </div>
    </div>
  </DashboardLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DashboardLayout from '../../layouts/DashboardLayout.vue'
import api from '../../services/api'
import { GraduationCap, Users, School, UserCheck } from 'lucide-vue-next'

const stats = ref({})
const loading = ref(true)

onMounted(async () => {
  try {
    const res = await api.get('/dashboard')
    stats.value = res.data.data
  } catch (err) {
    console.error(err)
  } finally {
    loading.value = false
  }
})
</script>
