<template>
  <DashboardLayout>
    <div class="space-y-6">
      <!-- Header Wali Murid -->
      <div class="bg-gradient-to-r from-emerald-800 to-emerald-600 rounded-2xl p-6 text-white shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold">Portal Orang Tua / Wali</h1>
          <p class="text-emerald-100 text-sm mt-1">Pantau perkembangan belajar dan presensi ananda di MI Al-Ikhlas</p>
        </div>

        <!-- Multi-child switcher if parent has more than 1 child -->
        <div v-if="children.length > 1" class="bg-white/10 backdrop-blur-sm p-2 rounded-xl flex items-center space-x-2">
          <span class="text-xs font-semibold text-emerald-100">Pilih Ananda:</span>
          <select 
            v-model="selectedChildId" 
            @change="loadChildData"
            class="bg-white text-gray-900 text-xs font-semibold rounded-lg px-2.5 py-1.5 outline-none"
          >
            <option v-for="c in children" :key="c.id" :value="c.id">{{ c.full_name }} ({{ c.school_class?.name }})</option>
          </select>
        </div>
      </div>

      <!-- Child Profile Card -->
      <div v-if="activeChild" class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
        <div class="flex items-start justify-between flex-wrap gap-4">
          <div class="flex items-center space-x-4">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center font-bold text-2xl border border-emerald-100">
              {{ activeChild.full_name.charAt(0) }}
            </div>
            <div>
              <h2 class="text-xl font-bold text-gray-900">{{ activeChild.full_name }}</h2>
              <p class="text-xs font-semibold text-emerald-600">{{ activeChild.school_class?.name || 'Tanpa Kelas' }}</p>
              <p class="text-xs text-gray-400 mt-1 font-mono">NIS: {{ activeChild.nis }} • NISN: {{ activeChild.nisn || '-' }}</p>
            </div>
          </div>

          <div class="flex gap-2">
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
              {{ activeChild.gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
            </span>
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">
              Status: Siswa Aktif
            </span>
          </div>
        </div>
      </div>

      <!-- Recap Quick Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
          <p class="text-xs text-gray-400 font-semibold uppercase">Kehadiran (Hadir)</p>
          <p class="text-2xl font-bold text-emerald-600 mt-1">{{ attendanceRecap.hadir || 0 }} Hari</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
          <p class="text-xs text-gray-400 font-semibold uppercase">Izin</p>
          <p class="text-2xl font-bold text-blue-600 mt-1">{{ attendanceRecap.izin || 0 }} Hari</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
          <p class="text-xs text-gray-400 font-semibold uppercase">Sakit</p>
          <p class="text-2xl font-bold text-amber-500 mt-1">{{ attendanceRecap.sakit || 0 }} Hari</p>
        </div>
        <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm text-center">
          <p class="text-xs text-gray-400 font-semibold uppercase">Alpa</p>
          <p class="text-2xl font-bold text-red-500 mt-1">{{ attendanceRecap.alpa || 0 }} Hari</p>
        </div>
      </div>

      <!-- Recent Assignments & Progress -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Tugas Terakhir -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
          <h3 class="font-bold text-gray-900 mb-4 flex items-center justify-between">
            <span>Daftar Tugas Ananda</span>
            <RouterLink to="/parent/assignments" class="text-xs text-emerald-600 font-semibold hover:underline">Lihat Semua</RouterLink>
          </h3>
          <div class="space-y-3">
            <div v-for="t in recentAssignments" :key="t.id" class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/50 flex items-center justify-between">
              <div>
                <p class="font-bold text-gray-900 text-sm">{{ t.title }}</p>
                <p class="text-xs text-gray-500">{{ t.subject?.name }} • Tenggat: {{ formatDate(t.due_date) }}</p>
              </div>
              <div>
                <span 
                  :class="t.myRecord?.status === 'sudah_mengumpulkan' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800'"
                  class="px-2.5 py-1 rounded-full text-xs font-semibold"
                >
                  {{ t.myRecord?.status === 'sudah_mengumpulkan' ? 'Sudah Dikumpulkan' : 'Belum Dikumpulkan' }}
                </span>
              </div>
            </div>
            <div v-if="recentAssignments.length === 0" class="text-center py-6 text-gray-400 text-xs italic">
              Belum ada tugas aktif untuk kelas anak.
            </div>
          </div>
        </div>

        <!-- Nilai Terkini -->
        <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm">
          <h3 class="font-bold text-gray-900 mb-4 flex items-center justify-between">
            <span>Nilai Terbaru</span>
            <RouterLink to="/parent/grades" class="text-xs text-emerald-600 font-semibold hover:underline">Lihat Semua</RouterLink>
          </h3>
          <div class="space-y-3">
            <div v-for="g in recentGrades" :key="g.id" class="p-3.5 rounded-xl border border-gray-100 bg-gray-50/50 flex items-center justify-between">
              <div>
                <p class="font-bold text-gray-900 text-sm">{{ g.subject?.name }}</p>
                <p class="text-xs text-gray-500 capitalize">{{ g.category }}: {{ g.assessment_name || '-' }}</p>
              </div>
              <div class="text-right">
                <span class="text-lg font-extrabold text-emerald-700">{{ g.score }}</span>
              </div>
            </div>
            <div v-if="recentGrades.length === 0" class="text-center py-6 text-gray-400 text-xs italic">
              Belum ada riwayat nilai untuk anak ini.
            </div>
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
import { formatDate } from '../../utils/date'

const children = ref([])
const selectedChildId = ref('')
const activeChild = ref(null)
const attendanceRecap = ref({})
const recentAssignments = ref([])
const recentGrades = ref([])

const loadChildData = async () => {
  if (!selectedChildId.value) return
  activeChild.value = children.value.find(c => c.id === selectedChildId.value)

  try {
    const [resRecap, resAss, resG] = await Promise.all([
      api.get('/attendances/recap', { params: { student_id: selectedChildId.value } }),
      api.get('/assignments', { params: { class_id: activeChild.value?.class_id } }),
      api.get('/grades', { params: { student_id: selectedChildId.value } }),
    ])

    attendanceRecap.value = resRecap.data.data

    const rawAss = resAss.data.data.data || resAss.data.data || []
    recentAssignments.value = rawAss.slice(0, 4)

    const rawG = resG.data.data.data || resG.data.data || []
    recentGrades.value = rawG.slice(0, 4)
  } catch (err) {
    console.error(err)
  }
}

onMounted(async () => {
  try {
    const res = await api.get('/dashboard')
    children.value = res.data.data.students || []
    if (children.value.length > 0) {
      selectedChildId.value = children.value[0].id
      await loadChildData()
    }
  } catch (err) {
    console.error(err)
  }
})
</script>
