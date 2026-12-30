# tuntas.id

**tuntas.id** adalah aplikasi web manajemen tugas dan produktivitas mahasiswa berbasis Laravel. Dirancang dengan tampilan minimalis (mendukung mode *Light* dan *Dark*), aplikasi ini membantu mengatur daftar tugas, jadwal kuliah, sesi fokus belajar, kebiasaan harian lewat sistem *Streak & Daily Quest*, serta identitas **Kartu Mahasiswa Digital (KTM)**.

---

## Fitur Utama

### 1. Manajemen Tugas & Sub-tugas (`/dashboard`)
- **Navigasi & filter cepat:** Semua Tugas, Hari Ini, Minggu Ini, Selesai, serta filter per **Mata Kuliah** di sidebar.
- **Pencarian cepat:** Mendukung pintasan keyboard `Ctrl + K`.
- **Ringkasan semester (Bento Cards):**
  - Persentase progres penyelesaian tugas semester.
  - Hitung mundur ujian terdekat lengkap dengan opsi ekspor kalender (`.ics`).
  - Filter tugas berdasarkan **Level Energi** (*Ringan*, *Sedang*, *Berat*).
- **Quick-Add Task Bar:** Tambah tugas beserta mata kuliah, *deadline*, dan level energi langsung dari dashboard.
- **Pengurutan tugas:** Urutkan daftar tugas aktif berdasarkan *Deadline* atau *Terbaru*.
- **Panel detail tugas (*Inspector*):** Atur catatan tugas, tautan referensi, dan kelola daftar sub-tugas (*checklist*).
- **Aksi cepat:** Ekspor `.ics`, **Kirim ke WA** (otomatis memakai nomor WhatsApp dari profil), dan **Panic Mode**.

### 2. Focus Timer & Tema
- Timer belajar ala Pomodoro (**Fokus 25m** dan **Istirahat 5m**) yang terintegrasi di panel kanan dashboard.
- Penghitung sesi fokus selesai harian yang terhubung dengan halaman Streak & Daily Quest.
- Pilihan tema **Light / Dark Mode** yang tersimpan di `localStorage` browser (`tuntas_theme`).

### 3. Jadwal Kuliah (`/schedule`)
- Pengelolaan jadwal kelas per hari dalam seminggu (mata kuliah, ruangan, jam mulai–selesai).
- Ringkasan jadwal kelas hari ini ditampilkan otomatis di halaman Streak & Daily Quest.

### 4. Streak, XP & Daily Quest (`/streak`)
- **4 misi harian** yang reset otomatis setiap pukul `00:00 WIB` (total **150 XP/hari**):

| Misi | Cara Menyelesaikan | Reward |
| --- | --- | :---: |
| Buka tuntas.id hari ini | Check-in harian saat membuka halaman Streak | +20 XP |
| Cek jadwal kuliah | Lihat kelas dan ruangan hari ini | +30 XP |
| Cicil 1 sub-tugas atau tambah 1 tugas | Centang 1 sub-tugas atau catat tugas baru di Dashboard | +40 XP |
| Selesaikan minimal 1 tugas | Tuntaskan 1 tugas penuh di Dashboard | +60 XP |

- **Sistem Level:**

| Level | Rentang Total XP |
| --- | --- |
| Bronze | 0 – 499 XP |
| Silver | 500 – 1.499 XP |
| Gold | 1.500 – 3.499 XP |
| Platinum | 3.500 – 6.999 XP |
| Diamond | 7.000+ XP |

- **Maskot SVG interaktif** dengan 3 ekspresi animasi (*sleepy*, *active*, *celebrate*) sesuai progres harian.
- **Pelacakan konsistensi:** Streak Saat Ini, Rekor Terbaik, dan strip kalender mingguan (Sen–Min).
- **Pencatatan otomatis** melalui *hook* di `TaskController`, `SubtaskController`, dan endpoint `streak.event` (zona waktu `Asia/Jakarta`).

