# PROMPT AI — MEMBUAT README.md BERFOKUS PADA PROYEK

Bertindaklah sebagai Technical Writer dan Software Documentation Engineer profesional.

Tugas Anda adalah menganalisis keseluruhan source code proyek yang sedang dibuka, kemudian membuat atau memperbarui file `README.md` yang informatif, profesional, minimalis, dan berfokus sepenuhnya pada proyek.

## 1. Tujuan Utama

Buat README yang menjelaskan:
- Apa proyek ini dan masalah yang ingin diselesaikan.
- Tujuan dan fungsi utama aplikasi.
- Fitur-fitur yang tersedia.
- Teknologi dan arsitektur yang digunakan.
- Cara instalasi dan menjalankan proyek.
- Struktur direktori proyek.
- Gambaran penggunaan aplikasi.

README harus membantu seseorang memahami proyek tanpa harus membaca seluruh source code terlebih dahulu.

## 2. Prinsip Penulisan

WAJIB mengikuti ketentuan berikut:

- Gunakan bahasa Indonesia yang baku, natural, dan profesional.
- Fokus sepenuhnya pada proyek, bukan identitas developer.
- Hindari kalimat promosi, hiperbola, dan klaim berlebihan.
- Jangan menggunakan emoji secara berlebihan.
- Jangan menambahkan informasi yang tidak ditemukan dalam proyek.
- Jangan mengarang fitur, teknologi, endpoint, atau konfigurasi.
- Gunakan penjelasan singkat tetapi tetap informatif.
- Hindari penjelasan yang panjang dan repetitif.
- Gunakan format Markdown dengan hierarki heading yang konsisten.
- Jangan membuat README seperti CV developer atau profil perusahaan.

## 3. Struktur README

Gunakan struktur berikut sesuai relevansi proyek:

### A. Judul Proyek
Nama proyek dan deskripsi singkat mengenai fungsi utamanya.

### B. Gambaran Umum
Jelaskan:
- Apa aplikasi ini.
- Permasalahan yang ingin diselesaikan.
- Bagaimana aplikasi bekerja secara umum.
- Siapa target pengguna aplikasi.

### C. Fitur Utama
Daftar fitur utama yang benar-benar sudah diimplementasikan.

Berikan deskripsi singkat untuk setiap fitur.

### D. Teknologi yang Digunakan
Kelompokkan teknologi berdasarkan fungsinya:
- Frontend
- Backend
- Database
- Autentikasi
- Tools dan Library

Hanya tampilkan teknologi yang benar-benar digunakan.

### E. Arsitektur Aplikasi
Jelaskan arsitektur aplikasi dan hubungan antarkomponen.

Jika relevan, gunakan diagram Mermaid sederhana untuk menggambarkan alur sistem.

### F. Struktur Proyek
Tampilkan struktur folder dan file penting.

Berikan deskripsi singkat mengenai direktori atau file utama. Jangan tampilkan seluruh file jika tidak diperlukan.

### G. Instalasi dan Konfigurasi
Berikan panduan instalasi secara bertahap:
1. Clone repository.
2. Instal dependensi.
3. Konfigurasi environment variable.
4. Konfigurasi database jika diperlukan.
5. Jalankan backend dan frontend sesuai arsitektur proyek.

Gunakan perintah terminal yang benar-benar sesuai dengan proyek.

### H. Cara Penggunaan
Jelaskan cara menjalankan dan menggunakan aplikasi.

Sertakan akun demo hanya jika memang tersedia di dalam proyek.

### I. Dokumentasi API
Jika proyek menggunakan REST API, sertakan:
- Daftar endpoint utama.
- HTTP method.
- Fungsi endpoint.
- Parameter atau request body jika dapat diverifikasi.

Jika tidak menggunakan API, bagian ini tidak perlu dibuat.

### J. Tampilan Aplikasi
Sediakan bagian untuk screenshot aplikasi jika tersedia.

Gunakan gambar yang sudah ada di repository. Jangan membuat screenshot palsu atau menggunakan gambar placeholder yang se