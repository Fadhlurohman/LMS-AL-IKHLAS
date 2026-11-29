<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Data Siswa</h1>
          <p class="text-sm text-gray-500">Kelola data akademik siswa (Siswa tidak memiliki akun login)</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Siswa
        </button>
      </div>

      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 flex flex-wrap gap-3 items-center justify-between">
          <input 
            v-model="search" 
            @input="fetchStudents"
            type="text" 
            placeholder="Cari NIS, NISN, atau nama siswa..." 
            class="px-3.5 py-2 text-sm border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-emerald-500 w-full sm:w-72"
          />
          <select v-model="filterClass" @change="fetchStudents" class="px-3 py-2 text-sm border border-gray-300 rounded-lg outline-none">
            <option value="">Semua Kelas</option>
            <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">NIS / NISN</th>
                <th class="px-6 py-3.5">Nama Siswa</th>
                <th class="px-6 py-3.5">Kelas</th>
                <th class="px-6 py-3.5">Gender</th>
                <th class="px-6 py-3.5">Orang Tua / Wali</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="item in students" :key="item.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-mono text-xs">
                  <div class="font-bold text-gray-900">{{ item.nis }}</div>
                  <div class="text-gray-400">{{ item.nisn || '-' }}</div>
                </td>
                <td class="px-6 py-4 font-semibold text-gray-900">{{ item.full_name }}</td>
                <td class="px-6 py-4">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800">
                    {{ item.school_class?.name || 'Belum Masuk Kelas' }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <span :class="item.gender === 'L' ? 'text-blue-700 bg-blue-50' : 'text-pink-700 bg-pink-50'" class="px-2 py-0.5 rounded text-xs font-semibold">
                    {{ item.gender === 'L' ? 'Laki-laki' : 'Perempuan' }}
                  </span>
                </td>
                <td class="px-6 py-4 text-xs">
                  <div v-for="p in item.parents" :key="p.id" class="text-gray-800 font-medium">
                    {{ p.full_name }} ({{ p.pivot?.relationship_type || 'Ortu' }})
                  </div>
                  <span v-if="!item.parents || item.parents.length === 0" class="text-gray-400 italic">Belum terhubung</span>
                </td>
                <td class="px-6 py-4 text-right space-x-2">
                  <button @click="openModal(item)" class="text-emerald-600 hover:text-emerald-800 font-medium text-xs">Edit</button>
                  <button @click="deleteStudent(item.id)" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                </td>
              </tr>
              <tr v-if="students.length === 0">
                <td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data siswa ditemukan.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Form -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
            <div>
              <label class="block font-semibold text-gray-700 mb-1">NIS (Nomor Induk Siswa)</label>
              <input v-model="form.nis" type="text" placeholder="2026..." class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">NISN (Opsional)</label>
              <input v-model="form.nisn" type="text" placeholder="00..." class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Nama Lengkap Siswa</label>
              <input v-model="form.full_name" type="text" placeholder="Nama lengkap siswa" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Kelas</label>
              <select v-model="form.class_id" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="">Pilih Kelas</option>
                <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Jenis Kelamin</label>
              <select v-model="form.gender" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Tempat Lahir</label>
              <input v-model="form.birth_place" type="text" placeholder="Kota lahir" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Tanggal Lahir</label>
              <input v-model="form.birth_date" type="date" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div class="sm:col-span-2">
              <label class="block font-semibold text-gray-700 mb-1">Alamat Siswa</label>
              <textarea v-model="form.address" rows="2" placeholder="Alamat rumah" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveStudent" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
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

const students = ref([])
const classes = ref([])
const search = ref('')
const filterClass = ref('')
const showModal = ref(false)
const editId = ref(null)

const form = reactive({
  nis: '',
  nisn: '',
  full_name: '',
  class_id: '',
  gender: 'L',
  birth_place: '',
  birth_date: '',
  address: '',
})

const fetchStudents = async () => {
  const params = { search: search.value, all: true }
  if (filterClass.value) params.class_id = filterClass.value
  const res = await api.get('/students', { params })
  students.value = res.data.data
}

const fetchClasses = async () => {
  const res = await api.get('/classes', { params: { all: true } })
  classes.value = res.data.data
}

const openModal = (item = null) => {
  if (item) {
    editId.value = item.id
    form.nis = item.nis
    form.nisn = item.nisn || ''
    form.full_name = item.full_name
    form.class_id = item.class_id || ''
    form.gender = item.gender
    form.birth_place = item.birth_place || ''
    form.birth_date = item.birth_date ? item.birth_date.substring(0, 10) : ''
    form.address = item.address || ''
  } else {
    editId.value = null
    form.nis = ''
    form.nisn = ''
    form.full_name = ''
    form.class_id = classes.value.length ? classes.value[0].id : ''
    form.gender = 'L'
    form.birth_place = ''
    form.birth_date = ''
    form.address = ''
  }
  showModal.value = true
}

const saveStudent = async () => {
  try {
    if (editId.value) {
      await api.put(`/students/${editId.value}`, form)
    } else {
      await api.post('/students', form)
    }
    showModal.value = false
    await fetchStudents()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan data siswa.')
  }
}

const deleteStudent = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus data siswa ini?')) return
  try {
    await api.delete(`/students/${id}`)
    await fetchStudents()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus siswa.')
  }
}

onMounted(() => {
  fetchClasses()
  fetchStudents()
})
</script>
