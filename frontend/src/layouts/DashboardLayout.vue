<template>
  <div class="min-h-screen bg-background flex flex-col md:flex-row">
    <!-- Mobile Header -->
    <header class="md:hidden bg-white border-b border-gray-200 p-4 flex items-center justify-between sticky top-0 z-30">
      <div class="flex items-center space-x-2">
        <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow">
          MI
        </div>
        <span class="font-bold text-gray-800 text-sm">LMS MI Al-Ikhlas</span>
      </div>
      <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-gray-600 rounded-md hover:bg-gray-100">
        <Menu v-if="!mobileMenuOpen" class="w-6 h-6" />
        <X v-else class="w-6 h-6" />
      </button>
    </header>

    <!-- Sidebar -->
    <aside 
      :class="[
        'fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-gray-200 flex flex-col transition-transform duration-200 ease-in-out md:static md:translate-x-0',
        mobileMenuOpen ? 'translate-x-0' : '-translate-x-0 -translate-x-full md:translate-x-0'
      ]"
    >
      <!-- Brand Logo -->
      <div class="p-5 border-b border-gray-100 flex items-center space-x-3">
        <div class="w-10 h-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-bold shadow-md">
          MI
        </div>
        <div>
          <h1 class="font-bold text-gray-900 leading-tight">LMS MI Al-Ikhlas</h1>
          <p class="text-xs text-emerald-600 font-medium capitalize">{{ authStore.role || 'Portal Akademik' }}</p>
        </div>
      </div>

      <!-- Navigation Links -->
      <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
        <!-- ADMIN LINKS -->
        <template v-if="authStore.isAdmin">
          <RouterLink to="/admin/dashboard" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <LayoutDashboard class="w-5 h-5 mr-3" />
            <span>Dashboard</span>
          </RouterLink>
          <RouterLink to="/admin/classes" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <School class="w-5 h-5 mr-3" />
            <span>Data Kelas</span>
          </RouterLink>
          <RouterLink to="/admin/subjects" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <BookOpen class="w-5 h-5 mr-3" />
            <span>Mata Pelajaran</span>
          </RouterLink>
          <RouterLink to="/admin/teachers" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <Users class="w-5 h-5 mr-3" />
            <span>Data Guru</span>
          </RouterLink>
          <RouterLink to="/admin/parents" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <UserCheck class="w-5 h-5 mr-3" />
            <span>Data Orang Tua</span>
          </RouterLink>
          <RouterLink to="/admin/students" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <GraduationCap class="w-5 h-5 mr-3" />
            <span>Data Siswa</span>
          </RouterLink>
        </template>

        <!-- TEACHER LINKS -->
        <template v-else-if="authStore.isTeacher">
          <RouterLink to="/teacher/dashboard" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <LayoutDashboard class="w-5 h-5 mr-3" />
            <span>Dashboard</span>
          </RouterLink>
          <RouterLink to="/teacher/materials" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <FileText class="w-5 h-5 mr-3" />
            <span>Materi Pelajaran</span>
          </RouterLink>
          <RouterLink to="/teacher/assignments" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <CheckSquare class="w-5 h-5 mr-3" />
            <span>Tugas & Penilaian</span>
          </RouterLink>
          <RouterLink to="/teacher/attendances" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <CalendarCheck class="w-5 h-5 mr-3" />
            <span>Presensi Siswa</span>
          </RouterLink>
          <RouterLink to="/teacher/grades" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <Award class="w-5 h-5 mr-3" />
            <span>Rekap Nilai</span>
          </RouterLink>
        </template>

        <!-- PARENT LINKS -->
        <template v-else-if="authStore.isParent">
          <RouterLink to="/parent/dashboard" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <LayoutDashboard class="w-5 h-5 mr-3" />
            <span>Dashboard Anak</span>
          </RouterLink>
          <RouterLink to="/parent/materials" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <FileText class="w-5 h-5 mr-3" />
            <span>Materi Pembelajaran</span>
          </RouterLink>
          <RouterLink to="/parent/assignments" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <CheckSquare class="w-5 h-5 mr-3" />
            <span>Tugas & Pengumpulan</span>
          </RouterLink>
          <RouterLink to="/parent/attendances" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <CalendarCheck class="w-5 h-5 mr-3" />
            <span>Kehadiran Anak</span>
          </RouterLink>
          <RouterLink to="/parent/grades" class="nav-link" active-class="nav-link-active" @click="mobileMenuOpen = false">
            <Award class="w-5 h-5 mr-3" />
            <span>Nilai Akademik</span>
          </RouterLink>
        </template>
      </nav>

      <!-- User Profile & Logout -->
      <div class="p-4 border-t border-gray-100 bg-gray-50/50">
        <div class="flex items-center space-x-3 mb-3">
          <div class="w-9 h-9 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold text-sm">
            {{ userInitial }}
          </div>
          <div class="flex-1 min-w-0">
            <p class="text-sm font-semibold text-gray-900 truncate">{{ authStore.user?.name || 'Pengguna' }}</p>
            <p class="text-xs text-gray-500 truncate">{{ authStore.user?.email }}</p>
          </div>
        </div>
        <button 
          @click="handleLogout" 
          class="w-full flex items-center justify-center space-x-2 py-2 px-3 text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition"
        >
          <LogOut class="w-4 h-4" />
          <span>Keluar</span>
        </button>
      </div>
    </aside>

    <!-- Overlay backdrop for mobile -->
    <div 
      v-if="mobileMenuOpen" 
      @click="mobileMenuOpen = false" 
      class="fixed inset-0 bg-black/30 z-30 md:hidden"
    ></div>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
      <div class="flex-1 p-4 md:p-8 max-w-7xl mx-auto w-full">
        <slot />
      </div>
      <footer class="py-4 text-center text-xs text-gray-500 border-t border-gray-200 bg-white">
        &copy; 2026 LMS MI Al-Ikhlas — Sistem Manajemen Pembelajaran Madrasah
      </footer>
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import {
  Menu, X, LayoutDashboard, School, BookOpen, Users,
  UserCheck, GraduationCap, FileText, CheckSquare,
  CalendarCheck, Award, LogOut
} from 'lucide-vue-next'

const mobileMenuOpen = ref(false)
const authStore = useAuthStore()
const router = useRouter()

const userInitial = computed(() => {
  return (authStore.user?.name || 'U').charAt(0).toUpperCase()
})

const handleLogout = async () => {
  await authStore.logout()
  router.push('/login')
}
</script>

<style scoped>
.nav-link {
  @apply flex items-center px-3.5 py-2.5 text-sm font-medium text-gray-600 rounded-lg hover:bg-emerald-50 hover:text-emerald-700 transition-colors;
}
.nav-link-active {
  @apply bg-emerald-50 text-emerald-700 font-semibold border-r-2 border-emerald-600;
}
</style>
