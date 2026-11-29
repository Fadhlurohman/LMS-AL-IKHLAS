import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'

import Login from '../pages/Login.vue'

// Admin Pages
import AdminDashboard from '../pages/admin/AdminDashboard.vue'
import ClassesPage from '../pages/admin/ClassesPage.vue'
import SubjectsPage from '../pages/admin/SubjectsPage.vue'
import TeachersPage from '../pages/admin/TeachersPage.vue'
import ParentsPage from '../pages/admin/ParentsPage.vue'
import StudentsPage from '../pages/admin/StudentsPage.vue'

// Teacher Pages
import TeacherDashboard from '../pages/teacher/TeacherDashboard.vue'
import TeacherMaterialsPage from '../pages/teacher/TeacherMaterialsPage.vue'
import TeacherAssignmentsPage from '../pages/teacher/TeacherAssignmentsPage.vue'
import TeacherAttendancesPage from '../pages/teacher/TeacherAttendancesPage.vue'
import TeacherGradesPage from '../pages/teacher/TeacherGradesPage.vue'

// Parent Pages
import ParentDashboard from '../pages/parent/ParentDashboard.vue'
import ParentMaterialsPage from '../pages/parent/ParentMaterialsPage.vue'
import ParentAssignmentsPage from '../pages/parent/ParentAssignmentsPage.vue'
import ParentAttendancesPage from '../pages/parent/ParentAttendancesPage.vue'
import ParentGradesPage from '../pages/parent/ParentGradesPage.vue'

const routes = [
  {
    path: '/',
    redirect: '/login',
  },
  {
    path: '/login',
    name: 'Login',
    component: Login,
    meta: { guestOnly: true },
  },

  // Admin Routes
  {
    path: '/admin/dashboard',
    name: 'AdminDashboard',
    component: AdminDashboard,
    meta: { requiresAuth: true, role: 'admin' },
  },
  {
    path: '/admin/classes',
    name: 'AdminClasses',
    component: ClassesPage,
    meta: { requiresAuth: true, role: 'admin' },
  },
  {
    path: '/admin/subjects',
    name: 'AdminSubjects',
    component: SubjectsPage,
    meta: { requiresAuth: true, role: 'admin' },
  },
  {
    path: '/admin/teachers',
    name: 'AdminTeachers',
    component: TeachersPage,
    meta: { requiresAuth: true, role: 'admin' },
  },
  {
    path: '/admin/parents',
    name: 'AdminParents',
    component: ParentsPage,
    meta: { requiresAuth: true, role: 'admin' },
  },
  {
    path: '/admin/students',
    name: 'AdminStudents',
    component: StudentsPage,
    meta: { requiresAuth: true, role: 'admin' },
  },

  // Teacher Routes
  {
    path: '/teacher/dashboard',
    name: 'TeacherDashboard',
    component: TeacherDashboard,
    meta: { requiresAuth: true, role: 'teacher' },
  },
  {
    path: '/teacher/materials',
    name: 'TeacherMaterials',
    component: TeacherMaterialsPage,
    meta: { requiresAuth: true, role: 'teacher' },
  },
  {
    path: '/teacher/assignments',
    name: 'TeacherAssignments',
    component: TeacherAssignmentsPage,
    meta: { requiresAuth: true, role: 'teacher' },
  },
  {
    path: '/teacher/attendances',
    name: 'TeacherAttendances',
    component: TeacherAttendancesPage,
    meta: { requiresAuth: true, role: 'teacher' },
  },
  {
    path: '/teacher/grades',
    name: 'TeacherGrades',
    component: TeacherGradesPage,
    meta: { requiresAuth: true, role: 'teacher' },
  },

  // Parent Routes
  {
    path: '/parent/dashboard',
    name: 'ParentDashboard',
    component: ParentDashboard,
    meta: { requiresAuth: true, role: 'parent' },
  },
  {
    path: '/parent/materials',
    name: 'ParentMaterials',
    component: ParentMaterialsPage,
    meta: { requiresAuth: true, role: 'parent' },
  },
  {
    path: '/parent/assignments',
    name: 'ParentAssignments',
    component: ParentAssignmentsPage,
    meta: { requiresAuth: true, role: 'parent' },
  },
  {
    path: '/parent/attendances',
    name: 'ParentAttendances',
    component: ParentAttendancesPage,
    meta: { requiresAuth: true, role: 'parent' },
  },
  {
    path: '/parent/grades',
    name: 'ParentGrades',
    component: ParentGradesPage,
    meta: { requiresAuth: true, role: 'parent' },
  },

  {
    path: '/:pathMatch(.*)*',
    redirect: '/login',
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
})

// Navigation Guard
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')
  const user = JSON.parse(localStorage.getItem('user') || 'null')

  if (to.meta.requiresAuth && !token) {
    return next('/login')
  }

  if (to.meta.guestOnly && token) {
    if (user?.role === 'admin') return next('/admin/dashboard')
    if (user?.role === 'teacher') return next('/teacher/dashboard')
    if (user?.role === 'parent') return next('/parent/dashboard')
  }

  if (to.meta.role && user?.role !== to.meta.role) {
    // Role mismatch, redirect to respective home
    if (user?.role === 'admin') return next('/admin/dashboard')
    if (user?.role === 'teacher') return next('/teacher/dashboard')
    if (user?.role === 'parent') return next('/parent/dashboard')
    return next('/login')
  }

  next()
})

export default router
