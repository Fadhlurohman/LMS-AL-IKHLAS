<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Data Guru</h1>
          <p class="text-sm text-gray-500">Kelola informasi guru dan akun pengajar</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Guru
        </button>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex items-center justify-between">
          <input 
            v-model="search" 
            @input="fetchTeachers"
            type="text" 
            placeholder="Cari nama atau NIP guru..." 
            class="px-3.5 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-emerald-500 w-full sm:w-64"
          />
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Nama Guru</th>
                <th class="px-6 py-3.5">NIP</th>
                <th class="px-6 py-3.5">Gender</th>
                <th class="px-6 py-3.5">Kontak</th>
                <th class="px-6 py-3.5">Email Akun</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="item in teachers" :key="item.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ item.full_name }}</td>
                <td class="px-6 py-4 font-mono text-xs">{{ item.nip || '-' }}</td>
                <td class="px-6 py-4">
                  <span :class="item.gender === 'L' ? 'text-blue-700 bg-blue-50' : 'text-pink-700 bg-pink-50'" class="px-2 py-0.5 rounded text-xs font-semibold">
                    {{ item.gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                  </span>
                </td>
                <td class="px-6 py-4">{{ item.phone || '-' }}</td>
                <td class="px-6 py-4 text-gray-500">{{ item.user?.email || item.email }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                  <button @click="openModal(item)" class="text-emerald-600 hover:text-emerald-800 font-medium text-xs">Edit</button>
                  <button @click="deleteTeacher(item.id)" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                </td>
              </tr>
              <tr v-if="teachers.length === 0">
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data guru ditemukan.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Form -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Data Guru' : 'Tambah Guru Baru' }}</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Nama Lengkap & Gelar</label>
              <input v-model="form.full_name" type="text" placeholder="Contoh: Ustadz Ahmad, S.Pd.I" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">NIP (Opsional)</label>
              <input v-model="form.nip" type="text" placeholder="NIP Guru" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Jenis Kelamin</label>
              <select v-model="form.gender" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Nomor Telepon / WA</label>
              <input v-model="form.phone" type="text" placeholder="08..." class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Email Akun Login</label>
              <input v-model="form.email" type="email" placeholder="email@alikhlas.sch.id" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div v-if="!editId">
              <label class="block font-semibold text-gray-700 mb-1">Username (Opsional)</label>
              <input v-model="form.username" type="text" placeholder="username_login" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div :class="editId ? 'sm:col-span-2' : ''">
              <label class="block font-semibold text-gray-700 mb-1">{{ editId ? 'Ganti Password (Kosongkan jika tidak diubah)' : 'Password Akun' }}</label>
              <input v-model="form.password" type="password" placeholder="Minimal 6 karakter" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Alamat</label>
              <textarea v-model="form.address" rows="2" placeholder="Alamat tinggal" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveTeacher" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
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

const teachers = ref([])
const search = ref('')
const showModal = ref(false)
const editId = ref(null)

const form = reactive({
  full_name: '',
  name: '',
  nip: '',
  gender: 'L',
  phone: '',
  email: '',
  username: '',
  password: '',
  address: '',
})

const fetchTeachers = async () => {
  const res = await api.get('/teachers', { params: { search: search.value, all: true } })
  teachers.value = res.data.data
}

const openModal = (item = null) => {
  if (item) {
    editId.value = item.id
    form.full_name = item.full_name
    form.name = item.full_name
    form.nip = item.nip || ''
    form.gender = item.gender
    form.phone = item.phone || ''
    form.email = item.user?.email || item.email || ''
    form.address = item.address || ''
    form.password = ''
  } else {
    editId.value = null
    form.full_name = ''
    form.name = ''
    form.nip = ''
    form.gender = 'L'
    form.phone = ''
    form.email = ''
    form.username = ''
    form.password = ''
    form.address = ''
  }
  showModal.value = true
}

const saveTeacher = async () => {
  try {
    form.name = form.full_name
    if (editId.value) {
      await api.put(`/teachers/${editId.value}`, form)
    } else {
      await api.post('/teachers', form)
    }
    showModal.value = false
    await fetchTeachers()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan data guru.')
  }
}

const deleteTeacher = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus data guru ini? Akun login terkait juga akan dihapus.')) return
  try {
    await api.delete(`/teachers/${id}`)
    await fetchTeachers()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus guru.')
  }
}

onMounted(() => {
  fetchTeachers()
})
</script>
