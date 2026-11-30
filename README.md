# LMS MI Al-Ikhlas

Sistem informasi manajemen pembelajaran dan administrasi akademik berbasis web yang dirancang khusus untuk Madrasah Ibtidaiyah (MI) Al-Ikhlas.

## Gambaran Umum

LMS MI Al-Ikhlas dibangun untuk menjawab kebutuhan digitalisasi administrasi pembelajaran di tingkat madrasah ibtidaiyah. Pada jenjang pendidikan dasar, siswa umumnya belum menggunakan gawai atau akun mandiri secara penuh, sehingga alur pembelajaran membutuhkan keterlibatan langsung antara guru di kelas dan pemantauan aktif oleh orang tua/wali dari rumah.

Aplikasi ini memfasilitasi integrasi pengelolaan data akademik master, distribusi materi pembelajaran, pemantauan tugas fisik di kelas, pencatatan presensi harian, serta rekapitulasi nilai rapor yang transparan dan dapat dipantau oleh orang tua secara real-time.

### Target Pengguna & Peran Sistem

1. **Administrator**: Pengelola penuh data master madrasah (guru, orang tua, siswa, kelas, mata pelajaran, penugasan pengajar, dan akun pengguna).
2. **Guru**: Pendidik yang mengelola materi pembelajaran, membuat tugas, mencatat status pengumpulan tugas fisik siswa di kelas, mengisi presensi harian, dan menginput nilai tugas/ujian.
3. **Orang Tua / Wali**: Pihak keluarga yang memiliki akses pemantauan (read-only) terhadap progres akademik anak (materi, status tugas, riwayat absensi, dan nilai). Mendukung satu akun wali yang memiliki lebih dari satu anak.
4. **Siswa**: Subjek didik yang tidak memiliki akun login langsung; seluruh pencatatan dilakukan oleh guru di kelas dan perkembangannya dipantau oleh orang tua.

---

## Fitur Utama

### 1. Manajemen Data Master (Admin)
- **Pengelolaan Pengguna**: Manajemen akun guru dan orang tua.
- **Data Akademik**: Pengelolaan data rombel/kelas, daftar mata pelajaran, dan profil siswa terdaftar.
- **Penugasan Guru**: Pemetaan guru pengampu terhadap mata pelajaran di masing-masing kelas (*class-subjects*).

### 2. Kegiatan Belajar Mengajar (Guru)
- **Distribusi Materi**: Unggah dan bagikan materi pembelajaran disertai lampiran berkas (PDF, dokumen, gambar) per kelas dan mata pelajaran.
- **Pemberian Tugas**: Pembuatan tugas terstruktur lengkap dengan instruksi, tenggat waktu, dan lampiran berkas penunjang.
- **Pencatatan Tugas Mandiri di Kelas**: Input status pengumpulan dan nilai tugas langsung dari guru untuk setiap siswa secara massal (*batch update*).

### 3. Presensi & Nilai Siswa (Guru & Admin)
- **Presensi Harian Kelas**: Pencatatan kehadiran siswa per kelas (Hadir, Sakit, Izin, Alpa) dengan fitur entri cepat (*batch save*).
- **Rekapitulasi Kehadiran**: Rekap data presensi harian dan bulanan yang dapat disaring per kelas.
- **Pengelolaan Nilai**: Input dan kalkulasi nilai per mata pelajaran untuk evaluasi tugas, ulangan harian, UTS, maupun UAS.

### 4. Portal Pemantauan Orang Tua (Orang Tua)
- **Dukungan Multi-Anak**: Pilihan beralih profil anak secara fleksibel jika wali memiliki lebih dari satu anak di madrasah.
- **Monitoring Pembelajaran**: Akses melihat materi dan status pengumpulan tugas masing-masing anak.
- **Riwayat Absensi & Nilai**: Pemantauan catatan kehadiran dan perolehan nilai anak secara transparan.

---

## Teknologi yang Digunakan

### Backend
- **Framework**: Laravel 12
- **Runtime**: PHP 8.2+
- **Autentikasi**: Laravel Sanctum (Token-based API Authentication)
- **Komponen Pendukung**: Laravel Pail, Laravel Pint, PHPUnit

### Frontend
- **Framework**: Vue 3 (Composition API & `<script setup>`)
- **Build Tool**: Vite 8
- **State Management**: Pinia
- **Routing**: Vue Router 4
- **Styling**: Tailwind CSS 3 & PostCSS
- **HTTP Client**: Axios
- **Ikon**: Lucide Vue Next

### Database
- **DBMS**: MySQL / MariaDB

---

## Arsitektur Aplikasi

