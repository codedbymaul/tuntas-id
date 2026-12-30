<?php

use App\Http\Controllers\CalendarExportController;
use App\Http\Controllers\ClassScheduleController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StreakController;
use App\Http\Controllers\SubtaskController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Jadwal Kuliah Mingguan
    Route::get('/schedule', [ClassScheduleController::class, 'index'])->name('schedule.index');
    Route::post('/schedule', [ClassScheduleController::class, 'store'])->name('schedule.store');
    Route::post('/schedule/bulk', [ClassScheduleController::class, 'bulkStore'])->name('schedule.bulk-store');
    Route::delete('/schedule/{schedule}', [ClassScheduleController::class, 'destroy'])->name('schedule.destroy');

    // Streak & Daily Quest
    Route::get('/streak', [StreakController::class, 'index'])->name('streak.index');
    Route::post('/streak/claim', [StreakController::class, 'claim'])->name('streak.claim');
    Route::post('/streak/event', [StreakController::class, 'recordEvent'])->name('streak.event');

    // Ekspor Kalender (.ics)
    Route::get('/calendar/export-ics', [CalendarExportController::class, 'exportAll'])->name('calendar.export');
    Route::get('/tasks/{task}/export-ics', [CalendarExportController::class, 'exportTask'])->name('tasks.export-ics');
    Route::get('/exam-setting/export-ics', [CalendarExportController::class, 'exportExam'])->name('exam.export-ics');

    // Tugas Utama (Tambah, Edit, Centang Selesai, Hapus)
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    // Sub-tugas
    Route::post('/tasks/{task}/subtasks', [SubtaskController::class, 'store'])->name('subtasks.store');
    Route::patch('/subtasks/{subtask}/toggle', [SubtaskController::class, 'toggle'])->name('subtasks.toggle');
    Route::delete('/subtasks/{subtask}', [SubtaskController::class, 'destroy'])->name('subtasks.destroy');

    // Mata Kuliah
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
    Route::post('/courses/bulk', [CourseController::class, 'bulkStore'])->name('courses.bulk-store');
    Route::patch('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

    // Countdown Ujian
    Route::post('/exam-setting', [ExamController::class, 'update'])->name('exam.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';