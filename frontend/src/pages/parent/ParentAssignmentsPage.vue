<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Daftar Tugas Ananda</h1>
        <p class="text-sm text-gray-500">Tenggat tugas dan status pengumpulan langsung kepada guru di madrasah</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div 
          v-for="item in assignments" 
          :key="item.id" 
          class="bg-white rounded-2xl border border-gray-100 p-6 shadow-sm flex flex-col justify-between"
        >
          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800">
                {{ item.school_class?.name }} • {{ item.subject?.name }}
              </span>
              <span class="text-xs text-red-600 font-semibold bg-red-50 px-2 py-0.5 rounded">
                Batas Pengumpulan: {{ formatDate(item.due_date) }}
              </span>
            </div>
            <h3 class="font-bold text-gray-900 text-base mb-1">{{ item.title }}</h3>
            <p class="text-xs font-medium text-emerald-700 mb-2">Guru Pengajar: {{ item.teacher?.full_name }}</p>
            <p class="text-xs text-gray-600 leading-relaxed mb-4">{{ item.description || 'Tidak ada catatan tambahan.' }}</p>
          </div>

          <!-- Status pengumpulan khusus anak orang tua ini -->
          <div class="pt-3 border-t border-gray-100 space-y-2">
            <div 
              v-for="rec in item.records" 
              :key="rec.id" 
              class="flex items-center justify-between p-2.5 bg-gray-50 rounded-xl text-xs"
            >
              <div>
                <span class="font-bold text-gray-800">{{ rec.student?.full_name }}:</span>
                <span 
                  :class="rec.status === 'sudah_mengumpulkan' ? 'text-emerald-700 font-bold ml-1.5' : 'text-amber-700 font-bold ml-1.5'"
                >
                  {{ rec.status === 'sudah_mengumpulkan' ? 'Sudah Mengumpulkan' : 'Belum Mengumpulkan' }}
                </span>
                <span v-if="rec.notes" class="text-gray-500 block text-2xs mt-0.5">Catatan: {{ rec.notes }}</span>
              </div>
              <div v-if="rec.score !== null && rec.score !== undefined">
                <span class="font-bold text-emerald-700 bg-white px-2 py-1 rounded border border-gray-200">
                  Nilai: {{ rec.score }}
                </span>
              </div>
            </div>
          </div>
        </div>

        <div v-if="assignments.length === 0" class="col-span-2 py-12 text-center text-gray-400 text-sm bg-white rounded-2xl border border-gray-100">
          Belum ada penugasan aktif untuk ananda.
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

const assignments = ref([])

onMounted(async () => {
  try {
    const res = await api.get('/assignments')
    assignments.value = res.data.data.data || res.data.data
  } catch (err) {
    console.error(err)
  }
})
</script>
