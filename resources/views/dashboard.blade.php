<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>tuntas.id — Ruang Kerja Tugas Mahasiswa</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='200' y1='124' x2='350' y2='340' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23FFFFFF'/%3E%3Cstop offset='100%25' stop-color='%2393C5FD'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='16' y='16' width='480' height='480' rx='124' fill='%2318181B'/%3E%3Crect x='20' y='20' width='472' height='472' rx='120' stroke='%2327272A' stroke-width='6'/%3E%3Cpath d='M204 124V296C204 334 232 354 268 330L348 268' stroke='url(%23g)' stroke-width='48' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M152 204H276' stroke='%23FFFFFF' stroke-width='48' stroke-linecap='round'/%3E%3Ccircle cx='364' cy='344' r='28' fill='%233B82F6'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }
    </style>

    <script>
        if (localStorage.getItem('tuntas_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="h-full bg-[#F4F5F7] text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50"
      x-data="tuntasApp({{ \Illuminate\Support\Js::from($whatsappText) }})"
      @keydown.window.prevent.ctrl.k="$refs.searchInput.focus()"
      @keydown.window.prevent.meta.k="$refs.searchInput.focus()">

    @php
        $colorMap = [
            'blue'   => ['dot' => 'bg-blue-600',    'bar' => 'bg-blue-600',    'badge' => 'bg-blue-100 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300'],
            'green'  => ['dot' => 'bg-emerald-600', 'bar' => 'bg-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300'],
            'purple' => ['dot' => 'bg-purple-600',  'bar' => 'bg-purple-600',  'badge' => 'bg-purple-100 text-purple-800 dark:bg-purple-950/70 dark:text-purple-300'],
            'amber'  => ['dot' => 'bg-amber-600',   'bar' => 'bg-amber-600',   'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300'],
        ];

        $energyLabel = [
            'ringan' => ['text' => 'Energi Ringan', 'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300'],
            'sedang' => ['text' => 'Energi Sedang', 'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300'],
            'berat'  => ['text' => 'Energi Berat',  'badge' => 'bg-red-100 text-red-800 dark:bg-red-950/70 dark:text-red-300'],
        ];

        $pageTitle = match(true) {
            $filter === 'today'     => 'Hari Ini',
            $filter === 'week'      => 'Minggu Ini',
            $filter === 'panic'     => 'Panic Mode (< 48 Jam)',
            $filter === 'completed' => 'Riwayat Tugas Selesai',
            filled($currentCourseId) => optional($courses->firstWhere('id', (int) $currentCourseId))->name ?? 'Mata Kuliah',
            default => 'Semua Tugas',
        };
    @endphp

    <!-- Toast Notifikasi Salin ke WA -->
    <div x-show="copiedToast" x-transition x-cloak
         class="fixed bottom-5 right-5 z-50 flex items-center gap-2 rounded-xl bg-zinc-900 px-4 py-3 text-sm font-medium text-white shadow-lg dark:bg-zinc-800">
        <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
        <span>Daftar tugas tersalin ke clipboard! Siap paste ke WA.</span>
    </div>

    <!-- Flash Status Banner -->
    @if (session('status'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition
             class="fixed bottom-5 left-5 z-50 flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <!-- Validation Error Banner -->
    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
             class="fixed bottom-5 left-5 z-50 flex items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <div class="flex min-h-screen flex-col lg:flex-row">

        <!-- ==================== 1. LEFT SIDEBAR ==================== -->
        <aside class="w-full shrink-0 border-b border-zinc-200 bg-white px-5 py-5 dark:border-zinc-800 dark:bg-zinc-900 lg:w-64 lg:border-b-0 lg:border-r lg:flex lg:flex-col lg:justify-between">
            <div>
                <!-- Brand Logo -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <svg class="h-7 w-7 shrink-0" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="sidebarMonoGrad" x1="200" y1="124" x2="350" y2="340" gradientUnits="userSpaceOnUse">
                                    <stop offset="0%" stop-color="#FFFFFF" />
                                    <stop offset="100%" stop-color="#93C5FD" />
                                </linearGradient>
                            </defs>
                            <rect x="16" y="16" width="480" height="480" rx="124" fill="#18181B" />
                            <rect x="20" y="20" width="472" height="472" rx="120" stroke="#27272A" stroke-width="6" />
                            <path d="M204 124V296C204 334 232 354 268 330L348 268" stroke="url(#sidebarMonoGrad)" stroke-width="48" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M152 204H276" stroke="#FFFFFF" stroke-width="48" stroke-linecap="round" />
                            <circle cx="364" cy="344" r="28" fill="#3B82F6" />
                        </svg>
                        <span class="text-lg font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
                            tuntas<span class="text-blue-600">.id</span>
                        </span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs font-medium text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200">
                            Keluar
                        </button>
                    </form>
                </div>

                <!-- Command Search Bar -->
                <form method="GET" action="{{ route('dashboard') }}" class="mt-5">
                    <div class="relative">
                        <input x-ref="searchInput" type="text" name="search" value="{{ $search }}"
                               placeholder="Cari tugas..."
                               class="w-full rounded-lg border border-zinc-200 bg-zinc-50 py-2 pl-3 pr-11 text-xs text-zinc-900 placeholder-zinc-400 focus:border-blue-500 focus:bg-white focus:outline-none dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @if($search)
                            <a href="{{ route('dashboard') }}" title="Hapus pencarian"
                               class="absolute right-2 top-1.5 rounded px-1.5 py-0.5 text-[11px] font-bold text-zinc-400 hover:text-zinc-700">
                                ✕
                            </a>
                        @else
                            <kbd class="pointer-events-none absolute right-2 top-1.5 rounded border border-zinc-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-zinc-400 dark:border-zinc-600 dark:bg-zinc-700">
                                Ctrl K
                            </kbd>
                        @endif
                    </div>
                </form>

                <!-- Navigasi Waktu & Arsip -->
                <div class="mt-6">
                    <p class="px-2 text-[10px] font-bold uppercase tracking-wider text-zinc-400">Navigasi</p>
                    <nav class="mt-2 space-y-1">
                        <a href="{{ route('dashboard', ['filter' => 'all']) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $filter === 'all' && !$currentCourseId ? 'bg-blue-50 text-blue-700 font-semibold dark:bg-blue-950/60 dark:text-blue-300' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' }}">
                            <span>Semua Tugas</span>
                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-semibold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $stats['all_active_count'] }}</span>
                        </a>

                        <a href="{{ route('dashboard', ['filter' => 'today']) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $filter === 'today' ? 'bg-blue-50 text-blue-700 font-semibold dark:bg-blue-950/60 dark:text-blue-300' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' }}">
                            <span>Hari Ini</span>
                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-semibold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $stats['today_count'] }}</span>
                        </a>

                        <a href="{{ route('dashboard', ['filter' => 'week']) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $filter === 'week' ? 'bg-blue-50 text-blue-700 font-semibold dark:bg-blue-950/60 dark:text-blue-300' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' }}">
                            <span>Minggu Ini</span>
                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-semibold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $stats['week_count'] }}</span>
                        </a>

                        <a href="{{ route('dashboard', ['filter' => 'completed']) }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium transition {{ $filter === 'completed' ? 'bg-blue-50 text-blue-700 font-semibold dark:bg-blue-950/60 dark:text-blue-300' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800' }}">
                            <span>Selesai</span>
                            <span class="rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-semibold text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">{{ $stats['total_completed'] }}</span>
                        </a>
                    </nav>
                </div>

                <!-- Daftar Mata Kuliah + Tombol Hapus -->
                <div class="mt-6 border-t border-zinc-100 pt-5 dark:border-zinc-800">
                    <p class="px-2 text-[10px] font-bold uppercase tracking-wider text-zinc-400">Mata Kuliah</p>
                    <div class="mt-2.5 space-y-2">
                        @forelse($courses as $course)
                            @php $theme = $colorMap[$course->color_theme] ?? $colorMap['blue']; @endphp
                            <div class="group relative rounded-lg px-2.5 py-2 transition {{ (int) $currentCourseId === $course->id ? 'bg-zinc-100 dark:bg-zinc-800' : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/50' }}">
                                <div class="flex items-center justify-between text-sm">
                                    <a href="{{ route('dashboard', ['course' => $course->id]) }}" class="flex flex-1 items-center gap-2 truncate pr-2">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $theme['dot'] }}"></span>
                                        <span class="truncate font-medium text-zinc-800 dark:text-zinc-200">{{ $course->name }}</span>
                                    </a>

                                    <div class="flex items-center gap-1.5">
                                        <span class="text-xs font-medium text-zinc-400">{{ $course->completed_tasks_count }}/{{ $course->tasks_count }}</span>
                                        <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                              onsubmit="return confirm('Hapus mata kuliah {{ $course->name }}?')"
                                              class="hidden group-hover:inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus mata kuliah"
                                                    class="rounded px-1 text-[11px] font-bold text-zinc-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950">
                                                ✕
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="mt-1.5 h-1 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                                    <div class="h-full rounded-full {{ $theme['bar'] }}" style="width: {{ $course->progress_percentage }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="px-2 text-xs text-zinc-400">Belum ada mata kuliah.</p>
                        @endforelse
                    </div>

                    <button @click="openCourseModal = true" type="button"
                            class="mt-4 w-full rounded-lg border border-dashed border-zinc-300 py-2 text-xs font-medium text-zinc-600 transition hover:border-blue-500 hover:text-blue-600 dark:border-zinc-700 dark:text-zinc-400">
                        + Tambah Mata Kuliah
                    </button>
                </div>
            </div>

            <!-- Theme Switcher Footer -->
            <div class="mt-6 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                <div class="grid grid-cols-2 gap-1.5 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                    <button @click="setTheme('light')" type="button"
                            :class="!darkMode ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-400'"
                            class="rounded-md py-1.5 text-xs font-medium transition">
                        Light
                    </button>
                    <button @click="setTheme('dark')" type="button"
                            :class="darkMode ? 'bg-zinc-700 text-white shadow-sm' : 'text-zinc-500'"
                            class="rounded-md py-1.5 text-xs font-medium transition">
                        Dark
                    </button>
                </div>
            </div>
        </aside>

        <!-- ==================== 2. CENTER WORKSPACE ==================== -->
        <main class="flex-1 px-5 py-6 lg:px-8">
            <!-- Top Header & Action Buttons -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50">{{ $pageTitle }}</h1>
                    <p class="mt-0.5 text-sm text-zinc-500 dark:text-zinc-400">
                        @if($filter === 'completed')
                            Halo, {{ auth()->user()->name }} • {{ $completedTasks->count() }} tugas sudah berhasil dituntaskan
                        @else
                            Halo, {{ auth()->user()->name }} • {{ $activeTasks->count() }} tugas aktif siap dituntaskan
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2.5">
                    <a href="{{ auth()->user()->getWhatsappUrl($whatsappText) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="rounded-lg border border-zinc-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-100 dark:border-zinc-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                        Kirim ke WA ↗
                    </a>

                    <a href="{{ route('dashboard', ['filter' => $filter === 'panic' ? 'all' : 'panic']) }}"
                       class="flex items-center gap-2 rounded-lg border px-3.5 py-2 text-xs font-semibold transition {{ $filter === 'panic' ? 'border-red-600 bg-red-600 text-white' : 'border-red-200 bg-red-50 text-red-600 hover:bg-red-100 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-400' }}">
                        <span class="h-2 w-2 rounded-full {{ $filter === 'panic' ? 'bg-white' : 'bg-red-600 animate-pulse' }}"></span>
                        <span>Panic Mode ({{ $stats['panic_count'] }})</span>
                    </a>
                </div>
            </div>

            <!-- Bento Summary Cards -->
            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
                <!-- Card 1: Circular Progress -->
                <div class="flex items-center gap-4 rounded-2xl border border-zinc-200/80 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    @php
                        $circumference = 138.23;
                        $offset = $circumference - ($circumference * $stats['completion_rate'] / 100);
                    @endphp
                    <div class="relative h-14 w-14 shrink-0">
                        <svg class="h-14 w-14 -rotate-90" viewBox="0 0 56 56">
                            <circle cx="28" cy="28" r="22" stroke-width="5" fill="none" class="stroke-blue-100 dark:stroke-zinc-800"/>
                            <circle cx="28" cy="28" r="22" stroke-width="5" fill="none" stroke-linecap="round"
                                    stroke-dasharray="{{ $circumference }}"
                                    stroke-dashoffset="{{ $offset }}"
                                    class="stroke-blue-600 transition-all duration-500"/>
                        </svg>
                        <span class="absolute inset-0 flex items-center justify-center text-xs font-bold text-zinc-900 dark:text-zinc-100">
                            {{ $stats['completion_rate'] }}%
                        </span>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Progres Semester</p>
                        <p class="mt-0.5 text-lg font-bold text-zinc-900 dark:text-zinc-50">{{ $stats['total_completed'] }} / {{ $stats['total_all'] }} Tugas</p>
                        <p class="text-xs font-medium text-emerald-600">Konsisten nyicil!</p>
                    </div>
                </div>

                <!-- Card 2: Dark Contrast Exam Countdown -->
                <div @click="openExamModal = true"
                     class="cursor-pointer rounded-2xl bg-gradient-to-br from-zinc-900 to-zinc-800 p-4 text-white shadow-sm transition hover:opacity-95 dark:border dark:border-zinc-700">
                    <div class="flex items-center justify-between">
                        <span class="rounded border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-blue-400">
                            Ujian Terdekat
                        </span>
                        <span class="text-[11px] text-zinc-400">Ubah ✎</span>
                    </div>
                    @if($examSetting)
                        <p class="mt-2.5 text-lg font-bold">{{ $examSetting->exam_name }} dalam {{ $examSetting->days_remaining }} Hari</p>
                        <p class="mt-0.5 text-xs text-zinc-400">Target: {{ $examSetting->exam_date->translatedFormat('d M Y') }}</p>
                    @else
                        <p class="mt-2.5 text-base font-bold">Atur Jadwal UTS / UAS</p>
                        <p class="mt-0.5 text-xs text-zinc-400">Klik kartu ini untuk pasang countdown</p>
                    @endif
                </div>

                <!-- Card 3: Filter Level Energi -->
                <div class="rounded-2xl border border-zinc-200/80 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center justify-between">
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Filter Level Energi</p>
                        @if($currentEnergy)
                            <a href="{{ route('dashboard', ['filter' => $filter, 'course' => $currentCourseId, 'sort' => $sort]) }}" class="text-[11px] font-medium text-blue-600">Reset</a>
                        @endif
                    </div>
                    <p class="mt-0.5 text-base font-bold text-zinc-900 dark:text-zinc-50">
                        {{ $currentEnergy ? ucfirst($currentEnergy) : 'Semua Level' }}
                    </p>
                    <div class="mt-2.5 flex flex-wrap gap-1.5">
                        <a href="{{ route('dashboard', ['filter' => $filter, 'course' => $currentCourseId, 'energy' => 'ringan', 'sort' => $sort]) }}"
                           class="rounded-md px-2.5 py-1 text-[11px] font-semibold transition {{ $currentEnergy === 'ringan' ? 'ring-2 ring-emerald-500 ' : '' }}bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300">
                            Ringan
                        </a>
                        <a href="{{ route('dashboard', ['filter' => $filter, 'course' => $currentCourseId, 'energy' => 'sedang', 'sort' => $sort]) }}"
                           class="rounded-md px-2.5 py-1 text-[11px] font-semibold transition {{ $currentEnergy === 'sedang' ? 'ring-2 ring-amber-500 ' : '' }}bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300">
                            Sedang
                        </a>
                        <a href="{{ route('dashboard', ['filter' => $filter, 'course' => $currentCourseId, 'energy' => 'berat', 'sort' => $sort]) }}"
                           class="rounded-md px-2.5 py-1 text-[11px] font-semibold transition {{ $currentEnergy === 'berat' ? 'ring-2 ring-red-500 ' : '' }}bg-red-100 text-red-800 dark:bg-red-950/70 dark:text-red-300">
                            Berat
                        </a>
                    </div>
                </div>
            </div>

            @if($filter === 'completed')
                <!-- ==================== MODE ARSIP TUGAS SELESAI ==================== -->
                <div class="mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">
                            Arsip Tugas Selesai ({{ $completedTasks->count() }})
                        </h2>
                        <span class="text-xs text-zinc-400">Klik kotak centang untuk mengembalikan ke tugas aktif</span>
                    </div>

                    <div class="mt-3 space-y-2.5">
                        @forelse($completedTasks as $task)
                            @php
                                $isSelected = $selectedTask && $selectedTask->id === $task->id;
                                $courseTheme = $task->course ? ($colorMap[$task->course->color_theme] ?? $colorMap['blue']) : null;
                            @endphp
                            <div class="flex items-start gap-3.5 rounded-xl border p-4 transition {{ $isSelected ? 'border-blue-600 bg-blue-50/30 shadow-sm dark:border-blue-500 dark:bg-blue-950/20' : 'border-zinc-200/80 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900' }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Kembalikan ke tugas aktif"
                                            class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-600 text-white transition hover:bg-blue-700">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>

                                <a href="{{ route('dashboard', array_merge(request()->only(['filter', 'course', 'energy', 'search', 'sort']), ['selected' => $task->id])) }}"
                                   class="flex-1">
                                    <p class="text-sm font-semibold text-zinc-500 line-through dark:text-zinc-400">{{ $task->title }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                        @if($task->course)
                                            <span class="rounded-md px-2 py-0.5 font-semibold opacity-80 {{ $courseTheme['badge'] }}">
                                                {{ $task->course->name }}
                                            </span>
                                        @endif

                                        <span class="rounded-md bg-emerald-50 px-2 py-0.5 font-medium text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300">
                                            ✓ Selesai {{ $task->updated_at->diffForHumans() }}
                                        </span>

                                        @if($task->notes || $task->reference_link)
                                            <span class="text-zinc-400">• Ada catatan</span>
                                        @endif

                                        <span class="text-zinc-400">• {{ $energyLabel[$task->energy_level]['text'] ?? '' }}</span>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-zinc-200 bg-white py-10 text-center dark:border-zinc-800 dark:bg-zinc-900">
                                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">Belum ada riwayat tugas yang selesai.</p>
                                <p class="mt-1 text-xs text-zinc-400">Centang tugas yang sudah beres untuk menyimpannya ke arsip ini.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            @else
                <!-- Elevated Quick-Add Task Bar -->
                <form method="POST" action="{{ route('tasks.store') }}"
                      class="mt-6 rounded-2xl border border-zinc-200 bg-white p-3 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    @csrf
                    <div class="flex flex-col gap-3 md:flex-row md:items-center">
                        <input type="text" name="title" required
                               placeholder="+ Ketik tugas baru, lalu tekan Enter..."
                               class="flex-1 border-0 bg-transparent px-2 py-1.5 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:ring-0 dark:text-zinc-50">

                        <div class="flex flex-wrap items-center gap-2">
                            <select name="course_id"
                                    class="rounded-lg border-0 bg-zinc-100 py-1.5 pl-2.5 pr-7 text-xs font-medium text-zinc-700 focus:ring-2 focus:ring-blue-500 dark:bg-zinc-800 dark:text-zinc-300">
                                <option value="">Tanpa Matkul</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ (int) $currentCourseId === $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="datetime-local" name="deadline"
                                   class="rounded-lg border-0 bg-zinc-100 px-2.5 py-1.5 text-xs font-medium text-zinc-700 focus:ring-2 focus:ring-blue-500 dark:bg-zinc-800 dark:text-zinc-300">

                            <select name="energy_level"
                                    class="rounded-lg border-0 bg-zinc-100 py-1.5 pl-2.5 pr-7 text-xs font-medium text-zinc-700 focus:ring-2 focus:ring-blue-500 dark:bg-zinc-800 dark:text-zinc-300">
                                <option value="ringan">Ringan</option>
                                <option value="sedang" selected>Sedang</option>
                                <option value="berat">Berat</option>
                            </select>

                            <button type="submit"
                                    class="rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-semibold text-white transition hover:bg-blue-700">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Daftar Tugas Aktif + Sort Control -->
                <div class="mt-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-sm font-semibold text-zinc-800 dark:text-zinc-200">
                            Daftar Tugas Aktif ({{ $activeTasks->count() }})
                        </h2>

                        <div class="flex items-center gap-2 text-xs text-zinc-500">
                            <span>Urutkan:</span>
                            <a href="{{ route('dashboard', array_merge(request()->query(), ['sort' => 'deadline'])) }}"
                               class="font-medium {{ $sort === 'deadline' ? 'text-blue-600 underline' : 'hover:text-zinc-800 dark:hover:text-zinc-200' }}">
                                Deadline
                            </a>
                            <span>•</span>
                            <a href="{{ route('dashboard', array_merge(request()->query(), ['sort' => 'latest'])) }}"
                               class="font-medium {{ $sort === 'latest' ? 'text-blue-600 underline' : 'hover:text-zinc-800 dark:hover:text-zinc-200' }}">
                                Terbaru
                            </a>
                        </div>
                    </div>

                    <div class="mt-3 space-y-2.5">
                        @forelse($activeTasks as $task)
                            @php
                                $isSelected = $selectedTask && $selectedTask->id === $task->id;
                                $courseTheme = $task->course ? ($colorMap[$task->course->color_theme] ?? $colorMap['blue']) : null;
                                $isOverdue = $task->deadline && $task->deadline->isPast();
                                $subDone = $task->subtasks->where('is_completed', true)->count();
                                $subTotal = $task->subtasks->count();
                            @endphp
                            <div class="flex items-start gap-3.5 rounded-xl border p-4 transition {{ $isSelected ? 'border-blue-600 bg-blue-50/30 shadow-sm dark:border-blue-500 dark:bg-blue-950/20' : 'border-zinc-200/80 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900' }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Tandai selesai"
                                            class="flex h-5 w-5 items-center justify-center rounded-md border-2 border-zinc-300 transition hover:border-blue-600 dark:border-zinc-600">
                                    </button>
                                </form>

                                <a href="{{ route('dashboard', array_merge(request()->only(['filter', 'course', 'energy', 'search', 'sort']), ['selected' => $task->id])) }}"
                                   class="flex-1">
                                    <p class="text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $task->title }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-2 text-xs">
                                        @if($task->course)
                                            <span class="rounded-md px-2 py-0.5 font-semibold {{ $courseTheme['badge'] }}">
                                                {{ $task->course->name }}
                                            </span>
                                        @endif

                                        @if($task->deadline)
                                            <span class="rounded-md px-2 py-0.5 font-medium {{ $isOverdue ? 'bg-red-100 text-red-700 dark:bg-red-950/70 dark:text-red-300' : 'text-zinc-500 dark:text-zinc-400' }}">
                                                {{ $task->deadline->translatedFormat('d M, H:i') }}
                                            </span>
                                        @endif

                                        @if($subTotal > 0)
                                            <span class="text-zinc-500 dark:text-zinc-400">• {{ $subDone }}/{{ $subTotal }} Sub-tugas</span>
                                        @endif

                                        @if($task->notes || $task->reference_link)
                                            <span class="text-blue-600 dark:text-blue-400">• Catatan</span>
                                        @endif

                                        <span class="text-zinc-400">• {{ $energyLabel[$task->energy_level]['text'] ?? '' }}</span>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <div class="rounded-2xl border border-dashed border-zinc-200 bg-white py-10 text-center dark:border-zinc-800 dark:bg-zinc-900">
                                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">Semua tugas di kategori ini sudah tuntas!</p>
                                <p class="mt-1 text-xs text-zinc-400">Tambahkan tugas baru di atas atau nikmati waktu istirahatmu.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Ringkasan Tugas Selesai (Maks. 5 Terbaru) -->
                @if($completedTasks->isNotEmpty())
                    <div class="mt-8">
                        <div class="flex items-center justify-between">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-400">
                                Baru Saja Selesai ({{ $completedTasks->count() }})
                            </h2>
                            <a href="{{ route('dashboard', ['filter' => 'completed']) }}"
                               class="text-xs font-medium text-blue-600 hover:underline dark:text-blue-400">
                                Lihat semua arsip ({{ $stats['total_completed'] }}) →
                            </a>
                        </div>
                        <div class="mt-2.5 space-y-2">
                            @foreach($completedTasks->take(5) as $task)
                                <div class="flex items-center justify-between rounded-xl border border-zinc-200/60 bg-zinc-50/80 px-4 py-3 dark:border-zinc-800/80 dark:bg-zinc-900/50">
                                    <div class="flex items-center gap-3">
                                        <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Kembalikan ke aktif" class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-600 text-white">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                        <a href="{{ route('dashboard', array_merge(request()->only(['filter', 'course', 'energy', 'search', 'sort']), ['selected' => $task->id])) }}"
                                           class="text-sm text-zinc-400 line-through">
                                            {{ $task->title }}
                                        </a>
                                    </div>
                                    @if($task->course)
                                        <span class="text-xs text-zinc-400">{{ $task->course->name }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </main>

        <!-- ==================== 3. RIGHT INSPECTOR & POMODORO ==================== -->
        <aside class="w-full shrink-0 border-t border-zinc-200 bg-white px-6 py-6 dark:border-zinc-800 dark:bg-zinc-900 lg:w-96 lg:border-l lg:border-t-0 lg:flex lg:flex-col lg:justify-between">
            <div>
                @if($selectedTask)
                    <div x-data="{ editingTask: false }">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-zinc-400">Detail Tugas</span>
                            <div class="flex items-center gap-2">
                                <button @click="editingTask = !editingTask" type="button"
                                        class="rounded-md border border-zinc-200 px-2.5 py-0.5 text-[11px] font-semibold text-zinc-600 hover:bg-zinc-50 dark:border-zinc-700 dark:text-zinc-300"
                                        x-text="editingTask ? 'Batal Edit' : 'Edit ✎'">
                                </button>
                                <span class="rounded-md bg-blue-50 px-2 py-0.5 text-[11px] font-semibold text-blue-600 dark:bg-blue-950/60 dark:text-blue-300">
                                    {{ $selectedTask->is_completed ? 'Selesai' : 'Aktif' }}
                                </span>
                            </div>
                        </div>

                        <!-- MODE TAMPIL DETAIL -->
                        <div x-show="!editingTask">
                            <h2 class="mt-3 text-lg font-bold leading-snug text-zinc-900 dark:text-zinc-50">
                                {{ $selectedTask->title }}
                            </h2>

                            <div class="mt-4 space-y-3 border-y border-zinc-100 py-4 text-xs dark:border-zinc-800">
                                <div class="flex items-center justify-between">
                                    <span class="text-zinc-500">Mata Kuliah</span>
                                    <span class="font-semibold text-zinc-800 dark:text-zinc-200">{{ $selectedTask->course->name ?? 'Umum' }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-zinc-500">Tenggat Waktu</span>
                                    <span class="font-semibold {{ $selectedTask->deadline && $selectedTask->deadline->isPast() ? 'text-red-600' : 'text-zinc-800 dark:text-zinc-200' }}">
                                        {{ $selectedTask->deadline ? $selectedTask->deadline->translatedFormat('d M Y, H:i') : 'Tidak diatur' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-zinc-500">Level Energi</span>
                                    <span class="rounded px-2 py-0.5 font-semibold {{ $energyLabel[$selectedTask->energy_level]['badge'] ?? '' }}">
                                        {{ ucfirst($selectedTask->energy_level) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Catatan & Link Referensi (Adaptif Light & Dark Mode) -->
                            <div class="mt-4 border-b border-zinc-100 pb-4 dark:border-zinc-800">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-semibold text-zinc-800 dark:text-zinc-200">Catatan & Link</span>
                                    @if(!$selectedTask->notes && !$selectedTask->reference_link)
                                        <button @click="editingTask = true" type="button"
                                                class="text-[11px] font-medium text-blue-600 hover:underline dark:text-blue-400">
                                            + Tambah
                                        </button>
                                    @endif
                                </div>

                                @if($selectedTask->reference_link)
                                    <a href="{{ $selectedTask->reference_link }}" target="_blank" rel="noopener noreferrer"
                                       class="mt-2.5 flex items-center justify-between rounded-lg border border-blue-200 bg-blue-50/70 px-3 py-2 text-xs font-medium text-blue-700 transition hover:bg-blue-100 dark:border-blue-900/60 dark:bg-blue-950/40 dark:text-blue-300">
                                        <span class="truncate pr-2">🔗 {{ parse_url($selectedTask->reference_link, PHP_URL_HOST) ?? 'Buka Link Referensi' }}</span>
                                        <span class="shrink-0 text-[11px] font-bold">Buka ↗</span>
                                    </a>
                                @endif

                                @if($selectedTask->notes)
                                    <div style="white-space: pre-line;" class="mt-2.5 rounded-lg border border-zinc-200 bg-zinc-50 p-3 text-xs leading-relaxed text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">{{ $selectedTask->notes }}</div>
                                @elseif(!$selectedTask->reference_link)
                                    <p class="mt-1.5 text-[11px] text-zinc-400">
                                        Belum ada catatan instruksi atau link Drive/materi.
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- MODE EDIT TUGAS -->
                        <form x-show="editingTask" x-cloak method="POST" action="{{ route('tasks.update', $selectedTask) }}"
                              class="mt-3 space-y-3 border-b border-zinc-100 pb-4 dark:border-zinc-800">
                            @csrf
                            @method('PATCH')
                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Judul Tugas</label>
                                <input type="text" name="title" required value="{{ $selectedTask->title }}"
                                       class="mt-1 w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Mata Kuliah</label>
                                <select name="course_id" class="mt-1 w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                                    <option value="">Tanpa Matkul</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->id }}" {{ $selectedTask->course_id === $course->id ? 'selected' : '' }}>
                                            {{ $course->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Deadline</label>
                                <input type="datetime-local" name="deadline"
                                       value="{{ $selectedTask->deadline?->format('Y-m-d\TH:i') }}"
                                       class="mt-1 w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Level Energi</label>
                                <select name="energy_level" class="mt-1 w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                                    <option value="ringan" {{ $selectedTask->energy_level === 'ringan' ? 'selected' : '' }}>Ringan</option>
                                    <option value="sedang" {{ $selectedTask->energy_level === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="berat" {{ $selectedTask->energy_level === 'berat' ? 'selected' : '' }}>Berat</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Link Referensi (Drive / Classroom / Repo)</label>
                                <input type="url" name="reference_link" value="{{ $selectedTask->reference_link }}"
                                       placeholder="https://drive.google.com/..."
                                       class="mt-1 w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Catatan / Instruksi Tugas</label>
                                <textarea name="notes" rows="3" placeholder="Tulis ketentuan format file, anggota kelompok, atau poin penting..."
                                          class="mt-1 w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">{{ $selectedTask->notes }}</textarea>
                            </div>

                            <button type="submit" class="w-full rounded-lg bg-blue-600 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    <!-- Subtasks Checklist + Tombol Hapus -->
                    <div class="mt-5">
                        <p class="text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                            Sub-tugas ({{ $selectedTask->subtasks->where('is_completed', true)->count() }}/{{ $selectedTask->subtasks->count() }})
                        </p>

                        <div class="mt-3 space-y-2">
                            @foreach($selectedTask->subtasks as $sub)
                                <div class="group flex items-center justify-between gap-2 text-xs">
                                    <form method="POST" action="{{ route('subtasks.toggle', $sub) }}" class="flex items-center gap-2.5">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="flex h-4 w-4 shrink-0 items-center justify-center rounded border {{ $sub->is_completed ? 'border-blue-600 bg-blue-600 text-white' : 'border-zinc-300 dark:border-zinc-600' }}">
                                            @if($sub->is_completed)
                                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            @endif
                                        </button>
                                        <span class="{{ $sub->is_completed ? 'text-zinc-400 line-through' : 'text-zinc-700 dark:text-zinc-300' }}">
                                            {{ $sub->title }}
                                        </span>
                                    </form>

                                    <form method="POST" action="{{ route('subtasks.destroy', $sub) }}" class="hidden group-hover:inline-flex">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus langkah" class="text-[11px] font-bold text-zinc-400 hover:text-red-600">
                                            ✕
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('subtasks.store', $selectedTask) }}" class="mt-3 flex gap-2">
                            @csrf
                            <input type="text" name="title" required placeholder="+ Tambah langkah kecil..."
                                   class="flex-1 rounded-lg border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 focus:border-blue-500 focus:bg-white focus:outline-none dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            <button type="submit" class="rounded-lg bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white dark:bg-zinc-700">
                                +
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-zinc-200 p-6 text-center text-xs text-zinc-400 dark:border-zinc-800">
                        Pilih salah satu tugas di tengah untuk melihat detail dan sub-tugasnya.
                    </div>
                @endif

                <!-- Pomodoro Focus Timer Widget -->
                <div class="mt-6 rounded-2xl border border-zinc-200/80 bg-[#F8F9FA] p-5 text-center dark:border-zinc-800 dark:bg-zinc-950/60">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-zinc-400">Focus Timer • 25 Menit</p>
                    <p class="font-mono-num mt-3 text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50" x-text="formattedTime">
                        25:00
                    </p>
                    <p class="mt-1.5 truncate text-xs text-zinc-500">
                        {{ $selectedTask ? 'Fokus: ' . $selectedTask->title : 'Siap mulai sesi belajar' }}
                    </p>

                    <div class="mt-4 flex gap-2">
                        <button @click="toggleTimer()" type="button"
                                class="flex-1 rounded-xl bg-zinc-900 py-2.5 text-xs font-semibold text-white transition hover:bg-zinc-800 dark:bg-blue-600 dark:hover:bg-blue-700"
                                x-text="timerRunning ? 'Jeda Fokus' : 'Mulai Fokus'">
                        </button>
                        <button @click="resetTimer()" type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-xs font-medium text-zinc-600 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Hapus Tugas Terpilih -->
            @if($selectedTask)
                <form method="POST" action="{{ route('tasks.destroy', $selectedTask) }}"
                      onsubmit="return confirm('Yakin ingin menghapus tugas ini?')" class="mt-6 text-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-xs font-medium text-red-600 hover:underline">
                        Hapus Tugas Ini
                    </button>
                </form>
            @endif
        </aside>
    </div>

    <!-- MODAL TAMBAH MATA KULIAH -->
    <div x-show="openCourseModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.away="openCourseModal = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl dark:bg-zinc-900">
            <h3 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Tambah Mata Kuliah</h3>
            <form method="POST" action="{{ route('courses.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Nama Mata Kuliah / Mapel</label>
                    <input type="text" name="name" required placeholder="Contoh: Pemrograman Web"
                           class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Warna Label</label>
                    <select name="color_theme" class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        <option value="blue">Biru Pastel</option>
                        <option value="green">Hijau Sage</option>
                        <option value="purple">Ungu Lavender</option>
                        <option value="amber">Kuning Hangat</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openCourseModal = false" type="button" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-500">Batal</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL ATUR COUNTDOWN UJIAN -->
    <div x-show="openExamModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
        <div @click.away="openExamModal = false" class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl dark:bg-zinc-900">
            <h3 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Atur Countdown Ujian</h3>
            <form method="POST" action="{{ route('exam.update') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Nama Ujian</label>
                    <input type="text" name="exam_name" required value="{{ $examSetting->exam_name ?? 'UTS' }}"
                           class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                </div>
                <div>
                    <label class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Tanggal Mulai Ujian</label>
                    <input type="date" name="exam_date" required value="{{ $examSetting?->exam_date?->toDateString() }}"
                           class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openExamModal = false" type="button" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-500">Batal</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function tuntasApp(waText) {
            return {
                darkMode: localStorage.getItem('tuntas_theme') === 'dark',
                openCourseModal: false,
                openExamModal: false,
                copiedToast: false,
                secondsLeft: 25 * 60,
                timerRunning: false,
                timerInterval: null,

                setTheme(mode) {
                    this.darkMode = (mode === 'dark');
                    localStorage.setItem('tuntas_theme', mode);
                    document.documentElement.classList.toggle('dark', this.darkMode);
                },

                copyToWhatsApp() {
                    navigator.clipboard.writeText(waText).then(() => {
                        this.copiedToast = true;
                        setTimeout(() => this.copiedToast = false, 3000);
                    });
                },

                get formattedTime() {
                    const mins = String(Math.floor(this.secondsLeft / 60)).padStart(2, '0');
                    const secs = String(this.secondsLeft % 60).padStart(2, '0');
                    return `${mins}:${secs}`;
                },

                toggleTimer() {
                    if (this.timerRunning) {
                        clearInterval(this.timerInterval);
                        this.timerRunning = false;
                        return;
                    }
                    this.timerRunning = true;
                    this.timerInterval = setInterval(() => {
                        if (this.secondsLeft > 0) {
                            this.secondsLeft--;
                        } else {
                            clearInterval(this.timerInterval);
                            this.timerRunning = false;
                            alert('Waktu fokus 25 menit selesai! Waktunya istirahat 5 menit.');
                        }
                    }, 1000);
                },

                resetTimer() {
                    clearInterval(this.timerInterval);
                    this.timerRunning = false;
                    this.secondsLeft = 25 * 60;
                }
            }
        }
    </script>
</body>
</html>