### 5. Profil & Kartu Mahasiswa Digital / KTM (`/profile`)
- Tampilan ringkasan profil berbentuk **Kartu Mahasiswa Digital (KTM)** dengan bingkai foto rasio `3:4`, nomor ID akun, dan status aktif.
- **Upload foto profil** (`JPG`, `JPEG`, `PNG`, `WebP`, maks. 2 MB) dengan *preview* instan sebelum disimpan serta opsi hapus foto.
- File foto lama otomatis dihapus dari storage saat diganti, dicentang hapus, atau ketika akun dihapus.
- Foto profil juga tampil pada panel Level & XP di halaman `/streak` (otomatis kembali ke inisial nama jika belum ada foto).
- **Data identitas:** Nama Lengkap, Email, NIM/NIS (`student_id`), Sekolah/Kampus, Kelas/Jurusan/Semester, Bio/Target Belajar, serta Nomor WhatsApp (awalan `08` diformat otomatis ke `628`).
- **Keamanan akun:** Ganti password dan hapus akun permanen dengan modal konfirmasi password.

---

## Tech Stack

- **Backend:** PHP & Laravel (Eloquent ORM, Blade Templates, Migrations)
- **Frontend:** Tailwind CSS, Alpine.js, Vite
- **Font & Ikon:** Inter, JetBrains Mono, Inline SVG
- **Storage:** Laravel Public Disk (`storage/app/public/avatars`)

---

## Struktur File Utama

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── ProfileController.php      # Profil, upload/hapus avatar, & hapus akun
│   │   ├── StreakController.php       # Logika streak, XP, level, & Daily Quest
│   │   ├── SubtaskController.php      # CRUD & toggle sub-tugas (+ hook streak)
│   │   └── TaskController.php         # CRUD & toggle tugas (+ hook streak)
│   └── Requests/
│       └── ProfileUpdateRequest.php   # Validasi profil, WA (628), NIM, & avatar
└── Models/
    ├── StreakLog.php                  # Log aktivitas, XP, & quest harian (WIB)
    └── User.php                       # Relasi & helper avatar/inisial/WhatsApp

database/migrations/
├── ..._create_streak_logs_table.php
├── ..._add_progress_counts_to_streak_logs_table.php
└── ..._add_avatar_and_student_id_to_users_table.php

resources/views/
├── dashboard.blade.php                # Ruang kerja tugas & Focus Timer
├── profile/edit.blade.php             # Halaman Profil & KTM Digital
└── streak/index.blade.php             # Halaman Streak, Maskot, & Daily Quest
```

---

## Instalasi & Menjalankan Secara Lokal

### Prasyarat
- PHP & Composer
- Node.js & npm
- Database yang didukung Laravel (misalnya MySQL melalui XAMPP)

### Langkah-langkah

1. **Clone repository**
   ```bash
   git clone [https://github.com/codedbymaul/tuntas-id.git](https://github.com/codedbymaul/tuntas-id.git)
   cd tuntas-id
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Salin file environment & buat application key**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Atur koneksi database di `.env`**, lalu jalankan migrasi dan buat symbolic link storage untuk foto profil:
   ```bash
   php artisan migrate
   php artisan storage:link
   ```

5. **Build aset frontend (Tailwind & Vite)**
   ```bash
   npm run build
   ```
   *(Di PowerShell Windows, gunakan `npm.cmd run build` jika eksekusi skrip diblokir.)*

6. **Bersihkan cache view (opsional) & jalankan server lokal**
   ```bash
   php artisan view:clear
   php artisan serve
   ```
   Buka aplikasi di `http://127.0.0.1:8000`.

---

## Catatan

- File `.env`, hasil build `public/build/`, dan foto yang diunggah pengguna di `storage/app/public/avatars/` tidak ikut di-commit ke Git.
- Setelah menarik (*pull*) pembaruan terbaru di perangkat lain, pastikan menjalankan kembali `php artisan migrate`, `php artisan storage:link` (bila belum pernah), dan `npm run build`.
- Perhitungan reset harian *Daily Quest* dan kalender streak menggunakan zona waktu **WIB (`Asia/Jakarta`)**.

---

## Lisensi

Proyek ini dibuat untuk keperluan pembelajaran dan pengembangan personal. Tambahkan lisensi (misalnya MIT) sesuai kebutuhanmu.
