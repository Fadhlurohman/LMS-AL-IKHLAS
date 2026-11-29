<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Mata Pelajaran</h1>
          <p class="text-sm text-gray-500">Kelola kurikulum dan mata pelajaran madrasah</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Mapel
        </button>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
          <input 
            v-model="search" 
            @input="fetchSubjects"
            type="text" 
            placeholder="Cari mata pelajaran..." 
            class="px-3.5 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-emerald-500 w-full sm:w-64"
          />
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Kode</th>
                <th class="px-6 py-3.5">Nama Mata Pelajaran</th>
                <th class="px-6 py-3.5">Keterangan</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="item in subjects" :key="item.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-mono text-xs font-bold text-emerald-700">{{ item.code || '-' }}</td>
                <td class="px-6 py-4 font-semibold text-gray-900">{{ item.name }}</td>
                <td class="px-6 py-4 text-gray-500">{{ item.description || '-' }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                  <button @click="openModal(item)" class="text-emerald-600 hover:text-emerald-800 font-medium text-xs">Edit</button>
                  <button @click="deleteSubject(item.id)" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                </td>
              </tr>
              <tr v-if="subjects.length === 0">
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">Belum ada mata pelajaran ditemukan.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Form -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h3>
          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Mata Pelajaran</label>
              <input v-model="form.name" type="text" placeholder="Contoh: Fiqih" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 mb-1">Kode Mapel (Opsional)</label>
              <input v-model="form.code" type="text" placeholder="Contoh: FIQ" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi</label>
              <textarea v-model="form.description" rows="3" placeholder="Keterangan materi mapel" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveSubject" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
          </div>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import DashboardLayout from '../../layouts/DashboardLayout.vue'
import api from '../../services/api'
import { Plus } from 'lucide-vue-next'

const subjects = ref([])
const search = ref('')
const showModal = ref(false)
const editId = ref(null)

const form = reactive({
  name: '',
  code: '',
  description: '',
})

const fetchSubjects = async () => {
  const res = await api.get('/subjects', { params: { search: search.value, all: true } })
  subjects.value = res.data.data
}

const openModal = (item = null) => {
  if (item) {
    editId.value = item.id
    form.name = item.name
    form.code = item.code || ''
    form.description = item.description || ''
  } else {
    editId.value = null
    form.name = ''
    form.code = ''
    form.description = ''
  }
  showModal.value = true
}

const saveSubject = async () => {
  try {
    if (editId.value) {
      await api.put(`/admin/subjects/${editId.value}`, form)
    } else {
      await api.post('/admin/subjects', form)
    }
    showModal.value = false
    await fetchSubjects()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan mata pelajaran.')
  }
}

const deleteSubject = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus mata pelajaran ini?')) return
  try {
    await api.delete(`/admin/subjects/${id}`)
    await fetchSubjects()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus mata pelajaran.')
  }
}

onMounted(() => {
  fetchSubjects()
})
</script>
