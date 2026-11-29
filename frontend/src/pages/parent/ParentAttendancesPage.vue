<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Riwayat Kehadiran Ananda</h1>
        <p class="text-sm text-gray-500">Catatan presensi harian siswa (Hadir, Sakit, Izin, Alpa)</p>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Tanggal</th>
                <th class="px-6 py-3.5">Nama Siswa</th>
                <th class="px-6 py-3.5">Kelas</th>
                <th class="px-6 py-3.5">Status Presensi</th>
                <th class="px-6 py-3.5">Keterangan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="a in attendances" :key="a.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 text-xs text-gray-700 font-medium">{{ formatDate(a.date) }}</td>
                <td class="px-6 py-4 font-semibold text-gray-900">{{ a.student?.full_name }}</td>
                <td class="px-6 py-4">{{ a.school_class?.name }}</td>
                <td class="px-6 py-4">
                  <span 
                    :class="getStatusBadge(a.status)"
                    class="px-2.5 py-1 rounded-full text-xs font-semibold capitalize"
                  >
                    {{ a.status }}
                  </span>
                </td>
                <td class="px-6 py-4 text-xs text-gray-500">{{ a.notes || '-' }}</td>
              </tr>
              <tr v-if="attendances.length === 0">
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada catatan presensi.</td>
              </tr>
            </tbody>
          </table>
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

const attendances = ref([])

const getStatusBadge = (st) => {
  if (st === 'hadir') return 'bg-emerald-100 text-emerald-800'
  if (st === 'sakit') return 'bg-amber-100 text-amber-800'
  if (st === 'izin') return 'bg-blue-100 text-blue-800'
  return 'bg-red-100 text-red-800'
}

onMounted(async () => {
  try {
    const res = await api.get('/attendances')
    attendances.value = res.data.data.data || res.data.data
  } catch (err) {
    console.error(err)
  }
})
</script>
