<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Data Orang Tua / Wali</h1>
          <p class="text-sm text-gray-500">Kelola akun wali murid dan keterhubungan dengan data siswa</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Orang Tua
        </button>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
          <input 
            v-model="search" 
            @input="fetchParents"
            type="text" 
            placeholder="Cari nama atau telepon orang tua..." 
            class="px-3.5 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-emerald-500 w-full sm:w-64"
          />
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Nama Orang Tua</th>
                <th class="px-6 py-3.5">Nomor Telepon</th>
                <th class="px-6 py-3.5">Akun Login</th>
                <th class="px-6 py-3.5">Anak yang Terdaftar</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="item in parents" :key="item.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ item.full_name }}</td>
                <td class="px-6 py-4">{{ item.phone || '-' }}</td>
                <td class="px-6 py-4 text-xs font-mono text-gray-500">{{ item.user?.email || '-' }}</td>
                <td class="px-6 py-4">
                  <div class="flex flex-wrap gap-1">
                    <span 
                      v-for="s in item.students" 
                      :key="s.id" 
                      class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-800"
                    >
                      {{ s.full_name }} ({{ s.school_class?.name || '-' }})
                    </span>
                    <span v-if="!item.students || item.students.length === 0" class="text-xs text-gray-400 italic">Belum ada anak terhubung</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-right space-x-2">
                  <button @click="openModal(item)" class="text-emerald-600 hover:text-emerald-800 font-medium text-xs">Edit</button>
                  <button @click="deleteParent(item.id)" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                </td>
              </tr>
              <tr v-if="parents.length === 0">
                <td colspan="5" class="px-6 py-8 text-center text-gray-400">Belum ada data orang tua ditemukan.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Form -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Data Orang Tua' : 'Tambah Orang Tua Baru' }}</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Nama Lengkap</label>
              <input v-model="form.full_name" type="text" placeholder="Nama ayah / ibu / wali" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Nomor Telepon / WhatsApp</label>
              <input v-model="form.phone" type="text" placeholder="08..." class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Email Akun Login</label>
              <input v-model="form.email" type="email" placeholder="email@gmail.com" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div v-if="!editId">
              <label class="block font-semibold text-gray-700 mb-1">Username (Opsional)</label>
              <input v-model="form.username" type="text" placeholder="username_ortu" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div :class="editId ? 'sm:col-span-2' : ''">
              <label class="block font-semibold text-gray-700 mb-1">{{ editId ? 'Ganti Password (Kosongkan jika tidak diganti)' : 'Password Akun' }}</label>
              <input v-model="form.password" type="password" placeholder="Minimal 6 karakter" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Pilih Anak yang Terhubung</label>
              <div class="border rounded-lg p-2.5 max-h-36 overflow-y-auto space-y-1.5 bg-gray-50/50">
                <label v-for="s in allStudents" :key="s.id" class="flex items-center space-x-2 text-xs cursor-pointer">
                  <input type="checkbox" :value="s.id" v-model="form.student_ids" class="rounded text-emerald-600 focus:ring-emerald-500" />
                  <span class="text-gray-800 font-medium">{{ s.full_name }} ({{ s.school_class?.name || 'Tanpa Kelas' }})</span>
                </label>
                <div v-if="allStudents.length === 0" class="text-gray-400 italic">Belum ada siswa di sistem</div>
              </div>
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Alamat</label>
              <textarea v-model="form.address" rows="2" placeholder="Alamat domisili" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveParent" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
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

const parents = ref([])
const allStudents = ref([])
const search = ref('')
const showModal = ref(false)
const editId = ref(null)

const form = reactive({
  full_name: '',
  phone: '',
  email: '',
  username: '',
  password: '',
  address: '',
  student_ids: [],
})

const fetchParents = async () => {
  const res = await api.get('/parents', { params: { search: search.value, all: true } })
  parents.value = res.data.data
}

const fetchAllStudents = async () => {
  const res = await api.get('/students', { params: { all: true } })
  allStudents.value = res.data.data
}

const openModal = (item = null) => {
  if (item) {
    editId.value = item.id
    form.full_name = item.full_name
    form.phone = item.phone || ''
    form.email = item.user?.email || ''
    form.address = item.address || ''
    form.password = ''
    form.student_ids = item.students ? item.students.map(s => s.id) : []
  } else {
    editId.value = null
    form.full_name = ''
    form.phone = ''
    form.email = ''
    form.username = ''
    form.password = ''
    form.address = ''
    form.student_ids = []
  }
  showModal.value = true
}

const saveParent = async () => {
  try {
    if (editId.value) {
      await api.put(`/parents/${editId.value}`, form)
    } else {
      await api.post('/parents', form)
    }
    showModal.value = false
    await fetchParents()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan data orang tua.')
  }
}

const deleteParent = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus data orang tua ini? Akun login terkait juga akan dihapus.')) return
  try {
    await api.delete(`/parents/${id}`)
    await fetchParents()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus orang tua.')
  }
}

onMounted(() => {
  fetchAllStudents()
  fetchParents()
})
</script>
