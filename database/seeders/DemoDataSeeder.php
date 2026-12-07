<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'mahasiswa@tuntas.id'],
            [
                'name' => 'Mahasiswa RPL',
                'password' => Hash::make('password'),
            ]
        );

        // Bersihkan data demo lama agar tidak duplikat saat dijalankan ulang
        $user->tasks()->delete();
        $user->courses()->delete();

        $user->examSetting()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'exam_name' => 'UAS Semester 1 RPL',
                'exam_date' => now()->addDays(14)->toDateString(),
            ]
        );

        // 7 Mata Kuliah RPL Semester 1
        $inggris   = $user->courses()->create(['name' => 'Bahasa Inggris 1', 'color_theme' => 'amber']);
        $matdis    = $user->courses()->create(['name' => 'Matematika Diskrit', 'color_theme' => 'purple']);
        $matter    = $user->courses()->create(['name' => 'Matematika Terapan', 'color_theme' => 'purple']);
        $prpl      = $user->courses()->create(['name' => 'Pengantar Rekayasa Perangkat Lunak', 'color_theme' => 'blue']);
        $algopro   = $user->courses()->create(['name' => 'Algoritma dan Pemrograman', 'color_theme' => 'blue']);
        $arkom     = $user->courses()->create(['name' => 'Arsitektur Komputer', 'color_theme' => 'green']);
        $sisop     = $user->courses()->create(['name' => 'Sistem Operasi', 'color_theme' => 'green']);

        // Tugas 1 (Panic Mode < 48 jam + Sub-tugas)
        $taskAlgopro = $user->tasks()->create([
            'course_id' => $algopro->id,
            'title' => 'Praktikum Percabangan & Perulangan (Flowchart + Coding)',
            'deadline' => now()->addHours(18),
            'energy_level' => 'berat',
            'is_completed' => false,
        ]);

        $taskAlgopro->subtasks()->createMany([
            ['title' => 'Buat flowchart studi kasus kasir sederhana', 'is_completed' => true],
            ['title' => 'Tulis kode program perulangan & kondisi', 'is_completed' => true],
            ['title' => 'Uji coba input kasus & screenshot output terminal', 'is_completed' => false],
            ['title' => 'Upload source code dan laporan ke LMS', 'is_completed' => false],
        ]);

        // Tugas 2 (Panic Mode < 48 jam + Sub-tugas)
        $taskPrpl = $user->tasks()->create([
            'course_id' => $prpl->id,
            'title' => 'Analisis Kebutuhan Fungsional & Studi Kasus SDLC',
            'deadline' => now()->addHours(36),
            'energy_level' => 'berat',
            'is_completed' => false,
        ]);

        $taskPrpl->subtasks()->createMany([
            ['title' => 'Tentukan studi kasus sistem & daftar aktor', 'is_completed' => true],
            ['title' => 'Bandingkan model Waterfall vs Agile', 'is_completed' => false],
            ['title' => 'Susun dokumen spesifikasi kebutuhan singkat', 'is_completed' => false],
        ]);

        // Tugas 3
        $user->tasks()->create([
            'course_id' => $matdis->id,
            'title' => 'Latihan Soal Logika Proposisi, Tabel Kebenaran & Himpunan',
            'deadline' => now()->addDays(2),
            'energy_level' => 'sedang',
            'is_completed' => false,
        ]);

        // Tugas 4 (+ Sub-tugas)
        $taskSisop = $user->tasks()->create([
            'course_id' => $sisop->id,
            'title' => 'Praktikum Perintah Dasar Terminal Linux & Hak Akses File',
            'deadline' => now()->addDays(3),
            'energy_level' => 'sedang',
            'is_completed' => false,
        ]);

        $taskSisop->subtasks()->createMany([
            ['title' => 'Siapkan environment Linux (WSL / VirtualBox)', 'is_completed' => true],
            ['title' => 'Praktik perintah chmod, chown, dan manajemen direktori', 'is_completed' => false],
        ]);

        // Tugas 5
        $user->tasks()->create([
            'course_id' => $arkom->id,
            'title' => 'Rangkuman Siklus Fetch-Decode-Execute CPU & Fungsi Register',
            'deadline' => now()->addDays(4),
            'energy_level' => 'ringan',
            'is_completed' => false,
        ]);

        // Tugas 6
        $user->tasks()->create([
            'course_id' => $matter->id,
            'title' => 'Tugas Operasi Matriks & Sistem Persamaan Linear',
            'deadline' => now()->addDays(5),
            'energy_level' => 'sedang',
            'is_completed' => false,
        ]);

        // Tugas 7
        $user->tasks()->create([
            'course_id' => $inggris->id,
            'title' => 'Reading Comprehension: Technical Documentation & IT Vocabulary',
            'deadline' => now()->addDays(6),
            'energy_level' => 'ringan',
            'is_completed' => false,
        ]);

        // Contoh Tugas yang Sudah Selesai (agar progress bar langsung terisi)
        $user->tasks()->create([
            'course_id' => $algopro->id,
            'title' => 'Instalasi Compiler & Konfigurasi IDE Pemrograman',
            'deadline' => now()->subDays(1),
            'energy_level' => 'ringan',
            'is_completed' => true,
        ]);

        $user->tasks()->create([
            'course_id' => $sisop->id,
            'title' => 'Resume Sejarah & Arsitektur Kernel Sistem Operasi',
            'deadline' => now()->subHours(5),
            'energy_level' => 'ringan',
            'is_completed' => true,
        ]);
    }
}