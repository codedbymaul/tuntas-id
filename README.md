📖 Tentang Proyek

tuntas.id adalah aplikasi manajemen tugas (task manager) minimalist dan modern yang dirancang khusus untuk membantu pelajar, siswa SMK (RPL), dan mahasiswa dalam mengorganisir jadwal tugas kuliah/sekolah, melacak tingkat energi belajar, serta memaksimalkan produktivitas harian.

✨ Fitur Utama

🎯 Manajemen Tugas Terstruktur: Kelompokkan tugas berdasarkan mata kuliah dan tingkat prioritas energi (Ringan, Sedang, Berat).

🌙 Light & Dark Mode: Fitur pergantian tema otomatis/manual untuk kenyamanan mata pengguna.

⏱️ Focus Timer (Pomodoro): Pengatur waktu fokus belajar terintegrasi langsung di dalam dashboard.

📱 Responsive Design: Tối ưu hóa tampilan secara mulus baik diakses melalui laptop maupun smartphone.

⚡ Fast Performance: Dibangun dengan stack modern yang ringan dan cepat.

🛠️ Tech Stack

Backend: Laravel 13

Frontend / Styling: Tailwind CSS v3

Database: MySQL / SQLite

Build Tool: Vite

⚙️ Cara Instalasi (Lokal)

Jika ingin menjalankan proyek ini di komputer lokalmu, ikuti langkah-langkah berikut:

Clone repository ini:

git clone https://github.com/codedbymaul/tuntas-id.git
cd tuntas-id


Install dependensi PHP (Composer):

composer install


Install dependensi JavaScript (NPM):

npm install


Salin file konfigurasi environment:

cp .env.example .env


Generate Application Key:

php artisan key:generate


Konfigurasi Database:
Sesuaikan pengaturan database di file .env kamu, lalu jalankan migrasi:

php artisan migrate


Jalankan server lokal & asset bundler:
Di terminal pertama:

php artisan serve


Di terminal kedua:

npm run dev


Buka browser dan akses http://127.0.0.1:8000.

👨‍💻 Author

Dibuat dengan ❤️ oleh Alief Maulana Rachmat (@codedbymaul).
