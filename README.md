<div align="center">

# 🚀 tuntas.id
### *Minimalist Task Manager & Productivity Dashboard for Students*

[![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v3-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg?style=for-the-badge)](https://opensource.org/licenses/MIT)

</div>

---

## 📖 Tentang Proyek
**tuntas.id** adalah aplikasi manajemen tugas (*task manager*) minimalist dan modern yang dirancang khusus untuk membantu pelajar, siswa SMK (RPL), dan mahasiswa dalam mengorganisir jadwal tugas kuliah/sekolah, melacak tingkat energi belajar, serta memaksimalkan produktivitas harian.

---

## ✨ Fitur Utama
- **🎯 Manajemen Tugas Terstruktur:** Kelompokkan tugas berdasarkan mata kuliah dan tingkat prioritas energi (Ringan, Sedang, Berat).
- **🌙 Light & Dark Mode:** Fitur pergantian tema otomatis/manual untuk kenyamanan mata pengguna.
- **⏱️ Focus Timer (Pomodoro):** Pengatur waktu fokus belajar terintegrasi langsung di dalam dashboard.
- **📱 Responsive Design:** Tối ưu hóa tampilan secara mulus baik diakses melalui laptop maupun *smartphone*.
- **⚡ Fast Performance:** Dibangun dengan *stack* modern yang ringan dan cepat.

---

## 🛠️ Tech Stack
- **Backend:** [Laravel 13](https://laravel.com)
- **Frontend / Styling:** [Tailwind CSS v3](https://tailwindcss.com)
- **Database:** MySQL / SQLite
- **Build Tool:** Vite

---

## ⚙️ Cara Instalasi (Lokal)

Jika ingin menjalankan proyek ini di komputer lokalmu, ikuti langkah-langkah berikut:

1. **Clone repository ini:**
   ```bash
   git clone https://github.com/codedbymaul/tuntas-id.git
   cd tuntas-id
   ```

2. **Install dependensi PHP (Composer):**
   ```bash
   composer install
   ```

3. **Install dependensi JavaScript (NPM):**
   ```bash
   npm install
   ```

4. **Salin file konfigurasi environment:**
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key:**
   ```bash
   php artisan key:generate
   ```

6. **Konfigurasi Database:**
   Sesuaikan pengaturan database di file `.env` kamu, lalu jalankan migrasi:
   ```bash
   php artisan migrate
   ```

7. **Jalankan server lokal & asset bundler:**
   Di terminal pertama:
   ```bash
   php artisan serve
   ```
   Di terminal kedua:
   ```bash
   npm run dev
   ```

8. Buka browser dan akses `http://127.0.0.1:8000`.

---

## 👨‍💻 Author
Dibuat dengan ❤️ oleh **Alief Maulana Rachmat** ([@codedbymaul](https://github.com/codedbymaul)).
