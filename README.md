# LMS MI Al-Ikhlas

Sistem informasi akademik berbasis web untuk MI Al-Ikhlas. Backend menggunakan Laravel 12 (REST API dengan Laravel Sanctum), dan frontend menggunakan Vue 3 (Vite + Tailwind CSS).

## Peran Pengguna

- **Admin**: Mengelola data master (siswa, guru, orang tua, kelas, mata pelajaran, penugasan guru, dan akun pengguna).
- **Guru**: Mengelola materi, tugas, pencatatan pengumpulan tugas, presensi siswa, dan penilaian.
- **Orang Tua**: Akses hanya baca untuk melihat profil anak, materi, tugas, kehadiran, dan nilai. Mendukung akun wali dengan banyak anak.
- **Siswa**: Tidak memiliki akun login. Pengumpulan tugas dilakukan langsung di kelas dan dicatat oleh guru.

## Kebutuhan Sistem

- PHP >= 8.2 (ekstensi: `pdo_mysql`, `mysqli`, `fileinfo`, `mbstring`)
- Composer >= 2.x
- Node.js >= 18.x dan npm
- MySQL atau MariaDB

## Instalasi dan Menjalankan Proyek

### 1. Backend (Laravel)

Masuk ke direktori `backend`:
```bash
cd backend
```

Salin template konfigurasi lingkungan jika file `.env` belum ada:
```bash
copy .env.example .env
```

Pastikan konfigurasi koneksi database pada `.env` sudah sesuai:
```env
APP_NAME="LMS MI Al-Ikhlas"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms_mi_alikhlas
DB_USERNAME=root
DB_PASSWORD=
```

Pasang dependensi PHP dan generate application key jika belum:
```bash
composer install
php artisan key:generate
```

Buat database `lms_mi_alikhlas` di MySQL, lalu jalankan migrasi beserta data seeder:
```bash
php artisan migrate --force
php artisan db:seed --force
```

Buat tautan penyimpanan publik untuk lampiran berkas materi dan tugas:
```bash
php artisan storage:link
```

Jalankan server backend:
```bash
php artisan serve --port=8000
```
Backend berjalan di `http://localhost:8000`.

### 2. Frontend (Vue 3 + Vite)

Buka terminal baru, lalu masuk ke direktori `frontend`:
```bash
cd frontend
```

Pasang dependensi Node.js:
```bash
npm install
```

Jalankan development server:
```bash
npm run dev
```
Frontend berjalan di `http://localhost:5173`.

## Akun Demo

| Peran | Username / Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` / `admin@alikhlas.sch.id` | `admin123` | Akses data master dan konfigurasi sistem |
| **Guru** | `guru_ahmad` / `guru1@alikhlas.sch.id` | `password123` | Guru Fikih Kelas 1A & 2A |
| **Guru** | `guru_siti` / `guru2@alikhlas.sch.id` | `password123` | Guru Matematika Kelas 1A |
| **Orang Tua** | `ortu_hendra` / `ortu1@alikhlas.sch.id` | `password123` | Wali siswa Bilal & Aisyah |
| **Orang Tua** | `ortu_nur` / `ortu2@alikhlas.sch.id` | `password123` | Wali siswa Farhan |

## Endpoint API

### Autentikasi
- `POST /api/auth/login` - Login pengguna dan pembuatan token Sanctum.
- `GET /api/auth/me` - Ambil profil pengguna aktif.
- `POST /api/auth/logout` - Cabut token aktif.

### Dashboard
- `GET /api/dashboard` - Ambil ringkasan data sesuai peran pengguna.

### Data Master (Admin)
- `GET /api/classes`, `GET /api/classes/{id}` - Daftar dan detail kelas.
- `POST|PUT|DELETE /api/admin/classes` - Kelola kelas.
- `GET /api/subjects`, `GET /api/subjects/{id}` - Daftar dan detail mata pelajaran.
- `POST|PUT|DELETE /api/admin/subjects` - Kelola mata pelajaran.
- `GET|POST|PUT|DELETE /api/teachers` - Kelola guru.
- `GET|POST|PUT|DELETE /api/parents` - Kelola orang tua.
- `GET|POST|PUT|DELETE /api/students` - Kelola siswa.
- `GET|POST|DELETE /api/class-subjects` - Kelola penugasan guru dan mata pelajaran ke kelas.

### Pembelajaran
- `GET|POST|PUT|DELETE /api/materials` - Kelola materi dan lampiran berkas.
- `GET|POST|PUT|DELETE /api/assignments` - Kelola tugas.
- `PUT /api/assignment-records/{id}` - Perbarui status pengumpulan dan nilai tugas siswa.
- `POST /api/assignment-records/batch` - Perbarui massal status pengumpulan tugas per kelas.

### Presensi dan Penilaian
- `GET /api/attendances` - Ambil data presensi (filter kelas, tanggal, siswa).
- `POST /api/attendances/batch` - Simpan presensi harian per kelas (hadir, sakit, izin, alpa).
- `GET /api/attendances/recap` - Rekap presensi harian dan bulanan.
- `GET|POST|PUT|DELETE /api/grades` - Kelola nilai siswa.

## Pengujian

Jalankan test suite backend:
```bash
cd backend
php artisan test
```