LMS MI Al-Ikhlas mengadopsi arsitektur decoupled (Client-Server terpisah):
- **Frontend SPA (Single Page Application)**: Berjalan di browser klien, menangani antarmuka pengguna, navigasi halaman, state management, dan perutean terproteksi berdasarkan peran (*role-based routing*).
- **Backend REST API**: Menyediakan layanan endpoint JSON stateless yang dilindungi token bearer menggunakan Laravel Sanctum dan middleware otorisasi peran pengguna.

```mermaid
flowchart LR
    subgraph Client["Frontend (Vue 3 + Vite)"]
        UI["Antarmuka Pengguna\n(Admin / Guru / Orang Tua)"]
        Router["Vue Router\n(Role Guard)"]
        PiniaStore["Pinia Store\n(Auth & State)"]
        AxiosClient["Axios HTTP Client"]
        UI --> Router
        Router --> PiniaStore
        PiniaStore --> AxiosClient
    end

    subgraph Server["Backend (Laravel 12 API)"]
        RouteAPI["API Routes & Sanctum Auth"]
        Controllers["Controllers & Middleware"]
        Storage["Storage Disk\n(Lampiran Berkas)"]
        DB[(Database MySQL)]
        
        RouteAPI --> Controllers
        Controllers --> DB
        Controllers --> Storage
    end

    AxiosClient -- "HTTP Requests (Bearer Token)" --> RouteAPI
    RouteAPI -- "JSON Response" --> AxiosClient
```

---

## Struktur Proyek

```plaintext
lms-mi-alikhlas/
├── backend/                     # Backend API (Laravel 12)
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/Api/ # Controller penanganan REST API
│   │   │   └── Middleware/      # Middleware otentikasi & pengecekan role
│   │   └── Models/              # Model Eloquent data aplikasi
│   ├── config/                  # Konfigurasi aplikasi Laravel
│   ├── database/
│   │   ├── migrations/          # Definisi skema tabel database
│   │   └── seeders/             # Data awal untuk peran, akun demo, dan referensi
│   ├── routes/
│   │   └── api.php              # Definisi rute REST API
│   └── tests/                   # Automated tests (Feature & Unit)
│
├── frontend/                    # Frontend SPA (Vue 3 + Tailwind CSS)
│   ├── public/                  # Aset statis publik
│   └── src/
│       ├── assets/              # Aset gambar dan gaya CSS utama
│       ├── components/          # Komponen UI yang dapat digunakan kembali
│       ├── layouts/             # Tata letak halaman (Dashboard & Auth layout)
│       ├── pages/               # Tampilan halaman per peran pengguna
│       │   ├── admin/           # Halaman administrasi master
│       │   ├── teacher/         # Halaman guru (materi, tugas, presensi, nilai)
│       │   └── parent/          # Halaman portal pemantauan orang tua
│       ├── router/              # Konfigurasi Vue Router dan navigasi guard
│       ├── services/            # Modul komunikasi Axios ke backend API
│       ├── stores/              # State management Pinia (autentikasi dan sesi)
│       └── utils/               # Fungsi pembantu (helpers & formatters)
│
├── database_backup.sql          # Cadangan basis data MySQL
└── README.md                    # Dokumentasi utama proyek
```

---

## Instalasi dan Konfigurasi

### Prasyarat Sistem
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `fileinfo`, `mbstring`, `openssl`)
- Composer >= 2.x
- Node.js >= 18.x dan npm
- MySQL Server (atau MariaDB)

---

### 1. Konfigurasi Backend

1. Buka terminal dan masuk ke direktori backend:
   ```bash
   cd backend
   ```

2. Pasang dependensi PHP:
   ```bash
   composer install
   ```

3. Buat salinan berkas konfigurasi lingkungan:
   ```bash
   copy .env.example .env
   # atau pada sistem Unix/Linux:
   # cp .env.example .env
   ```

4. Buat Application Key:
   ```bash
   php artisan key:generate
   ```

5. Sesuaikan konfigurasi koneksi database pada berkas `.env`:
   ```env
   APP_NAME="LMS MI Al-Ikhlas"
   APP_URL=http://localhost:8000
   FRONTEND_URL=http://localhost:5173

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lms_mi_alikhlas
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. Siapkan database `lms_mi_alikhlas` pada MySQL Anda, lalu jalankan migrasi dan seeder:
   ```bash
   php artisan migrate --force
   php artisan db:seed --force
   ```

7. Buat symlink direktori penyimpanan berkas publik:
   ```bash
   php artisan storage:link
   ```

8. Jalankan server backend development:
   ```bash
   php artisan serve --port=8000
   ```
   Server backend berjalan pada `http://localhost:8000`.

---

### 2. Konfigurasi Frontend

1. Buka terminal baru dan masuk ke direktori frontend:
   ```bash
   cd frontend
   ```

2. Pasang dependensi Node.js:
   ```bash
   npm install
   ```

3. Jalankan server frontend development:
   ```bash
   npm run dev
   ```
   Aplikasi frontend dapat diakses melalui browser pada `http://localhost:5173`.

