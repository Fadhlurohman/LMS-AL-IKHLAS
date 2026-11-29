<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Rekap Nilai Siswa</h1>
          <p class="text-sm text-gray-500">Kelola nilai tugas, ujian, dan penilaian lainnya</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Input Nilai Siswa
        </button>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm flex flex-wrap gap-3 items-center">
        <select v-model="filterClass" @change="fetchGrades" class="px-3 py-2 text-sm border rounded-lg outline-none">
          <option value="">Semua Kelas</option>
          <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
        </select>
        <select v-model="filterSubject" @change="fetchGrades" class="px-3 py-2 text-sm border rounded-lg outline-none">
          <option value="">Semua Mapel</option>
          <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
        </select>
        <select v-model="filterCategory" @change="fetchGrades" class="px-3 py-2 text-sm border rounded-lg outline-none">
          <option value="">Semua Kategori</option>
          <option value="tugas">Tugas</option>
          <option value="ujian">Ujian</option>
          <option value="lainnya">Lainnya</option>
        </select>
      </div>

      <!-- Grades Table -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">Nama Siswa</th>
                <th class="px-6 py-3.5">Kelas</th>
                <th class="px-6 py-3.5">Mata Pelajaran</th>
                <th class="px-6 py-3.5">Kategori & Asesmen</th>
                <th class="px-6 py-3.5">Nilai</th>
                <th class="px-6 py-3.5">Keterangan</th>
                <th class="px-6 py-3.5 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="g in grades" :key="g.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-semibold text-gray-900">{{ g.student?.full_name }}</td>
                <td class="px-6 py-4">{{ g.school_class?.name }}</td>
                <td class="px-6 py-4">{{ g.subject?.name }}</td>
                <td class="px-6 py-4">
                  <span class="capitalize px-2 py-0.5 rounded text-xs font-semibold bg-gray-100 text-gray-700 mr-2">
                    {{ g.category }}
                  </span>
                  <span class="text-xs text-gray-500">{{ g.assessment_name || '-' }}</span>
                </td>
                <td class="px-6 py-4">
                  <span class="font-bold text-base text-emerald-700">{{ g.score }}</span>
                </td>
                <td class="px-6 py-4 text-xs text-gray-500">{{ g.notes || '-' }}</td>
                <td class="px-6 py-4 text-right space-x-2">
                  <button @click="deleteGrade(g.id)" class="text-red-600 hover:text-red-800 font-medium text-xs">Hapus</button>
                </td>
              </tr>
              <tr v-if="grades.length === 0">
                <td colspan="7" class="px-6 py-8 text-center text-gray-400">Belum ada data nilai tercatat.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Modal Input Nilai -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl space-y-4">
          <h3 class="text-lg font-bold text-gray-900">Input Nilai Siswa</h3>
          <div class="space-y-3 text-xs">
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Pilih Kelas</label>
              <select v-model="form.class_id" @change="loadStudentsForModal" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Pilih Siswa</label>
              <select v-model="form.student_id" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option v-for="s in modalStudents" :key="s.id" :value="s.id">{{ s.full_name }} ({{ s.nis }})</option>
              </select>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Mata Pelajaran</label>
              <select v-model="form.subject_id" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                <option v-for="s in subjects" :key="s.id" :value="s.id">{{ s.name }}</option>
              </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block font-semibold text-gray-700 mb-1">Kategori</label>
                <select v-model="form.category" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
                  <option value="tugas">Nilai Tugas</option>
                  <option value="ujian">Nilai Ujian</option>
                  <option value="lainnya">Lainnya</option>
                </select>
              </div>
              <div>
                <label class="block font-semibold text-gray-700 mb-1">Skor / Nilai (0-100)</label>
                <input v-model="form.score" type="number" step="0.1" min="0" max="100" placeholder="85.5" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
              </div>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Nama Asesmen</label>
              <input v-model="form.assessment_name" type="text" placeholder="Contoh: Ulangan Harian Bab 1" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Keterangan Tambahan</label>
              <input v-model="form.notes" type="text" placeholder="Catatan evaluasi" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveGrade" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan Nilai</button>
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

const grades = ref([])
const classes = ref([])
const subjects = ref([])
const modalStudents = ref([])
const showModal = ref(false)

const filterClass = ref('')
const filterSubject = ref('')
const filterCategory = ref('')

const form = reactive({
  class_id: '',
  student_id: '',
  subject_id: '',
  category: 'tugas',
  assessment_name: '',
  score: '',
  notes: '',
})

const fetchGrades = async () => {
  const params = {}
  if (filterClass.value) params.class_id = filterClass.value
  if (filterSubject.value) params.subject_id = filterSubject.value
  if (filterCategory.value) params.category = filterCategory.value

  const res = await api.get('/grades', { params })
  grades.value = res.data.data.data || res.data.data
}

const fetchOptions = async () => {
  const [resC, resS] = await Promise.all([
    api.get('/classes', { params: { all: true } }),
    api.get('/subjects', { params: { all: true } }),
  ])
  classes.value = resC.data.data
  subjects.value = resS.data.data
}

const loadStudentsForModal = async () => {
  if (!form.class_id) return
  const res = await api.get('/students', { params: { class_id: form.class_id, all: true } })
  modalStudents.value = res.data.data
  if (modalStudents.value.length > 0) {
    form.student_id = modalStudents.value[0].id
  }
}

const openModal = () => {
  form.class_id = classes.value.length ? classes.value[0].id : ''
  form.subject_id = subjects.value.length ? subjects.value[0].id : ''
  form.category = 'tugas'
  form.assessment_name = ''
  form.score = ''
  form.notes = ''
  loadStudentsForModal()
  showModal.value = true
}

const saveGrade = async () => {
  try {
    await api.post('/grades', form)
    showModal.value = false
    await fetchGrades()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan nilai.')
  }
}

const deleteGrade = async (id) => {
  if (!confirm('Hapus nilai ini?')) return
  try {
    await api.delete(`/grades/${id}`)
    await fetchGrades()
  } catch (err) {
    alert('Gagal menghapus nilai.')
  }
}

onMounted(() => {
  fetchOptions()
  fetchGrades()
})
</script>
