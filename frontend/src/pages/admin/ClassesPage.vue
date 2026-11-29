<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Data Kelas</h1>
          <p class="text-sm text-gray-500">Kelola rombongan belajar dan wali kelas</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Kelas
        </button>
      </div>

      <!-- Table Section -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
          <input 
            v-model="search" 
            @input="fetchClasses"
            type="text" 
            placeholder="Cari nama kelas..." 
            class="px-3.5 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-emerald-500 w-full sm:w-64"
          />
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Nama Kelas</th>
                <th class="px-6 py-3.5">Tingkat</th>
                <th class="px-6 py-3.5">Wali Kelas</th>
                <th class="px-6 py-3.5">Jumlah Siswa</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="item in classes" :key="item.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ item.name }}</td>
                <td class="px-6 py-4">Tingkat {{ item.grade_level }}</td>
                <td class="px-6 py-4">{{ item.homeroom_teacher_name || '-' }}</td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">
                    {{ item.students_count || 0 }} Siswa
                  </span>
                </td>
                <td class="px-6 py-4 text-right space-x-2">
                  <button @click="openModal(item)" class="text-emerald-600 hover:text-emerald-800 font-medium text-xs">Edit</button>
                  <button @click="deleteClass(item.id)" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                </td>
              </tr>
              <tr v-if="classes.length === 0">
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada data kelas ditemukan.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Create / Edit -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Kelas' : 'Tambah Kelas Baru' }}</h3>
          <div class="space-y-3">
            <div>
              <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Kelas</label>
              <input v-model="form.name" type="text" placeholder="Contoh: Kelas 1A" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 mb-1">Tingkat Kelas (1-6)</label>
              <select v-model="form.grade_level" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option v-for="n in 6" :key="n" :value="n">Tingkat {{ n }}</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Wali Kelas (Opsional)</label>
              <input v-model="form.homeroom_teacher_name" type="text" placeholder="Nama guru wali kelas" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveClass" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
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

const classes = ref([])
const search = ref('')
const showModal = ref(false)
const editId = ref(null)

const form = reactive({
  name: '',
  grade_level: 1,
  homeroom_teacher_name: '',
})

const fetchClasses = async () => {
  const res = await api.get('/classes', { params: { search: search.value, all: true } })
  classes.value = res.data.data
}

const openModal = (item = null) => {
  if (item) {
    editId.value = item.id
    form.name = item.name
    form.grade_level = item.grade_level
    form.homeroom_teacher_name = item.homeroom_teacher_name || ''
  } else {
    editId.value = null
    form.name = ''
    form.grade_level = 1
    form.homeroom_teacher_name = ''
  }
  showModal.value = true
}

const saveClass = async () => {
  try {
    if (editId.value) {
      await api.put(`/admin/classes/${editId.value}`, form)
    } else {
      await api.post('/admin/classes', form)
    }
    showModal.value = false
    await fetchClasses()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan kelas.')
  }
}

const deleteClass = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus kelas ini?')) return
  try {
    await api.delete(`/admin/classes/${id}`)
    await fetchClasses()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus kelas.')
  }
}

onMounted(() => {
  fetchClasses()
})
</script>