---

## Cara Penggunaan

1. Buka peramban (browser) dan akses alamat `http://localhost:5173`.
2. Masuk menggunakan salah satu kredensial akun uji coba berikut:

### Akun Demo

| Peran | Username / Email | Kata Sandi | Deskripsi Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin` / `admin@alikhlas.sch.id` | `admin123` | Akses penuh data master kelas, mapel, guru, wali, dan penugasan |
| **Guru** | `guru_ahmad` / `guru1@alikhlas.sch.id` | `password123` | Guru Fikih Kelas 1A & 2A (kelola materi, tugas, nilai, presensi) |
| **Guru** | `guru_siti` / `guru2@alikhlas.sch.id` | `password123` | Guru Matematika Kelas 1A |
| **Orang Tua** | `ortu_hendra` / `ortu1@alikhlas.sch.id` | `password123` | Wali siswa Bilal & Aisyah (monitoring 2 siswa) |
| **Orang Tua** | `ortu_nur` / `ortu2@alikhlas.sch.id` | `password123` | Wali siswa Farhan (monitoring 1 siswa) |

---

## Dokumentasi API

Seluruh endpoint API berada di bawah prefix `/api` dan menggunakan format JSON. Endpoint terproteksi memerlukan header `Authorization: Bearer <token>`.

### 1. Autentikasi
| Method | Endpoint | Fungsi | Keterangan |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/login` | Login pengguna | Body: `login` (username/email), `password` |
| `GET` | `/api/auth/me` | Profil pengguna aktif | Memerlukan token bearer |
| `POST` | `/api/auth/logout` | Logout & revocasi token | Memerlukan token bearer |

### 2. Dashboard
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/dashboard` | Statistik & data ringkasan sesuai peran pengguna yang login |

### 3. Data Master (Hak Akses: Admin)
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/classes` | Menampilkan seluruh kelas (bisa diakses semua peran login) |
| `GET` | `/api/classes/{id}` | Detail kelas tertentu |
| `POST` | `/api/admin/classes` | Menambahkan kelas baru |
| `PUT` | `/api/admin/classes/{id}` | Memperbarui data kelas |
| `DELETE` | `/api/admin/classes/{id}` | Menghapus kelas |
| `GET` | `/api/subjects` | Menampilkan seluruh mata pelajaran |
| `POST` | `/api/admin/subjects` | Menambahkan mata pelajaran baru |
| `PUT` | `/api/admin/subjects/{id}` | Memperbarui mata pelajaran |
| `DELETE` | `/api/admin/subjects/{id}` | Menghapus mata pelajaran |
| `GET`/`POST`/`PUT`/`DELETE` | `/api/teachers` | Manajemen data guru |
| `GET`/`POST`/`PUT`/`DELETE` | `/api/parents` | Manajemen data orang tua / wali |
| `GET`/`POST`/`PUT`/`DELETE` | `/api/students` | Manajemen data siswa |
| `GET`/`POST`/`DELETE` | `/api/class-subjects` | Manajemen penugasan mata pelajaran ke kelas & guru |

### 4. Pembelajaran (Materi & Tugas)
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/materials` | Daftar materi pembelajaran (dapat difilter per kelas/mapel) |
| `POST` | `/api/materials` | Unggah materi baru (multipart form-data dengan file lampiran) |
| `GET`/`PUT`/`DELETE` | `/api/materials/{id}` | Lihat detail, ubah, atau hapus materi |
| `GET` | `/api/assignments` | Daftar tugas siswa |
| `POST` | `/api/assignments` | Buat tugas baru |
| `GET`/`PUT`/`DELETE` | `/api/assignments/{id}` | Lihat detail, perbarui, atau hapus tugas |
| `PUT` | `/api/assignment-records/{id}` | Perbarui status penyelesaian atau nilai tugas siswa perorangan |
| `POST` | `/api/assignment-records/batch` | Perbarui status tugas secara massal per rombel |

### 5. Presensi & Nilai
| Method | Endpoint | Fungsi |
| :--- | :--- | :--- |
| `GET` | `/api/attendances` | Riwayat presensi (filter kelas, rentang tanggal, siswa) |
| `POST` | `/api/attendances/batch` | Simpan catatan presensi harian rombel secara massal |
| `GET` | `/api/attendances/recap` | Laporan rekapitulasi kehadiran (harian dan bulanan) |
| `GET` | `/api/grades` | Daftar rekap nilai siswa |
| `POST` | `/api/grades` | Input nilai siswa |
| `PUT`/`DELETE` | `/api/grades/{id}` | Ubah atau hapus data nilai siswa |

---

## Pengujian Sistem

Proyek ini dilengkapi dengan suite pengujian otomatis backend berbasis PHPUnit:

```bash
cd backend
php artisan test
```
