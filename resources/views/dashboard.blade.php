<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>tuntas.id - Ruang Kerja Tugas Mahasiswa</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='200' y1='124' x2='350' y2='340' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23FFFFFF'/%3E%3Cstop offset='100%25' stop-color='%2393C5FD'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='16' y='16' width='480' height='480' rx='124' fill='%2318181B'/%3E%3Crect x='20' y='20' width='472' height='472' rx='120' stroke='%2327272A' stroke-width='6'/%3E%3Cpath d='M204 124V296C204 334 232 354 268 330L348 268' stroke='url(%23g)' stroke-width='48' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M152 204H276' stroke='%23FFFFFF' stroke-width='48' stroke-linecap='round'/%3E%3Ccircle cx='364' cy='344' r='28' fill='%233B82F6'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }

        /* Drawer mobile dikontrol CSS murni agar selalu tertutup saat pertama dibuka di HP */
        @media (max-width: 1023px) {
            #mobile-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                right: 0;
                z-index: 60;
                width: 18rem;
                max-width: 85vw;
                overflow-y: auto;
                -webkit-overflow-scrolling: touch;
                transform: translateX(100%);
                visibility: hidden;
                pointer-events: none;
                transition: transform 0.22s ease-out, visibility 0.22s ease-out;
            }
            #mobile-sidebar.is-open {
                transform: translateX(0);
                visibility: visible;
                pointer-events: auto;
                box-shadow: -8px 0 30px rgba(0, 0, 0, 0.25);
            }
            #mobile-backdrop {
                position: fixed;
                inset: 0;
                z-index: 50;
                background: rgba(0, 0, 0, 0.5);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity 0.22s ease-out, visibility 0.22s ease-out;
            }
            #mobile-backdrop.is-open {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }
        }

        @media (min-width: 1024px) {
            #mobile-backdrop {
                display: none !important;
            }
        }

        /* Modal Edit Mata Kuliah */
        #edit-course-modal {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }
        #edit-course-modal.is-open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }
    </style>

    <script>
        try {
            if (localStorage.getItem('tuntas_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>
</head>
<body class="h-full overflow-x-clip bg-[#F4F5F7] text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50"
      x-data="tuntasApp()"
      @keydown.window.prevent.ctrl.k="openSearch()"
      @keydown.window.prevent.meta.k="openSearch()"
      @keydown.window.escape="window.tuntasCloseMenu && window.tuntasCloseMenu(); window.tuntasCloseEditCourse && window.tuntasCloseEditCourse(); openCourseModal = false; openExamModal = false">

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

    <!-- Toast Notifikasi Pomodoro Selesai -->
    <div x-show="timerToast" x-transition x-cloak
         class="fixed bottom-5 right-5 z-[70] flex max-w-[calc(100vw-2.5rem)] items-center gap-3 rounded-xl bg-zinc-900 px-4 py-3 text-xs font-medium text-white shadow-lg dark:border dark:border-zinc-700 dark:bg-zinc-800">
        <span class="h-2 w-2 shrink-0 rounded-full bg-blue-400"></span>
        <span class="leading-snug" x-text="timerToast"></span>
        <button @click="closeTimerToast()" type="button" class="shrink-0 text-zinc-400 hover:text-white" aria-label="Tutup notifikasi">✕</button>
    </div>

    <!-- Flash Status Banner -->
    @if (session('status'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition
             class="pointer-events-none fixed bottom-5 left-5 z-[70] flex max-w-[calc(100vw-2.5rem)] items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg">
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <!-- Validation Error Banner -->
    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)" x-transition
             class="pointer-events-none fixed bottom-5 left-5 z-[70] flex max-w-[calc(100vw-2.5rem)] items-center gap-2 rounded-xl bg-red-600 px-4 py-2.5 text-xs font-semibold text-white shadow-lg">
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <!-- ==================== MOBILE TOP HEADER (< lg) ==================== -->
    <header class="sticky top-0 z-30 flex items-center justify-between border-b border-zinc-200 bg-white/95 px-4 py-3 backdrop-blur-sm dark:border-zinc-800 dark:bg-zinc-900/95 lg:hidden">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
            <svg width="28" height="28" class="h-7 w-7 shrink-0" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="mobileMonoGrad" x1="200" y1="124" x2="350" y2="340" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF" />
                        <stop offset="100%" stop-color="#93C5FD" />
                    </linearGradient>
                </defs>
                <rect x="16" y="16" width="480" height="480" rx="124" fill="#18181B" />
                <rect x="20" y="20" width="472" height="472" rx="120" stroke="#27272A" stroke-width="6" />
                <path d="M204 124V296C204 334 232 354 268 330L348 268" stroke="url(#mobileMonoGrad)" stroke-width="48" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M152 204H276" stroke="#FFFFFF" stroke-width="48" stroke-linecap="round" />
                <circle cx="364" cy="344" r="28" fill="#3B82F6" />
            </svg>
            <span class="text-base font-bold tracking-tight text-zinc-900 dark:text-zinc-50">
                tuntas<span class="text-blue-600">.id</span>
            </span>
        </a>

        <div class="flex items-center gap-2">
            <button type="button" onclick="tuntasToggleTheme()"
                    aria-label="Ganti tema Light atau Dark"
                    class="flex h-9 w-9 cursor-pointer touch-manipulation items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                <!-- Bulan (tampil saat Light Mode) -->
                <svg width="18" height="18" class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                </svg>
                <!-- Matahari (tampil saat Dark Mode) -->
                <svg width="18" height="18" class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                </svg>
            </button>

            <button id="mobile-menu-btn" type="button" onclick="tuntasOpenMenu()"
                    aria-label="Buka menu navigasi"
                    aria-controls="mobile-sidebar"
                    aria-expanded="false"
                    class="flex h-9 w-9 cursor-pointer touch-manipulation items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-700 transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                <svg width="20" height="20" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </header>

    <!-- Backdrop Gelap Menu Mobile -->
    <div id="mobile-backdrop" onclick="tuntasCloseMenu()" class="lg:hidden"></div>

    <div class="flex min-h-screen flex-col lg:flex-row">

        <!-- ==================== 1. LEFT SIDEBAR (DESKTOP) / RIGHT DRAWER (MOBILE) ==================== -->
        <aside id="mobile-sidebar"
               class="flex flex-col justify-between border-l border-zinc-200 bg-white px-5 py-5 dark:border-zinc-800 dark:bg-zinc-900 lg:static lg:z-auto lg:w-64 lg:shrink-0 lg:border-l-0 lg:border-r">
            <div>
                <!-- Brand Logo + Logout / Close Mobile -->
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <svg width="28" height="28" class="h-7 w-7 shrink-0" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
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

                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-1.5 py-1 text-xs font-medium text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200">
                                Keluar
                            </button>
                        </form>

                        <button type="button" onclick="tuntasCloseMenu()"
                                aria-label="Tutup menu"
                                class="flex h-9 w-9 cursor-pointer touch-manipulation items-center justify-center rounded-lg border border-zinc-200 text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:border-zinc-700 dark:text-zinc-300 dark:hover:bg-zinc-800 lg:hidden">
                            <svg width="18" height="18" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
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
                            <kbd class="pointer-events-none absolute right-2 top-1.5 hidden rounded border border-zinc-200 bg-white px-1.5 py-0.5 text-[10px] font-semibold text-zinc-400 dark:border-zinc-600 dark:bg-zinc-700 lg:inline-block">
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

                        <a href="{{ route('schedule.index') }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-zinc-600 transition hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800">
                            <span>Jadwal Kuliah</span>
                            <span class="text-xs text-zinc-400">→</span>
                        </a>

                        <a href="{{ route('streak.index') }}"
                           class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-zinc-600 transition hover:bg-zinc-100 dark:text-zinc-400 dark:hover:bg-zinc-800">
                            <span>Streak & Quest</span>
                            <span class="rounded bg-amber-100 px-1.5 py-0.5 text-[10px] font-bold text-amber-800 dark:bg-amber-950/70 dark:text-amber-300">XP</span>
                        </a>
                    </nav>
                </div>

                <!-- Daftar Mata Kuliah + Tombol Edit & Hapus (Ramah Sentuhan HP) -->
                <div class="mt-6 border-t border-zinc-100 pt-5 dark:border-zinc-800">
                    <p class="px-2 text-[10px] font-bold uppercase tracking-wider text-zinc-400">Mata Kuliah</p>
                    <div class="mt-2.5 space-y-2">
                        @forelse($courses as $course)
                            @php $theme = $colorMap[$course->color_theme] ?? $colorMap['blue']; @endphp
                            <div class="group relative rounded-lg px-2.5 py-2 transition {{ (int) $currentCourseId === $course->id ? 'bg-zinc-100 dark:bg-zinc-800' : 'hover:bg-zinc-50 dark:hover:bg-zinc-800/50' }}">
                                <div class="flex items-center justify-between text-sm">
                                    <a href="{{ route('dashboard', ['course' => $course->id]) }}" class="flex min-w-0 flex-1 items-center gap-2 pr-2">
                                        <span class="h-2.5 w-2.5 shrink-0 rounded-full {{ $theme['dot'] }}"></span>
                                        <span class="truncate font-medium text-zinc-800 dark:text-zinc-200">{{ $course->name }}</span>
                                    </a>

                                    <div class="flex shrink-0 items-center gap-1">
                                        <span class="mr-0.5 text-xs font-medium text-zinc-400">{{ $course->completed_tasks_count }}/{{ $course->tasks_count }}</span>
                                        <button type="button"
                                                title="Edit mata kuliah"
                                                aria-label="Edit mata kuliah {{ $course->name }}"
                                                data-url="{{ route('courses.update', $course) }}"
                                                data-name="{{ $course->name }}"
                                                data-theme="{{ $course->color_theme }}"
                                                onclick="tuntasOpenEditCourse(this)"
                                                class="inline-flex cursor-pointer touch-manipulation rounded px-1 text-[11px] font-bold text-zinc-400 transition hover:bg-blue-50 hover:text-blue-600 dark:hover:bg-blue-950 lg:opacity-0 lg:group-hover:opacity-100 lg:group-focus-within:opacity-100">
                                            ✎
                                        </button>
                                        <form method="POST" action="{{ route('courses.destroy', $course) }}"
                                              data-name="{{ $course->name }}"
                                              onsubmit="return confirm('Hapus mata kuliah ' + this.dataset.name + '?')"
                                              class="inline-flex lg:opacity-0 lg:transition-opacity lg:group-hover:opacity-100 lg:group-focus-within:opacity-100">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus mata kuliah"
                                                    class="cursor-pointer touch-manipulation rounded px-1 text-[11px] font-bold text-zinc-400 hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950">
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

                    <button type="button" onclick="tuntasCloseMenu()" @click="openCourseModal = true"
                            class="mt-4 w-full cursor-pointer touch-manipulation rounded-lg border border-dashed border-zinc-300 py-2 text-xs font-medium text-zinc-600 transition hover:border-blue-500 hover:text-blue-600 dark:border-zinc-700 dark:text-zinc-400">
                        + Tambah Mata Kuliah
                    </button>
                </div>
            </div>

            <!-- Link Pengaturan Profil -->
            <div class="mt-6 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center justify-between gap-2 rounded-xl border border-zinc-200/80 bg-zinc-50 px-3 py-2.5 text-xs transition hover:border-blue-300 hover:bg-blue-50/50 dark:border-zinc-800 dark:bg-zinc-800/60 dark:hover:border-blue-800">
                    <div class="min-w-0">
                        <p class="truncate font-semibold text-zinc-900 dark:text-zinc-100">{{ auth()->user()->name }}</p>
                        <p class="truncate text-[11px] text-zinc-500 dark:text-zinc-400">Pengaturan Profil</p>
                    </div>
                    <svg width="14" height="14" class="h-3.5 w-3.5 shrink-0 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            <!-- Theme Switcher Footer (Pure JS + Tailwind dark:) -->
            <div class="mt-3">
                <div class="grid grid-cols-2 gap-1.5 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                    <button type="button" onclick="tuntasSetTheme('light')"
                            class="cursor-pointer touch-manipulation rounded-md bg-white py-2 text-xs font-medium text-zinc-900 shadow-sm transition dark:bg-transparent dark:text-zinc-400 dark:shadow-none lg:py-1.5">
                        Light
                    </button>
                    <button type="button" onclick="tuntasSetTheme('dark')"
                            class="cursor-pointer touch-manipulation rounded-md bg-transparent py-2 text-xs font-medium text-zinc-500 transition dark:bg-zinc-700 dark:text-white dark:shadow-sm lg:py-1.5">
                        Dark
                    </button>
                </div>
            </div>
        </aside>

        <!-- ==================== 2. CENTER WORKSPACE (TAMPIL PERTAMA DI HP) ==================== -->
        <main class="min-w-0 flex-1 px-4 py-5 sm:px-6 lg:px-8 lg:py-6">
            <!-- Top Header & Action Buttons -->
            <div class="flex flex-wrap items-center justify-between gap-3 sm:gap-4">
                <div class="min-w-0">
                    <h1 class="break-words text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 sm:text-2xl">{{ $pageTitle }}</h1>
                    <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm">
                        @if($filter === 'completed')
                            Halo, {{ auth()->user()->name }} • {{ $completedTasks->count() }} tugas sudah berhasil dituntaskan
                        @else
                            Halo, {{ auth()->user()->name }} • {{ $activeTasks->count() }} tugas aktif siap dituntaskan
                        @endif
                    </p>
                    @if(auth()->user()->institution || auth()->user()->major)
                        <p class="mt-0.5 text-[11px] font-medium text-zinc-400">
                            {{ collect([auth()->user()->institution, auth()->user()->major])->filter()->implode(' • ') }}
                        </p>
                    @endif
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('streak.index') }}"
                       class="whitespace-nowrap rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 shadow-sm transition hover:bg-amber-100 dark:border-amber-900/60 dark:bg-amber-950/60 dark:text-amber-300 sm:px-3.5">
                        Streak & Quest →
                    </a>

                    <a href="{{ route('calendar.export') }}"
                       class="whitespace-nowrap rounded-lg border border-zinc-200 bg-white px-3 py-2 text-xs font-semibold text-zinc-700 shadow-sm transition hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700 sm:px-3.5">
                        Ekspor .ics ↓
                    </a>

                    <a href="{{ auth()->user()->getWhatsappUrl($whatsappText) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="whitespace-nowrap rounded-lg border border-zinc-200 bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-100 dark:border-zinc-700 dark:bg-emerald-950/60 dark:text-emerald-300 sm:px-3.5">
                        Kirim ke WA ↗
                    </a>

                    <a href="{{ route('dashboard', ['filter' => $filter === 'panic' ? 'all' : 'panic']) }}"
                       class="flex items-center gap-2 whitespace-nowrap rounded-lg border px-3 py-2 text-xs font-semibold transition sm:px-3.5 {{ $filter === 'panic' ? 'border-red-600 bg-red-600 text-white' : 'border-red-200 bg-red-50 text-red-600 hover:bg-red-100 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-400' }}">
                        <span class="h-2 w-2 rounded-full {{ $filter === 'panic' ? 'bg-white' : 'bg-red-600 animate-pulse' }}"></span>
                        <span>Panic Mode ({{ $stats['panic_count'] }})</span>
                    </a>
                </div>
            </div>

            <!-- Bento Summary Cards -->
            <div class="mt-5 grid grid-cols-1 gap-3 sm:mt-6 sm:gap-4 md:grid-cols-3">
                <!-- Card 1: Circular Progress -->
                <div class="flex min-w-0 items-center gap-4 rounded-2xl border border-zinc-200/80 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    @php
                        $circumference = 138.23;
                        $offset = $circumference - ($circumference * $stats['completion_rate'] / 100);
                    @endphp
                    <div class="relative h-14 w-14 shrink-0">
                        <svg width="56" height="56" class="h-14 w-14 -rotate-90" viewBox="0 0 56 56">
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
                    <div class="min-w-0">
                        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">Progres Semester</p>
                        <p class="mt-0.5 text-lg font-bold text-zinc-900 dark:text-zinc-50">{{ $stats['total_completed'] }} / {{ $stats['total_all'] }} Tugas</p>
                        <p class="text-xs font-medium text-emerald-600">Konsisten nyicil!</p>
                    </div>
                </div>

                <!-- Card 2: Dark Contrast Exam Countdown -->
                <div @click="openExamModal = true"
                     class="min-w-0 cursor-pointer rounded-2xl bg-gradient-to-br from-zinc-900 to-zinc-800 p-4 text-white shadow-sm transition hover:opacity-95 dark:border dark:border-zinc-700">
                    <div class="flex items-center justify-between gap-2">
                        <span class="rounded border border-zinc-700 bg-zinc-800 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-blue-400">
                            Ujian Terdekat
                        </span>
                        <span class="shrink-0 text-[11px] text-zinc-400">Ubah ✎</span>
                    </div>
                    @if($examSetting)
                        <p class="mt-2.5 break-words text-lg font-bold">{{ $examSetting->exam_name }} dalam {{ $examSetting->days_remaining }} Hari</p>
                        <div class="mt-1 flex items-center justify-between gap-2">
                            <p class="text-xs text-zinc-400">Target: {{ $examSetting->exam_date->translatedFormat('d M Y') }}</p>
                            <a href="{{ route('exam.export-ics') }}"
                               onclick="event.stopPropagation()"
                               title="Unduh jadwal ujian (.ics)"
                               class="shrink-0 touch-manipulation rounded border border-zinc-600 bg-zinc-800/80 px-2 py-0.5 text-[10px] font-semibold text-zinc-200 transition hover:border-blue-400 hover:text-blue-300">
                                .ics ↓
                            </a>
                        </div>
                    @else
                        <p class="mt-2.5 text-base font-bold">Atur Jadwal UTS / UAS</p>
                        <p class="mt-0.5 text-xs text-zinc-400">Klik kartu ini untuk pasang countdown</p>
                    @endif
                </div>

                <!-- Card 3: Filter Level Energi -->
                <div class="min-w-0 rounded-2xl border border-zinc-200/80 bg-white p-4 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center justify-between gap-2">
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
                            <div class="flex min-w-0 items-start gap-3.5 rounded-xl border p-4 transition {{ $isSelected ? 'border-blue-600 bg-blue-50/30 shadow-sm dark:border-blue-500 dark:bg-blue-950/20' : 'border-zinc-200/80 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900' }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5 shrink-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Kembalikan ke tugas aktif"
                                            class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-600 text-white transition hover:bg-blue-700">
                                        <svg width="14" height="14" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </form>

                                <a href="{{ route('dashboard', array_merge(request()->only(['filter', 'course', 'energy', 'search', 'sort']), ['selected' => $task->id])) }}"
                                   class="min-w-0 flex-1">
                                    <p class="break-words text-sm font-semibold text-zinc-500 line-through dark:text-zinc-400">{{ $task->title }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1.5 text-xs">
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
                <!-- Elevated Quick-Add Task Bar (Responsif & Bebas Overflow di HP) -->
                <form method="POST" action="{{ route('tasks.store') }}"
                      class="mt-6 overflow-hidden rounded-2xl border border-zinc-200 bg-white p-3 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    @csrf
                    <div class="flex flex-col gap-2.5 md:flex-row md:items-center md:gap-3">
                        <input type="text" name="title" required
                               placeholder="+ Ketik tugas baru, lalu tekan Enter..."
                               class="w-full min-w-0 flex-1 border-0 bg-transparent px-2 py-1.5 text-sm text-zinc-900 placeholder-zinc-400 focus:outline-none focus:ring-0 dark:text-zinc-50">

                        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap sm:items-center">
                            <select name="course_id"
                                    class="col-span-2 w-full min-w-0 rounded-lg border-0 bg-zinc-100 py-2 pl-2.5 pr-7 text-xs font-medium text-zinc-700 focus:ring-2 focus:ring-blue-500 dark:bg-zinc-800 dark:text-zinc-300 sm:w-auto sm:max-w-[180px] sm:py-1.5">
                                <option value="">Tanpa Matkul</option>
                                @foreach($courses as $course)
                                    <option value="{{ $course->id }}" {{ (int) $currentCourseId === $course->id ? 'selected' : '' }}>
                                        {{ $course->name }}
                                    </option>
                                @endforeach
                            </select>

                            <input type="datetime-local" name="deadline"
                                   class="col-span-2 w-full min-w-0 max-w-full rounded-lg border-0 bg-zinc-100 px-2.5 py-2 text-xs font-medium text-zinc-700 focus:ring-2 focus:ring-blue-500 dark:bg-zinc-800 dark:text-zinc-300 sm:w-auto sm:py-1.5">

                            <select name="energy_level"
                                    class="w-full min-w-0 rounded-lg border-0 bg-zinc-100 py-2 pl-2.5 pr-7 text-xs font-medium text-zinc-700 focus:ring-2 focus:ring-blue-500 dark:bg-zinc-800 dark:text-zinc-300 sm:w-auto sm:py-1.5">
                                <option value="ringan">Ringan</option>
                                <option value="sedang" selected>Sedang</option>
                                <option value="berat">Berat</option>
                            </select>

                            <button type="submit"
                                    class="w-full rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700 sm:w-auto sm:py-1.5">
                                Simpan
                            </button>
                        </div>
                    </div>
                </form>

                <!-- Daftar Tugas Aktif + Sort Control -->
                <div class="mt-6">
                    <div class="flex flex-wrap items-center justify-between gap-2">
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
                            <div class="flex min-w-0 items-start gap-3.5 rounded-xl border p-4 transition {{ $isSelected ? 'border-blue-600 bg-blue-50/30 shadow-sm dark:border-blue-500 dark:bg-blue-950/20' : 'border-zinc-200/80 bg-white hover:border-zinc-300 dark:border-zinc-800 dark:bg-zinc-900' }}">
                                <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="mt-0.5 shrink-0">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="Tandai selesai"
                                            class="flex h-5 w-5 items-center justify-center rounded-md border-2 border-zinc-300 transition hover:border-blue-600 dark:border-zinc-600">
                                    </button>
                                </form>

                                <a href="{{ route('dashboard', array_merge(request()->only(['filter', 'course', 'energy', 'search', 'sort']), ['selected' => $task->id])) }}"
                                   class="min-w-0 flex-1">
                                    <p class="break-words text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $task->title }}</p>
                                    <div class="mt-2 flex flex-wrap items-center gap-x-2 gap-y-1.5 text-xs">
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
                        <div class="flex flex-wrap items-center justify-between gap-2">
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
                                <div class="flex min-w-0 items-center justify-between gap-3 rounded-xl border border-zinc-200/60 bg-zinc-50/80 px-4 py-3 dark:border-zinc-800/80 dark:bg-zinc-900/50">
                                    <div class="flex min-w-0 flex-1 items-center gap-3">
                                        <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="shrink-0">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" title="Kembalikan ke aktif" class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-600 text-white">
                                                <svg width="14" height="14" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </button>
                                        </form>
                                        <a href="{{ route('dashboard', array_merge(request()->only(['filter', 'course', 'energy', 'search', 'sort']), ['selected' => $task->id])) }}"
                                           class="min-w-0 truncate text-sm text-zinc-400 line-through">
                                            {{ $task->title }}
                                        </a>
                                    </div>
                                    @if($task->course)
                                        <span class="max-w-[120px] shrink-0 truncate text-xs text-zinc-400">{{ $task->course->name }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </main>

        <!-- ==================== 3. RIGHT INSPECTOR & POMODORO ==================== -->
        <aside id="task-inspector" class="w-full min-w-0 shrink-0 scroll-mt-16 border-t border-zinc-200 bg-white px-4 py-6 dark:border-zinc-800 dark:bg-zinc-900 sm:px-6 lg:w-96 lg:border-l lg:border-t-0 lg:flex lg:flex-col lg:justify-between">
            <div>
                @if($selectedTask)
                    <div x-data="{ editingTask: false }">
                        <div class="flex items-center justify-between gap-2">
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
                            <h2 class="mt-3 break-words text-lg font-bold leading-snug text-zinc-900 dark:text-zinc-50">
                                {{ $selectedTask->title }}
                            </h2>

                            <div class="mt-4 space-y-3 border-y border-zinc-100 py-4 text-xs dark:border-zinc-800">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="shrink-0 text-zinc-500">Mata Kuliah</span>
                                    <span class="truncate font-semibold text-zinc-800 dark:text-zinc-200">{{ $selectedTask->course->name ?? 'Umum' }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="shrink-0 text-zinc-500">Tenggat Waktu</span>
                                    <span class="text-right font-semibold {{ $selectedTask->deadline && $selectedTask->deadline->isPast() ? 'text-red-600' : 'text-zinc-800 dark:text-zinc-200' }}">
                                        {{ $selectedTask->deadline ? $selectedTask->deadline->translatedFormat('d M Y, H:i') : 'Tidak diatur' }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between gap-3">
                                    <span class="shrink-0 text-zinc-500">Level Energi</span>
                                    <span class="rounded px-2 py-0.5 font-semibold {{ $energyLabel[$selectedTask->energy_level]['badge'] ?? '' }}">
                                        {{ ucfirst($selectedTask->energy_level) }}
                                    </span>
                                </div>
                            </div>

                            @if($selectedTask->deadline)
                                <div class="mt-3">
                                    <a href="{{ route('tasks.export-ics', $selectedTask) }}"
                                       class="flex w-full items-center justify-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-2 text-xs font-semibold text-zinc-700 transition hover:border-blue-300 hover:bg-blue-50/60 hover:text-blue-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:border-blue-700 dark:hover:text-blue-300">
                                        <svg width="14" height="14" class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Tambah ke Kalender (.ics)</span>
                                    </a>
                                </div>
                            @endif

                            <!-- Catatan & Link Referensi -->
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
                                    <div style="white-space: pre-line;" class="mt-2.5 break-words rounded-lg border border-zinc-200 bg-zinc-50 p-3 text-xs leading-relaxed text-zinc-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">{{ $selectedTask->notes }}</div>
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
                                       class="mt-1 w-full min-w-0 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Mata Kuliah</label>
                                <select name="course_id" class="mt-1 w-full min-w-0 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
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
                                       class="mt-1 w-full min-w-0 max-w-full rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Level Energi</label>
                                <select name="energy_level" class="mt-1 w-full min-w-0 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                                    <option value="ringan" {{ $selectedTask->energy_level === 'ringan' ? 'selected' : '' }}>Ringan</option>
                                    <option value="sedang" {{ $selectedTask->energy_level === 'sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="berat" {{ $selectedTask->energy_level === 'berat' ? 'selected' : '' }}>Berat</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Link Referensi (Drive / Classroom / Repo)</label>
                                <input type="url" name="reference_link" value="{{ $selectedTask->reference_link }}"
                                       placeholder="https://drive.google.com/..."
                                       class="mt-1 w-full min-w-0 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            </div>

                            <div>
                                <label class="block text-[11px] font-medium text-zinc-500">Catatan / Instruksi Tugas</label>
                                <textarea name="notes" rows="3" placeholder="Tulis ketentuan format file, anggota kelompok, atau poin penting..."
                                          class="mt-1 w-full min-w-0 rounded-lg border border-zinc-300 px-2.5 py-1.5 text-xs text-zinc-900 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">{{ $selectedTask->notes }}</textarea>
                            </div>

                            <button type="submit" class="w-full rounded-lg bg-blue-600 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    <!-- Subtasks Checklist + Tombol Hapus (Ramah Sentuhan HP) -->
                    <div class="mt-5">
                        <p class="text-xs font-semibold text-zinc-800 dark:text-zinc-200">
                            Sub-tugas ({{ $selectedTask->subtasks->where('is_completed', true)->count() }}/{{ $selectedTask->subtasks->count() }})
                        </p>

                        <div class="mt-3 space-y-2">
                            @foreach($selectedTask->subtasks as $sub)
                                <div class="group flex min-w-0 items-center justify-between gap-2 text-xs">
                                    <form method="POST" action="{{ route('subtasks.toggle', $sub) }}" class="flex min-w-0 flex-1 items-center gap-2.5">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="flex h-4 w-4 shrink-0 items-center justify-center rounded border {{ $sub->is_completed ? 'border-blue-600 bg-blue-600 text-white' : 'border-zinc-300 dark:border-zinc-600' }}">
                                            @if($sub->is_completed)
                                                <svg width="12" height="12" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                </svg>
                                            @endif
                                        </button>
                                        <span class="break-words {{ $sub->is_completed ? 'text-zinc-400 line-through' : 'text-zinc-700 dark:text-zinc-300' }}">
                                            {{ $sub->title }}
                                        </span>
                                    </form>

                                    <form method="POST" action="{{ route('subtasks.destroy', $sub) }}" class="inline-flex shrink-0 lg:opacity-0 lg:transition-opacity lg:group-hover:opacity-100 lg:group-focus-within:opacity-100">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus langkah" class="rounded px-1 text-[11px] font-bold text-zinc-400 hover:text-red-600">
                                            ✕
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>

                        <form method="POST" action="{{ route('subtasks.store', $selectedTask) }}" class="mt-3 flex gap-2">
                            @csrf
                            <input type="text" name="title" required placeholder="+ Tambah langkah kecil..."
                                   class="min-w-0 flex-1 rounded-lg border border-zinc-200 bg-zinc-50 px-2.5 py-1.5 text-xs text-zinc-900 focus:border-blue-500 focus:bg-white focus:outline-none dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            <button type="submit" class="shrink-0 rounded-lg bg-zinc-900 px-3 py-1.5 text-xs font-medium text-white dark:bg-zinc-700">
                                +
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-xl border border-dashed border-zinc-200 p-6 text-center text-xs text-zinc-400 dark:border-zinc-800">
                        Pilih salah satu tugas di tengah untuk melihat detail dan sub-tugasnya.
                    </div>
                @endif

                <!-- Upgraded Pomodoro Focus Timer Widget -->
                <div class="mt-6 rounded-2xl border border-zinc-200/80 bg-[#F8F9FA] p-5 text-center dark:border-zinc-800 dark:bg-zinc-950/60">
                    <div class="flex items-center justify-between gap-2">
                        <div class="grid flex-1 grid-cols-2 gap-1 rounded-lg bg-zinc-200/70 p-0.5 dark:bg-zinc-800">
                            <button @click="setTimerMode('focus')" type="button"
                                    :class="timerMode === 'focus' ? 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'"
                                    class="rounded-md py-1 text-[11px] font-semibold transition">
                                Fokus 25m
                            </button>
                            <button @click="setTimerMode('break')" type="button"
                                    :class="timerMode === 'break' ? 'bg-white text-emerald-700 shadow-sm dark:bg-zinc-700 dark:text-emerald-300' : 'text-zinc-500 dark:text-zinc-400'"
                                    class="rounded-md py-1 text-[11px] font-semibold transition">
                                Istirahat 5m
                            </button>
                        </div>

                        <button @click="toggleSound()" type="button"
                                :title="soundEnabled ? 'Bisukan suara lonceng' : 'Aktifkan suara lonceng'"
                                :aria-label="soundEnabled ? 'Bisukan suara lonceng' : 'Aktifkan suara lonceng'"
                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-white text-zinc-500 transition hover:text-zinc-900 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-400 dark:hover:text-zinc-100">
                            <svg x-show="soundEnabled" width="15" height="15" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.54 8.46a5 5 0 010 7.07M19.07 4.93a10 10 0 010 14.14" />
                            </svg>
                            <svg x-show="!soundEnabled" x-cloak width="15" height="15" class="h-4 w-4 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H2v6h4l5 4V5z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M23 9l-6 6M17 9l6 6" />
                            </svg>
                        </button>
                    </div>

                    <p class="font-mono-num mt-4 text-4xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50" x-text="formattedTime">
                        25:00
                    </p>

                    <div class="mx-auto mt-3 h-1.5 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-800">
                        <div class="h-full rounded-full transition-all duration-300"
                             :class="timerMode === 'focus' ? 'bg-blue-600' : 'bg-emerald-500'"
                             :style="`width: ${timerProgress}%`"></div>
                    </div>

                    <p class="mt-2.5 truncate text-xs text-zinc-500 dark:text-zinc-400">
                        <template x-if="timerMode === 'break'">
                            <span>Waktunya renggangkan badan sebentar</span>
                        </template>
                        <template x-if="timerMode === 'focus'">
                            <span>{{ $selectedTask ? 'Fokus: ' . $selectedTask->title : 'Siap mulai sesi belajar' }}</span>
                        </template>
                    </p>

                    <div class="mt-4 flex gap-2">
                        <button @click="toggleTimer()" type="button"
                                :class="timerMode === 'focus' ? 'bg-zinc-900 hover:bg-zinc-800 dark:bg-blue-600 dark:hover:bg-blue-700' : 'bg-emerald-600 hover:bg-emerald-700'"
                                class="flex-1 rounded-xl py-2.5 text-xs font-semibold text-white transition"
                                x-text="timerRunning ? (timerMode === 'focus' ? 'Jeda Fokus' : 'Jeda Istirahat') : (timerMode === 'focus' ? 'Mulai Fokus' : 'Mulai Istirahat')">
                        </button>
                        <button @click="resetTimer()" type="button"
                                class="rounded-xl border border-zinc-200 bg-white px-4 py-2.5 text-xs font-medium text-zinc-600 hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-300">
                            Reset
                        </button>
                    </div>

                    <p class="mt-3 text-[11px] font-medium text-zinc-400">
                        Sesi fokus selesai hari ini:
                        <span class="font-bold text-zinc-700 dark:text-zinc-200" x-text="timerSessionsToday">0</span>
                    </p>
                    <p class="mt-1 text-[10px] text-zinc-400">
                        Tercatat otomatis di
                        <a href="{{ route('streak.index') }}" class="font-semibold text-blue-600 hover:underline dark:text-blue-400">Streak & Daily Quest</a>
                    </p>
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

    <!-- MODAL TAMBAH MATA KULIAH (SATU & BULK PASTE) -->
    <div x-show="openCourseModal" x-cloak @click.self="openCourseModal = false"
         class="fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4">
        <div x-data="{
                 courseTab: '{{ $errors->has('names') ? 'bulk' : 'single' }}',
                 bulkCount: 0,
                 updateBulkCount(val) {
                     this.bulkCount = (val || '').split(/\r?\n/).map(function (line) {
                         return line.trim();
                     }).filter(Boolean).length;
                 }
             }"
             x-init="if ($refs.bulkTextarea) { updateBulkCount($refs.bulkTextarea.value); }"
             class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:border dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Tambah Mata Kuliah</h3>

            <!-- Switch Tab Mode Input -->
            <div class="mt-4 grid grid-cols-2 gap-1 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                <button type="button" @click="courseTab = 'single'"
                        :class="courseTab === 'single' ? 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'"
                        class="rounded-md py-1.5 text-xs font-semibold transition">
                    Satu
                </button>
                <button type="button" @click="courseTab = 'bulk'"
                        :class="courseTab === 'bulk' ? 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'"
                        class="rounded-md py-1.5 text-xs font-semibold transition">
                    Banyak Sekaligus
                </button>
            </div>

            <!-- Form 1: Tambah Satu Mata Kuliah -->
            <form x-show="courseTab === 'single'" method="POST" action="{{ route('courses.store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="single-course-name" class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Nama Mata Kuliah / Mapel</label>
                    <input id="single-course-name" type="text" name="name" required maxlength="100" placeholder="Contoh: Pemrograman Web"
                           class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                </div>
                <div>
                    <label for="single-course-color" class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Warna Label</label>
                    <select id="single-course-color" name="color_theme"
                            class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        <option value="blue">Biru Pastel</option>
                        <option value="green">Hijau Sage</option>
                        <option value="purple">Ungu Lavender</option>
                        <option value="amber">Kuning Hangat</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openCourseModal = false" type="button"
                            class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        Simpan
                    </button>
                </div>
            </form>

            <!-- Form 2: Bulk Paste Banyak Mata Kuliah -->
            <form x-show="courseTab === 'bulk'" x-cloak method="POST" action="{{ route('courses.bulk-store') }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <label for="bulk-course-names" class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">
                            Daftar Mata Kuliah (1 baris = 1 matkul)
                        </label>
                        <span class="rounded bg-blue-50 px-2 py-0.5 text-[10px] font-semibold text-blue-700 dark:bg-blue-950/60 dark:text-blue-300"
                              x-text="bulkCount + ' baris'"></span>
                    </div>
                    <textarea id="bulk-course-names"
                              name="names"
                              x-ref="bulkTextarea"
                              @input="updateBulkCount($event.target.value)"
                              rows="6"
                              required
                              placeholder="Pemrograman Web
Basis Data
1. Jaringan Komputer
- Struktur Data"
                              class="mt-1.5 w-full rounded-lg border border-zinc-300 px-3 py-2 text-xs leading-relaxed text-zinc-900 placeholder-zinc-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">{{ old('names') }}</textarea>
                    <p class="mt-1 text-[11px] text-zinc-400">
                        Copy-paste dari web jurusan/KRS. Nomor urut, bullet, dan nama duplikat otomatis dirapikan (maks. 50 matkul).
                    </p>
                    @error('names')
                        <p class="mt-1 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="bulk-course-color" class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Warna Label</label>
                    <select id="bulk-course-color" name="color_theme"
                            class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        <option value="auto" {{ old('color_theme', 'auto') === 'auto' ? 'selected' : '' }}>Otomatis Bergilir (Biru, Hijau, Ungu, Kuning)</option>
                        <option value="blue" {{ old('color_theme') === 'blue' ? 'selected' : '' }}>Semua Biru Pastel</option>
                        <option value="green" {{ old('color_theme') === 'green' ? 'selected' : '' }}>Semua Hijau Sage</option>
                        <option value="purple" {{ old('color_theme') === 'purple' ? 'selected' : '' }}>Semua Ungu Lavender</option>
                        <option value="amber" {{ old('color_theme') === 'amber' ? 'selected' : '' }}>Semua Kuning Hangat</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button @click="openCourseModal = false" type="button"
                            class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        Simpan Semua
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT MATA KULIAH -->
    <div id="edit-course-modal" onclick="if (event.target === this) tuntasCloseEditCourse()"
         class="fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl dark:border dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Edit Mata Kuliah</h3>
            <form id="edit-course-form" method="POST" action="" class="mt-4 space-y-4">
                @csrf
                @method('PATCH')
                <div>
                    <label for="edit-course-name" class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Nama Mata Kuliah / Mapel</label>
                    <input id="edit-course-name" type="text" name="name" required maxlength="100"
                           class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                </div>
                <div>
                    <label for="edit-course-theme" class="block text-xs font-medium text-zinc-600 dark:text-zinc-400">Warna Label</label>
                    <select id="edit-course-theme" name="color_theme"
                            class="mt-1 w-full rounded-lg border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        <option value="blue">Biru Pastel</option>
                        <option value="green">Hijau Sage</option>
                        <option value="purple">Ungu Lavender</option>
                        <option value="amber">Kuning Hangat</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="tuntasCloseEditCourse()" class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800">Batal</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL ATUR COUNTDOWN UJIAN -->
    <div x-show="openExamModal" x-cloak @click.self="openExamModal = false"
         class="fixed inset-0 z-[70] flex items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl dark:border dark:border-zinc-800 dark:bg-zinc-900">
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
        /* Kontrol menu mobile, tema, & modal edit matkul pakai Vanilla JS murni */
        window.tuntasOpenMenu = function () {
            var sidebar = document.getElementById('mobile-sidebar');
            var backdrop = document.getElementById('mobile-backdrop');
            var menuBtn = document.getElementById('mobile-menu-btn');
            if (sidebar) sidebar.classList.add('is-open');
            if (backdrop) backdrop.classList.add('is-open');
            if (menuBtn) menuBtn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        };

        window.tuntasCloseMenu = function () {
            var sidebar = document.getElementById('mobile-sidebar');
            var backdrop = document.getElementById('mobile-backdrop');
            var menuBtn = document.getElementById('mobile-menu-btn');
            var editModal = document.getElementById('edit-course-modal');
            if (sidebar) sidebar.classList.remove('is-open');
            if (backdrop) backdrop.classList.remove('is-open');
            if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
            if (!editModal || !editModal.classList.contains('is-open')) {
                document.body.style.overflow = '';
            }
        };

        window.tuntasSetTheme = function (mode) {
            var isDark = mode === 'dark';
            document.documentElement.classList.toggle('dark', isDark);
            try {
                localStorage.setItem('tuntas_theme', mode);
            } catch (e) {}
        };

        window.tuntasToggleTheme = function () {
            var isDark = document.documentElement.classList.contains('dark');
            window.tuntasSetTheme(isDark ? 'light' : 'dark');
        };

        window.tuntasOpenEditCourse = function (btn) {
            var modal = document.getElementById('edit-course-modal');
            var form = document.getElementById('edit-course-form');
            var nameInput = document.getElementById('edit-course-name');
            var themeSelect = document.getElementById('edit-course-theme');
            if (!modal || !form || !nameInput || !themeSelect) return;

            form.action = btn.dataset.url || '';
            nameInput.value = btn.dataset.name || '';
            themeSelect.value = btn.dataset.theme || 'blue';

            if (typeof window.tuntasCloseMenu === 'function') {
                window.tuntasCloseMenu();
            }
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
            setTimeout(function () { nameInput.focus(); }, 60);
        };

        window.tuntasCloseEditCourse = function () {
            var modal = document.getElementById('edit-course-modal');
            var sidebar = document.getElementById('mobile-sidebar');
            if (modal && modal.classList.contains('is-open')) {
                modal.classList.remove('is-open');
                if (!sidebar || !sidebar.classList.contains('is-open')) {
                    document.body.style.overflow = '';
                }
            }
        };

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 1024) {
                window.tuntasCloseMenu();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                window.tuntasCloseMenu();
                window.tuntasCloseEditCourse();
            }
        });

        function tuntasApp() {
            const FOCUS_SECONDS = 25 * 60;
            const BREAK_SECONDS = 5 * 60;

            return {
                openCourseModal: {{ $errors->has('names') ? 'true' : 'false' }},
                openExamModal: false,

                originalTitle: document.title,
                timerMode: 'focus',
                secondsLeft: FOCUS_SECONDS,
                timerRunning: false,
                timerInterval: null,
                timerEndAt: null,
                timerSessionsToday: 0,
                timerToast: '',
                timerToastTimeout: null,
                soundEnabled: true,
                audioCtx: null,

                init() {
                    this.originalTitle = document.title;
                    try {
                        this.soundEnabled = localStorage.getItem('tuntas_timer_sound') !== 'off';
                    } catch (e) {}
                    this.loadSessionsToday();

                    if (new URLSearchParams(window.location.search).has('selected') && window.innerWidth < 1024) {
                        this.$nextTick(() => {
                            setTimeout(() => {
                                document.getElementById('task-inspector')?.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'start',
                                });
                            }, 80);
                        });
                    }
                },

                openSearch() {
                    if (window.innerWidth < 1024 && typeof window.tuntasOpenMenu === 'function') {
                        window.tuntasOpenMenu();
                        this.$nextTick(() => {
                            setTimeout(() => this.$refs.searchInput?.focus(), 120);
                        });
                    } else {
                        this.$refs.searchInput?.focus();
                    }
                },

                todayKey() {
                    const now = new Date();
                    const y = now.getFullYear();
                    const m = String(now.getMonth() + 1).padStart(2, '0');
                    const d = String(now.getDate()).padStart(2, '0');
                    return `tuntas_focus_sessions_${y}-${m}-${d}`;
                },

                loadSessionsToday() {
                    try {
                        this.timerSessionsToday = parseInt(localStorage.getItem(this.todayKey()) || '0', 10) || 0;
                    } catch (e) {
                        this.timerSessionsToday = 0;
                    }
                },

                incrementSession() {
                    this.loadSessionsToday();
                    this.timerSessionsToday += 1;
                    try {
                        localStorage.setItem(this.todayKey(), String(this.timerSessionsToday));
                    } catch (e) {}
                },

                get totalDuration() {
                    return this.timerMode === 'focus' ? FOCUS_SECONDS : BREAK_SECONDS;
                },

                get formattedTime() {
                    const mins = String(Math.floor(this.secondsLeft / 60)).padStart(2, '0');
                    const secs = String(this.secondsLeft % 60).padStart(2, '0');
                    return `${mins}:${secs}`;
                },

                get timerProgress() {
                    if (this.totalDuration <= 0) return 0;
                    const done = Math.max(0, Math.min(this.totalDuration, this.totalDuration - this.secondsLeft));
                    return Math.round((done / this.totalDuration) * 100);
                },

                updateDocumentTitle() {
                    if (this.timerRunning) {
                        const label = this.timerMode === 'focus' ? 'Fokus' : 'Istirahat';
                        document.title = `(${this.formattedTime}) ${label} — tuntas.id`;
                    } else {
                        document.title = this.originalTitle;
                    }
                },

                setTimerMode(mode) {
                    clearInterval(this.timerInterval);
                    this.timerRunning = false;
                    this.timerEndAt = null;
                    this.timerMode = mode;
                    this.secondsLeft = mode === 'focus' ? FOCUS_SECONDS : BREAK_SECONDS;
                    this.closeTimerToast();
                    this.updateDocumentTitle();
                },

                toggleSound() {
                    this.soundEnabled = !this.soundEnabled;
                    try {
                        localStorage.setItem('tuntas_timer_sound', this.soundEnabled ? 'on' : 'off');
                    } catch (e) {}
                },

                unlockAudio() {
                    try {
                        const AudioCtx = window.AudioContext || window.webkitAudioContext;
                        if (!AudioCtx) return;
                        if (!this.audioCtx) {
                            this.audioCtx = new AudioCtx();
                        }
                        if (this.audioCtx.state === 'suspended') {
                            this.audioCtx.resume();
                        }
                    } catch (e) {}
                },

                playChime() {
                    if (!this.soundEnabled) return;
                    try {
                        this.unlockAudio();
                        if (!this.audioCtx) return;

                        const now = this.audioCtx.currentTime;
                        const notes = [523.25, 659.25, 783.99];

                        notes.forEach((freq, idx) => {
                            const osc = this.audioCtx.createOscillator();
                            const gain = this.audioCtx.createGain();
                            const start = now + idx * 0.22;

                            osc.type = 'sine';
                            osc.frequency.setValueAtTime(freq, start);

                            gain.gain.setValueAtTime(0.0001, start);
                            gain.gain.exponentialRampToValueAtTime(0.14, start + 0.04);
                            gain.gain.exponentialRampToValueAtTime(0.0001, start + 0.9);

                            osc.connect(gain);
                            gain.connect(this.audioCtx.destination);
                            osc.start(start);
                            osc.stop(start + 0.95);
                        });
                    } catch (e) {}
                },

                showTimerToast(message) {
                    clearTimeout(this.timerToastTimeout);
                    this.timerToast = message;
                    this.timerToastTimeout = setTimeout(() => {
                        this.timerToast = '';
                        if (!this.timerRunning) {
                            document.title = this.originalTitle;
                        }
                    }, 8000);
                },

                closeTimerToast() {
                    clearTimeout(this.timerToastTimeout);
                    this.timerToast = '';
                    if (!this.timerRunning) {
                        document.title = this.originalTitle;
                    }
                },

                toggleTimer() {
                    if (this.timerRunning) {
                        if (this.timerEndAt) {
                            this.secondsLeft = Math.max(0, Math.round((this.timerEndAt - Date.now()) / 1000));
                        }
                        clearInterval(this.timerInterval);
                        this.timerRunning = false;
                        this.timerEndAt = null;
                        this.updateDocumentTitle();
                        return;
                    }

                    if (this.secondsLeft <= 0) {
                        this.secondsLeft = this.totalDuration;
                    }

                    this.closeTimerToast();
                    this.unlockAudio();
                    this.timerEndAt = Date.now() + (this.secondsLeft * 1000);
                    this.timerRunning = true;
                    this.updateDocumentTitle();

                    this.timerInterval = setInterval(() => {
                        const remaining = Math.max(0, Math.round((this.timerEndAt - Date.now()) / 1000));
                        if (remaining !== this.secondsLeft) {
                            this.secondsLeft = remaining;
                            this.updateDocumentTitle();
                        }

                        if (remaining <= 0) {
                            this.onTimerComplete();
                        }
                    }, 250);
                },

                onTimerComplete() {
                    clearInterval(this.timerInterval);
                    this.timerRunning = false;
                    this.timerEndAt = null;
                    this.playChime();

                    if (this.timerMode === 'focus') {
                        this.incrementSession();

                        fetch("{{ route('streak.event') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                            },
                            body: JSON.stringify({ type: 'focus' }),
                        }).catch(() => {});

                        this.timerMode = 'break';
                        this.secondsLeft = BREAK_SECONDS;
                        document.title = `Selesai! — ${this.originalTitle}`;
                        this.showTimerToast('Waktu fokus 25 menit selesai! Siap lanjut istirahat 5 menit.');
                    } else {
                        this.timerMode = 'focus';
                        this.secondsLeft = FOCUS_SECONDS;
                        document.title = `Selesai! — ${this.originalTitle}`;
                        this.showTimerToast('Waktu istirahat selesai! Yuk lanjut sesi fokus berikutnya.');
                    }
                },

                resetTimer() {
                    clearInterval(this.timerInterval);
                    this.timerRunning = false;
                    this.timerEndAt = null;
                    this.secondsLeft = this.totalDuration;
                    this.closeTimerToast();
                    this.updateDocumentTitle();
                }
            };
        }
    </script>
</body>
</html>