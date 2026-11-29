<template>
  <DashboardLayout>
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Presensi Siswa</h1>
          <p class="text-sm text-gray-500">Pencatatan absensi harian siswa madrasah per kelas</p>
        </div>
      </div>

      <!-- Filter Kelas dan Tanggal -->
      <div class="bg-white rounded-2xl border border-gray-100 p-5 shadow-sm flex flex-wrap gap-4 items-end">
        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Pilih Kelas</label>
          <select v-model="selectedClass" @change="loadStudents" class="px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500">
            <option v-for="c in classes" :key="c.id" :value="c.id">{{ c.name }}</option>
          </select>
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Presensi</label>
          <input v-model="selectedDate" @change="loadStudents" type="date" class="px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" />
        </div>

        <div>
          <label class="block text-xs font-semibold text-gray-700 mb-1">Sesi</label>
          <input v-model="sessionName" type="text" class="px-3 py-2 text-sm border rounded-lg outline-none focus:ring-2 focus:ring-emerald-500" placeholder="Pagi" />
        </div>

        <button 
          @click="saveAttendances" 
          class="ml-auto px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-lg shadow-sm transition"
        >
          Simpan Seluruh Presensi
        </button>
      </div>

      <!-- Presensi List Table -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-left text-sm text-gray-600">
            <thead class="bg-gray-50/80 text-xs uppercase font-semibold text-gray-500 border-b border-gray-100">
              <tr>
                <th class="px-6 py-3.5">NIS</th>
                <th class="px-6 py-3.5">Nama Siswa</th>
                <th class="px-6 py-3.5">Status Kehadiran</th>
                <th class="px-6 py-3.5">Catatan / Keterangan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              <tr v-for="s in studentList" :key="s.id" class="hover:bg-gray-50/60 transition">
                <td class="px-6 py-4 font-mono text-xs text-gray-500">{{ s.nis }}</td>
                <td class="px-6 py-4 font-semibold text-gray-900">{{ s.full_name }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center space-x-2">
                    <button 
                      type="button" 
                      v-for="st in ['hadir', 'sakit', 'izin', 'alpa']" 
                      :key="st"
                      @click="s.status = st"
                      :class="[
                        'px-2.5 py-1 rounded-md text-xs font-semibold capitalize transition',
                        s.status === st 
                          ? getStatusBadge(st) 
                          : 'bg-gray-100 text-gray-500 hover:bg-gray-200'
                      ]"
                    >
                      {{ st }}
                    </button>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <input 
                    v-model="s.notes" 
                    type="text" 
                    placeholder="Contoh: Sakit demam..." 
                    class="w-full max-w-xs px-2.5 py-1 text-xs border rounded-lg outline-none focus:border-emerald-500" 
                  />
                </td>
              </tr>
              <tr v-if="studentList.length === 0">
                <td colspan="4" class="px-6 py-8 text-center text-gray-400">Tidak ada data siswa di kelas yang dipilih.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </DashboardLayout>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import DashboardLayout from '../../layouts/DashboardLayout.vue'
import api from '../../services/api'

const classes = ref([])
const selectedClass = ref('')
const selectedDate = ref(new Date().toISOString().substring(0, 10))
const sessionName = ref('Pagi')
const studentList = ref([])

const getStatusBadge = (st) => {
  if (st === 'hadir') return 'bg-emerald-600 text-white'
  if (st === 'sakit') return 'bg-amber-500 text-white'
  if (st === 'izin') return 'bg-blue-600 text-white'
  return 'bg-red-600 text-white'
}

const loadStudents = async () => {
  if (!selectedClass.value) return
  const [resS, resA] = await Promise.all([
    api.get('/students', { params: { class_id: selectedClass.value, all: true } }),
    api.get('/attendances', { params: { class_id: selectedClass.value, date: selectedDate.value } })
  ])

  const existingAttendances = resA.data.data.data || resA.data.data || []
  const attMap = {}
  existingAttendances.forEach(a => {
    attMap[a.student_id] = a
  })

  studentList.value = resS.data.data.map(s => {
    const existing = attMap[s.id]
    return {
      id: s.id,
      nis: s.nis,
      full_name: s.full_name,
      status: existing ? existing.status : 'hadir',
      notes: existing ? existing.notes : '',
    }
  })
}

const saveAttendances = async () => {
  if (!selectedClass.value || studentList.value.length === 0) return
  try {
    await api.post('/attendances/batch', {
      class_id: selectedClass.value,
      date: selectedDate.value,
      session_name: sessionName.value,
      attendances: studentList.value.map(s => ({
        student_id: s.id,
        status: s.status,
        notes: s.notes,
      }))
    })
    alert('Data presensi berhasil disimpan.')
  } catch (err) {
    alert(err.response?.data?.message || 'Gagal menyimpan presensi.')
  }
}

onMounted(async () => {
  const res = await api.get('/classes', { params: { all: true } })
  classes.value = res.data.data
  if (classes.value.length > 0) {
    selectedClass.value = classes.value[0].id
    await loadStudents()
  }
})
</script>
