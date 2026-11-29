<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Materi Pembelajaran</h1>
          <p class="text-sm text-gray-500">Unggah dan kelola materi belajar serta modul referensi siswa</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Tambah Materi
        </button>
      </div>

      <!-- Materials List -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <div 
          v-for="item in materials" 
          :key="item.id" 
          class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm hover:shadow-md transition flex flex-col justify-between"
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
            <h3 class="font-bold text-gray-900 text-base leading-snug line-clamp-2 mb-1">{{ item.title }}</h3>
            <p class="text-xs font-semibold text-emerald-600 mb-2">{{ item.subject?.name }}</p>
            <p class="text-xs text-gray-600 line-clamp-3 leading-relaxed mb-4">{{ item.description || 'Tidak ada deskripsi.' }}</p>
          </div>

          <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
            <a 
              v-if="item.file_path" 
              :href="'http://localhost:8000/storage/' + item.file_path" 
              target="_blank" 
              class="inline-flex items-center text-xs font-semibold text-emerald-600 hover:text-emerald-800"
            >
              <Download class="w-4 h-4 mr-1" />
              Lampiran File
            </a>
            <span v-else class="text-xs text-gray-400 italic">Tanpa File</span>

            <div class="flex items-center space-x-2">
              <button @click="openModal(item)" class="text-xs text-emerald-600 hover:text-emerald-800 font-medium">Edit</button>
              <button @click="deleteMaterial(item.id)" class="text-xs text-red-600 hover:text-red-800 font-medium">Hapus</button>
            </div>
          </div>
        </div>

        <div v-if="materials.length === 0" class="col-span-3 py-12 text-center text-gray-400 text-sm bg-white rounded-2xl border border-gray-100">
          Belum ada materi pembelajaran yang dibuat.
        </div>
      </div>

      <!-- Modal Form -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Materi' : 'Tambah Materi Baru' }}</h3>
          <div class="space-y-3 text-xs">
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Judul Materi</label>
              <input v-model="form.title" type="text" placeholder="Contoh: Rukun Islam dan Pengertiannya" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block font-semibold text-gray-700 mb-1">Kelas</label>
                <select v-model="form.class_id" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                  <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold text-gray-700 mb-1">Mata Pelajaran</label>
                <select v-model="form.subject_id" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                  <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
                </select>
              </div>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Tanggal Publikasi</label>
              <input v-model="form.published_at" type="date" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Deskripsi / Penjelasan Singkat</label>
              <textarea v-model="form.description" rows="3" placeholder="Rangkuman atau petunjuk belajar" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Unggah Dokumen / Video (PDF, Word, JPG, MP4)</label>
              <input type="file" @change="handleFileUpload" class="w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100" />
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveMaterial" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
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
import { Plus, Download } from 'lucide-vue-next'

const materials = ref([])
const classes = ref([])
const subjects = ref([])
const showModal = ref(false)
const editId = ref(null)
const selectedFile = ref(null)

const form = reactive({
  title: '',
  class_id: '',
  subject_id: '',
  published_at: new Date().toISOString().substring(0, 10),
  description: '',
})

const handleFileUpload = (e) => {
  selectedFile.value = e.target.files[0]
}

const fetchMaterials = async () => {
  const res = await api.get('/materials')
  materials.value = res.data.data.data || res.data.data
}

const fetchOptions = async () => {
  const [resC, resS] = await Promise.all([
    api.get('/classes', { params: { all: true } }),
    api.get('/subjects', { params: { all: true } }),
  ])
  classes.value = resC.data.data
  subjects.value = resS.data.data
}

const openModal = (item = null) => {
  selectedFile.value = null
  if (item) {
    editId.value = item.id
    form.title = item.title
    form.class_id = item.class_id
    form.subject_id = item.subject_id
    form.published_at = item.published_at ? item.published_at.substring(0, 10) : ''
    form.description = item.description || ''
  } else {
    editId.value = null
    form.title = ''
    form.class_id = classes.value.length ? classes.value[0].id : ''
    form.subject_id = subjects.value.length ? subjects.value[0].id : ''
    form.published_at = new Date().toISOString().substring(0, 10)
    form.description = ''
  }
  showModal.value = true
}

const saveMaterial = async () => {
  try {
    const data = new FormData()
    data.append('title', form.title)
    data.append('class_id', form.class_id)
    data.append('subject_id', form.subject_id)
    data.append('published_at', form.published_at)
    data.append('description', form.description || '')
    if (selectedFile.value) {
      data.append('file', selectedFile.value)
    }

    if (editId.value) {
      // Laravel requires POST with _method=PUT for FormData multipart
      data.append('_method', 'PUT')
      await api.post(`/materials/${editId.value}`, data)
    } else {
      await api.post('/materials', data)
    }
    showModal.value = false
    await fetchMaterials()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan materi.')
  }
}

const deleteMaterial = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus materi ini?')) return
  try {
    await api.delete(`/materials/${id}`)
    await fetchMaterials()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus materi.')
  }
}

onMounted(() => {
  fetchOptions()
  fetchMaterials()
})
</script>
