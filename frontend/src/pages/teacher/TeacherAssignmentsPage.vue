<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Tugas & Penilaian Tugas</h1>
          <p class="text-sm text-gray-500">Kelola tugas madrasah dan rekap pencatatan pengumpulan langsung di kelas</p>
        </div>
        <button 
          @click="openModal()" 
          class="inline-flex items-center px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          <Plus class="w-4 h-4 mr-2" />
          Buat Tugas Baru
        </button>
      </div>

      <!-- Assignment Cards -->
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
                Tenggat: {{ formatDate(item.due_date) }}
              </span>
            </div>
            <h3 class="font-bold text-gray-900 text-base mb-1">{{ item.title }}</h3>
            <p class="text-xs text-gray-600 leading-relaxed mb-4">{{ item.description || 'Tidak ada deskripsi tugas.' }}</p>

            <!-- Stats pengumpulan -->
            <div class="bg-gray-50 rounded-xl p-3 flex items-center justify-between text-xs mb-4">
              <span class="text-gray-500">Status Pengumpulan:</span>
              <span class="font-bold text-emerald-700">
                {{ item.submitted_count || 0 }} / {{ item.total_students || 0 }} Siswa Mengumpulkan
              </span>
            </div>
          </div>

          <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
            <button 
              @click="openSubmissions(item)" 
              class="inline-flex items-center text-xs font-bold text-emerald-600 hover:text-emerald-800"
            >
              <CheckSquare class="w-4 h-4 mr-1" />
              Catat Pengumpulan Siswa
            </button>

            <div class="flex items-center space-x-2">
              <button @click="openModal(item)" class="text-xs text-emerald-600 hover:text-emerald-800 font-medium">Edit</button>
              <button @click="deleteAssignment(item.id)" class="text-xs text-red-600 hover:text-red-800 font-medium">Hapus</button>
            </div>
          </div>
        </div>

        <div v-if="assignments.length === 0" class="col-span-2 py-12 text-center text-gray-400 text-sm bg-white rounded-2xl border border-gray-100">
          Belum ada penugasan yang dibuat.
        </div>
      </div>

      <!-- Modal Create Assignment -->
      <div v-if="showModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
          <h3 class="text-lg font-bold text-gray-900">{{ editId ? 'Edit Tugas' : 'Buat Tugas Baru' }}</h3>
          <div class="space-y-3 text-xs">
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Judul Tugas</label>
              <input v-model="form.title" type="text" placeholder="Contoh: Menghafal Surat Al-Fatihah" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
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
            <div class="grid grid-cols-2 gap-3">
              <div>
                <label class="block font-semibold text-gray-700 mb-1">Tanggal Pemberian</label>
                <input v-model="form.given_date" type="date" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
              </div>
              <div>
                <label class="block font-semibold text-gray-700 mb-1">Batas Pengumpulan (Tenggat)</label>
                <input v-model="form.due_date" type="date" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
              </div>
            </div>
            <div>
              <label class="block font-semibold text-gray-700 mb-1">Petunjuk / Deskripsi Tugas</label>
              <textarea v-model="form.description" rows="3" placeholder="Instruksi pengerjaan tugas kepada siswa di kelas" class="w-full px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500"></textarea>
            </div>
          </div>
          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
            <button @click="saveAssignment" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan</button>
          </div>
        </div>
      </div>

      <!-- Modal Pencatatan Pengumpulan Siswa -->
      <div v-if="showSubmissionModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-xl space-y-4 max-h-[90vh] flex flex-col">
          <div class="border-b pb-3">
            <h3 class="text-lg font-bold text-gray-900">Pencatatan Tugas: {{ activeAssignment?.title }}</h3>
            <p class="text-xs text-gray-500">Kelas {{ activeAssignment?.school_class?.name }} • Pengumpulan langsung di sekolah</p>
          </div>

          <div class="flex-1 overflow-y-auto space-y-3 pr-1">
            <div 
              v-for="rec in assignmentRecords" 
              :key="rec.id" 
              class="p-3 rounded-xl border border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3"
            >
              <div>
                <p class="font-bold text-gray-900 text-sm">{{ rec.student?.full_name }}</p>
                <p class="text-xs font-mono text-gray-400">NIS: {{ rec.student?.nis }}</p>
              </div>

              <div class="flex flex-wrap items-center gap-2">
                <select v-model="rec.status" class="text-xs font-semibold px-2.5 py-1.5 rounded-lg border border-gray-300 outline-none">
                  <option value="belum_mengumpulkan">Belum Mengumpulkan</option>
                  <option value="sudah_mengumpulkan">Sudah Mengumpulkan</option>
                </select>

                <input 
                  v-if="rec.status === 'sudah_mengumpulkan'" 
                  v-model="rec.score" 
                  type="number" 
                  step="0.1" 
                  min="0" 
                  max="100" 
                  placeholder="Nilai (0-100)" 
                  class="w-24 text-xs px-2 py-1.5 border border-gray-300 rounded-lg outline-none"
                />

                <input 
                  v-model="rec.notes" 
                  type="text" 
                  placeholder="Catatan guru..." 
                  class="w-36 text-xs px-2 py-1.5 border border-gray-300 rounded-lg outline-none"
                />
              </div>
            </div>
          </div>

          <div class="flex justify-end space-x-3 pt-3 border-t">
            <button @click="showSubmissionModal = false" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-lg">Tutup</button>
            <button @click="saveSubmissions" class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg">Simpan Catatan</button>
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
import { Plus, CheckSquare } from 'lucide-vue-next'
import { formatDate } from '../../utils/date'

