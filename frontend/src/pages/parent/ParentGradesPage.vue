<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Nilai Akademik Ananda</h1>
        <p class="text-sm text-gray-500">Rekapitulasi nilai tugas, ulangan/ujian, dan asesmen lainnya</p>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Nama Siswa</th>
                <th class="px-6 py-3.5">Mata Pelajaran</th>
                <th class="px-6 py-3.5">Kategori & Asesmen</th>
                <th class="px-6 py-3.5">Nilai yang Diperoleh</th>
                <th class="px-6 py-3.5">Guru Penguji</th>
                <th class="px-6 py-3.5">Catatan Evaluasi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="g in grades" :key="g.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ g.student?.full_name }}</td>
                <td class="px-6 py-4 font-medium text-emerald-800">{{ g.subject?.name }}</td>
                <td class="px-6 py-4">
                  <span class="capitalize px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-700 mr-2">
                    {{ g.category }}
                  </span>
                  <span class="text-xs text-gray-500">{{ g.assessment_name || '-' }}</span>
                </td>
                <td class="px-6 py-4">
                  <span class="text-lg font-extrabold text-emerald-700">{{ g.score }}</span>
                </td>
                <td class="px-6 py-4 text-xs text-gray-600">{{ g.teacher?.full_name || '-' }}</td>
                <td class="px-6 py-4 text-xs text-gray-500">{{ g.notes || '-' }}</td>
              </tr>
              <tr v-if="grades.length === 0">
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada nilai yang tercatat untuk ananda.</td>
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

const grades = ref([])

onMounted(async () => {
  try {
    const res = await api.get('/grades')
    grades.value = res.data.data.data || res.data.data
  } catch (err) {
    console.error(err)
  }
})
</script>
