# Aplikasi To-Do List dengan Keamanan & API

Aplikasi ini adalah sebuah sistem manajemen tugas (To-Do List) sederhana yang dibangun menggunakan framework Laravel, dengan fokus pada implementasi fitur keamanan dasar dan penyediaan endpoint API.

## 🚀 Fitur Utama

- **Sistem Autentikasi**:
  - Registrasi akun baru dengan password yang di-hash (BCRYPT).
  - Login dan Logout yang aman dengan regenerasi session.
  - Fitur Lupa Password (Reset langsung) yang praktis.
- **Manajemen Tugas (CRUD)**:
  - Menambah, melihat, memperbarui, dan menghapus tugas.
  - Status penyelesaian tugas (Selesai/Belum).
- **Endpoint API**:
  - Akses data To-Do List dalam format JSON melalui `/api/todos`.
- **Keamanan (Security Aware)**:
  - Proteksi CSRF pada semua form.
  - Pencegahan XSS melalui auto-escaping Blade.
  - Pencegahan SQL Injection menggunakan Eloquent ORM.
  - Proteksi rute menggunakan Middleware.

## 🛠️ Spesifikasi Teknologi

- **Framework**: Laravel 12.0
- **Bahasa Pemrograman**: PHP ^8.2
- **Database**: MySQL
- **Frontend UI**: 
  - AdminLTE 4 (Bootstrap 5) untuk halaman Autentikasi.
  - Tailwind CSS untuk halaman utama To-Do List.
- **Package Manager**: Composer & NPM

## 📋 Prasyarat Instalasi

Pastikan perangkat Anda sudah terinstal:
- PHP >= 8.2
- Composer
- MySQL Server
- Node.js & NPM

## ⚙️ Cara Instalasi

1. **Clone atau Ekstrak Proyek**:
   Letakkan folder proyek di direktori server lokal Anda.

2. **Instal Dependensi**:
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment**:
   Salin `.env.example` menjadi `.env` dan sesuaikan pengaturan database Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=todo_list_pw
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Generate App Key**:
   ```bash
   php artisan key:generate
   ```

5. **Migrasi Database & Seeding**:
   ```bash
   php artisan migrate --seed
   ```
   *Catatan: Akun admin default adalah admin@gmail.com / admin*

6. **Jalankan Server**:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://localhost:8000`

## 📂 Struktur Folder Penting

- `app/Http/Controllers/`: Berisi logika autentikasi dan To-Do List.
- `routes/web.php`: Definisi rute aplikasi dan proteksi middleware.
- `resources/views/`: Berisi template tampilan (Blade).
- `SECURITY_CHECKLIST.md`: Dokumentasi checklist keamanan aplikasi.

---
*Proyek ini dikembangkan untuk memenuhi tugas Praktikum Pemrograman Web.*
