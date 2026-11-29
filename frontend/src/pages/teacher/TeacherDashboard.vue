<template>
  <DashboardLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="bg-gradient-to-r from-emerald-700 to-emerald-600 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold">Portal Guru Madrasah</h1>
          <p class="text-emerald-100 text-sm mt-1">Selamat datang, {{ authStore.user?.name }}. Kelola materi, tugas, dan presensi kelas Anda.</p>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
            <School class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Kelas Diajar</p>
            <p class="text-2xl font-bold text-gray-900">{{ dashboardData.classes_count || 0 }} Kelas</p>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
            <FileText class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Total Materi</p>
            <p class="text-2xl font-bold text-gray-900">{{ dashboardData.total_materials || 0 }} Modul</p>
          </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-gray-100 shadow-sm flex items-center space-x-4">
          <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center font-bold">
            <CheckSquare class="w-6 h-6" />
          </div>
          <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Tugas Diberikan</p>
            <p class="text-2xl font-bold text-gray-900">{{ dashboardData.total_assignments || 0 }} Tugas</p>
          </div>
        </div>
      </div>

      <!-- Class list cards -->
      <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Daftar Kelas yang Diampu</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          <div v-for="c in dashboardData.classes" :key="c.id" class="p-4 rounded-xl border border-gray-100 bg-gray-50/50 hover:bg-emerald-50/50 transition">
            <h4 class="font-bold text-gray-900">{{ c.name }}</h4>
            <p class="text-xs text-gray-500 mt-0.5">Tingkat {{ c.grade_level }}</p>
            <div class="mt-4 flex gap-2">
              <RouterLink :to="`/teacher/attendances?class_id=${c.id}`" class="text-xs px-2.5 py-1.5 bg-white border border-gray-200 hover:border-emerald-500 text-emerald-700 font-semibold rounded-lg shadow-2xs">
                Presensi
              </RouterLink>
              <RouterLink :to="`/teacher/assignments?class_id=${c.id}`" class="text-xs px-2.5 py-1.5 bg-white border border-gray-200 hover:border-emerald-500 text-emerald-700 font-semibold rounded-lg shadow-2xs">
                Tugas
              </RouterLink>
            </div>
          </div>
          <div v-if="!dashboardData.classes || dashboardData.classes.length === 0" class="col-span-3 text-center py-6 text-gray-400 text-sm">
            Belum ada penugasan kelas untuk akun ini. Hubungi Admin untuk konfigurasi kelas dan mapel.
          </div>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DashboardLayout from '../../layouts/DashboardLayout.vue'
import api from '../../services/api'
import { useAuthStore } from '../../stores/auth'
import { School, FileText, CheckSquare } from 'lucide-vue-next'

const authStore = useAuthStore()
const dashboardData = ref({})

onMounted(async () => {
  try {
    const res = await api.get('/dashboard')
    dashboardData.value = res.data.data
  } catch (err) {
    console.error(err)
  }
})
</script>