const assignments = ref([])
const classes = ref([])
const subjects = ref([])
const showModal = ref(false)
const showSubmissionModal = ref(false)
const editId = ref(null)
const activeAssignment = ref(null)
const assignmentRecords = ref([])

const form = reactive({
  title: '',
  class_id: '',
  subject_id: '',
  given_date: new Date().toISOString().substring(0, 10),
  due_date: new Date(Date.now() + 7 * 86400000).toISOString().substring(0, 10),
  description: '',
})

const fetchAssignments = async () => {
  const res = await api.get('/assignments')
  assignments.value = res.data.data.data || res.data.data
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
  if (item) {
    editId.value = item.id
    form.title = item.title
    form.class_id = item.class_id
    form.subject_id = item.subject_id
    form.given_date = item.given_date ? item.given_date.substring(0, 10) : ''
    form.due_date = item.due_date ? item.due_date.substring(0, 10) : ''
    form.description = item.description || ''
  } else {
    editId.value = null
    form.title = ''
    form.class_id = classes.value.length ? classes.value[0].id : ''
    form.subject_id = subjects.value.length ? subjects.value[0].id : ''
    form.given_date = new Date().toISOString().substring(0, 10)
    form.due_date = new Date(Date.now() + 7 * 86400000).toISOString().substring(0, 10)
    form.description = ''
  }
  showModal.value = true
}

const saveAssignment = async () => {
  try {
    if (editId.value) {
      await api.put(`/assignments/${editId.value}`, form)
    } else {
      await api.post('/assignments', form)
    }
    showModal.value = false
    await fetchAssignments()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan tugas.')
  }
}

const deleteAssignment = async (id) => {
  if (!confirm('Apakah Anda yakin ingin menghapus tugas ini?')) return
  try {
    await api.delete(`/assignments/${id}`)
    await fetchAssignments()
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menghapus tugas.')
  }
}

const openSubmissions = async (assignment) => {
  activeAssignment.value = assignment
  const res = await api.get(`/assignments/${assignment.id}`)
  assignmentRecords.value = res.data.data.records || []
  showSubmissionModal.value = true
}

const saveSubmissions = async () => {
  try {
    await api.post('/assignment-records/batch', {
      records: assignmentRecords.value.map(r => ({
        id: r.id,
        status: r.status,
        score: r.score,
        notes: r.notes,
      }))
    })
    showSubmissionModal.value = false
    await fetchAssignments()
    alert('Catatan pengumpulan berhasil disimpan.')
  } catch (err) {
    alert('Gagal menyimpan catatan pengumpulan.')
  }
}

onMounted(() => {
  fetchOptions()
  fetchAssignments()
})
</script>
