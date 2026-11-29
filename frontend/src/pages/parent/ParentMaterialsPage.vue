<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Materi Pembelajaran Ananda</h1>
        <p class="text-sm text-gray-500">Materi dan modul pelajaran yang dapat dibaca dan diunduh di rumah</p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div 
          v-for="item in materials" 
          :key="item.id" 
          class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm flex flex-col justify-between"
        >
          <div>
            <div class="flex items-center justify-between mb-2">
              <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800">
                {{ item.school_class?.name }}
              </span>
              <span class="text-xs text-gray-400 font-medium">
                {{ item.published_at || '-' }}
              </span>
            </div>
            <h3 class="font-bold text-gray-900 text-base leading-snug mb-1">{{ item.title }}</h3>
            <p class="text-xs font-semibold text-emerald-600 mb-2">{{ item.subject?.name }} • Guru: {{ item.teacher?.full_name }}</p>
            <p class="text-xs text-gray-600 leading-relaxed mb-4">{{ item.description || 'Tidak ada deskripsi tambahan.' }}</p>
          </div>

          <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
            <a 
              v-if="item.file_path" 
              :href="'http://localhost:8000/storage/' + item.file_path" 
              target="_blank" 
              class="inline-flex items-center text-xs font-bold text-emerald-600 hover:text-emerald-800"
            >
              <Download class="w-4 h-4 mr-1" />
              Unduh Lampiran ({{ item.file_type?.toUpperCase() || 'FILE' }})
            </a>
            <span v-else class="text-xs text-gray-400 italic">Tanpa File Lampiran</span>
          </div>
        </div>

        <div v-if="materials.length === 0" class="col-span-3 py-12 text-center text-gray-400 text-sm bg-white rounded-2xl border border-gray-100">
          Belum ada materi pelajaran untuk kelas ananda saat ini.
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DashboardLayout from '../../layouts/DashboardLayout.vue'
import api from '../../services/api'
import { Download } from 'lucide-vue-next'

const materials = ref([])

onMounted(async () => {
  try {
    const res = await api.get('/materials')
    materials.value = res.data.data.data || res.data.data
  } catch (err) {
    console.error(err)
  }
})
</script>
