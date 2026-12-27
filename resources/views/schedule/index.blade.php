<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Jadwal Kuliah Mingguan — tuntas.id</title>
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
        try {
            if (localStorage.getItem('tuntas_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>
</head>
<body class="min-h-full overflow-x-clip bg-[#F4F5F7] text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50"
      x-data="{
          mode: '{{ $errors->has('entries') ? 'bulk' : 'single' }}',
          viewMode: 'grid',
          init() {
              try {
                  var savedView = localStorage.getItem('tuntas_schedule_view');
                  if (savedView === 'grid' || savedView === 'timetable') {
                      this.viewMode = savedView;
                  }
              } catch (e) {}
          },
          setView(val) {
              this.viewMode = val;
              try {
                  localStorage.setItem('tuntas_schedule_view', val);
              } catch (e) {}
          }
      }">
    @php
        $colorMap = [
            'blue'   => ['dot' => 'bg-blue-600',    'badge' => 'bg-blue-100 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300',       'border' => 'border-l-blue-600'],
            'green'  => ['dot' => 'bg-emerald-600', 'badge' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/70 dark:text-emerald-300', 'border' => 'border-l-emerald-600'],
            'purple' => ['dot' => 'bg-purple-600',  'badge' => 'bg-purple-100 text-purple-800 dark:bg-purple-950/70 dark:text-purple-300', 'border' => 'border-l-purple-600'],
            'amber'  => ['dot' => 'bg-amber-600',   'badge' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300',     'border' => 'border-l-amber-600'],
        ];

        $hours = range(7, 18); // Slot jam 07:00 - 18:00
    @endphp

    <!-- Header Sticky -->
    <header class="sticky top-0 z-30 border-b border-zinc-200 bg-white/95 backdrop-blur-sm dark:border-zinc-800 dark:bg-zinc-900/95">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <div class="flex items-center gap-3">
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-1.5 rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                    <svg width="14" height="14" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <span class="hidden text-sm font-bold tracking-tight text-zinc-900 dark:text-zinc-50 sm:inline">
                    tuntas<span class="text-blue-600">.id</span>
                </span>
            </div>

            <button type="button" onclick="tuntasToggleTheme()"
                    aria-label="Ganti tema Light atau Dark"
                    class="flex h-9 w-9 cursor-pointer touch-manipulation items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-600 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                <svg width="16" height="16" class="block h-4 w-4 dark:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                </svg>
                <svg width="16" height="16" class="hidden h-4 w-4 dark:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="4" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                </svg>
            </button>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 sm:text-2xl">
                    Jadwal Kuliah Mingguan
                </h1>
                <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm">
                    Catatan jam kelas, ruang, dan dosen per hari untuk mempermudah persiapan mingguan.
                </p>
            </div>

            <!-- Switch Tampilan: Grid Mingguan vs Timetable -->
            <div class="grid grid-cols-2 gap-1 rounded-xl border border-zinc-200/80 bg-white p-1 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                <button type="button" @click="setView('grid')"
                        :class="viewMode === 'grid' ? 'bg-blue-600 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800'"
                        class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                    Grid Mingguan
                </button>
                <button type="button" @click="setView('timetable')"
                        :class="viewMode === 'timetable' ? 'bg-blue-600 text-white shadow-sm' : 'text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800'"
                        class="cursor-pointer rounded-lg px-3 py-1.5 text-xs font-semibold transition">
                    Timetable
                </button>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs font-semibold text-red-700 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Form Tambah Jadwal Kelas (Satu & Bulk Paste) -->
        <section class="rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-sm font-bold text-zinc-900 dark:text-zinc-50">Tambah Jadwal Kelas</h2>

                <div class="grid grid-cols-2 gap-1 rounded-lg bg-zinc-100 p-1 dark:bg-zinc-800">
                    <button type="button" @click="mode = 'single'"
                            :class="mode === 'single' ? 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'"
                            class="cursor-pointer rounded-md px-3 py-1 text-xs font-semibold transition">
                        Satu
                    </button>
                    <button type="button" @click="mode = 'bulk'"
                            :class="mode === 'bulk' ? 'bg-white text-zinc-900 shadow-sm dark:bg-zinc-700 dark:text-white' : 'text-zinc-500 dark:text-zinc-400'"
                            class="cursor-pointer rounded-md px-3 py-1 text-xs font-semibold transition">
                        Banyak Sekaligus
                    </button>
                </div>
            </div>

            @if($courses->isEmpty())
                <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">
                    Tambahkan mata kuliah terlebih dahulu di <a href="{{ route('dashboard') }}" class="font-semibold text-blue-600 underline">Dashboard</a> sebelum membuat jadwal kelas.
                </p>
            @else
                <!-- Mode 1: Tambah Satu Jadwal -->
                <form x-show="mode === 'single'" x-cloak method="POST" action="{{ route('schedule.store') }}" class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-6 lg:items-end">
                    @csrf

                    <div class="lg:col-span-2">
                        <label for="schedule-course" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Mata Kuliah</label>
                        <select id="schedule-course" name="course_id" required
                                class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            @foreach($courses as $course)
                                <option value="{{ $course->id }}" {{ (string) old('course_id') === (string) $course->id ? 'selected' : '' }}>
                                    {{ $course->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="schedule-day" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Hari</label>
                        <select id="schedule-day" name="day_of_week" required
                                class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                            @foreach($days as $dayNum => $dayLabel)
                                <option value="{{ $dayNum }}" {{ (int) old('day_of_week', $todayDayOfWeek <= 6 ? $todayDayOfWeek : 1) === $dayNum ? 'selected' : '' }}>
                                    {{ $dayLabel }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="schedule-start" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Jam Mulai</label>
                        <input id="schedule-start" name="start_time" type="time" required value="{{ old('start_time', '08:00') }}"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                    </div>

                    <div>
                        <label for="schedule-end" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Jam Selesai</label>
                        <input id="schedule-end" name="end_time" type="time" required value="{{ old('end_time', '10:30') }}"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                            + Tambah
                        </button>
                    </div>

                    <div class="sm:col-span-1 lg:col-span-3">
                        <label for="schedule-room" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            Ruang Kelas / Lab <span class="font-normal text-zinc-400">(opsional)</span>
                        </label>
                        <input id="schedule-room" name="room" type="text" maxlength="100" value="{{ old('room') }}"
                               placeholder="Contoh: Lab Komputer 2 / R.204"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                    </div>

                    <div class="sm:col-span-1 lg:col-span-3">
                        <label for="schedule-lecturer" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            Dosen Pengampu <span class="font-normal text-zinc-400">(opsional)</span>
                        </label>
                        <input id="schedule-lecturer" name="lecturer" type="text" maxlength="120" value="{{ old('lecturer') }}"
                               placeholder="Contoh: Nama dosen"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                    </div>
                </form>

                <!-- Mode 2: Bulk Paste Banyak Jadwal Sekaligus -->
                <form x-show="mode === 'bulk'" x-cloak method="POST" action="{{ route('schedule.bulk-store') }}" class="mt-4 space-y-3">
                    @csrf
                    <div>
                        <label for="bulk-schedule-entries" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            Tempel Jadwal per Baris (1 baris = 1 kelas)
                        </label>
                        <textarea id="bulk-schedule-entries" name="entries" rows="6" required
                                  placeholder="Senin | 08:00 - 10:30 | Algoritma Dan Pemograman | LAB.PMRGMN | Alifia Puspaningrum, S.Pd., M.Kom.
Jumat | 07:30 - 10:00 | Bahasa Inggris 1 | R.502 | Heni Purwani, S.Pd., M.Pd."
                                  class="font-mono-num mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-xs leading-relaxed text-zinc-900 placeholder-zinc-400 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">{{ old('entries') }}</textarea>
                        <p class="mt-1.5 text-[11px] text-zinc-500 dark:text-zinc-400">
                            Format: <code class="font-mono-num">Hari | Jam Mulai - Jam Selesai | Nama Mata Kuliah | Ruang (opsional) | Dosen (opsional)</code>. Nama mata kuliah harus sudah ada di daftar mata kuliah kamu.
                        </p>
                        @error('entries')
                            <p class="mt-1 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                            Simpan Semua Jadwal
                        </button>
                    </div>
                </form>
            @endif
        </section>

        <!-- TAMPILAN 1: GRID MINGGUAN (KARTU PER HARI SENIN - SABTU) -->
        <section x-show="viewMode === 'grid'" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach($days as $dayNum => $dayLabel)
                @php
                    $dayItems = $schedulesByDay->get($dayNum, collect());
                    $isToday = $todayDayOfWeek === $dayNum;
                @endphp
                <div class="rounded-2xl border bg-white p-5 shadow-sm dark:bg-zinc-900 {{ $isToday ? 'border-blue-500 ring-2 ring-blue-500/15 dark:border-blue-500' : 'border-zinc-200/80 dark:border-zinc-800' }}">
                    <div class="flex items-center justify-between border-b border-zinc-100 pb-3 dark:border-zinc-800">
                        <div class="flex items-center gap-2">
                            <h2 class="text-sm font-bold text-zinc-900 dark:text-zinc-50">{{ $dayLabel }}</h2>
                            @if($isToday)
                                <span class="rounded bg-blue-100 px-1.5 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950/70 dark:text-blue-300">
                                    Hari Ini
                                </span>
                            @endif
                        </div>
                        <span class="text-xs font-medium text-zinc-400">{{ $dayItems->count() }} kelas</span>
                    </div>

                    <div class="mt-3.5 space-y-3">
                        @forelse($dayItems as $item)
                            @php
                                $theme = $colorMap[$item->course->color_theme ?? 'blue'] ?? $colorMap['blue'];
                            @endphp
                            <div class="rounded-xl border border-zinc-200/70 border-l-4 bg-zinc-50/70 p-3.5 dark:border-zinc-800 dark:bg-zinc-800/50 {{ $theme['border'] }}">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="min-w-0">
                                        <span class="font-mono-num inline-block rounded px-2 py-0.5 text-[11px] font-bold {{ $theme['badge'] }}">
                                            {{ $item->start_time }} – {{ $item->end_time }}
                                        </span>
                                        <p class="mt-1.5 break-words text-sm font-semibold text-zinc-900 dark:text-zinc-100">
                                            {{ $item->course->name ?? 'Mata Kuliah Terhapus' }}
                                        </p>
                                    </div>

                                    <form method="POST" action="{{ route('schedule.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus jadwal"
                                                class="cursor-pointer rounded px-1.5 py-0.5 text-xs font-bold text-zinc-400 transition hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-950">
                                            ✕
                                        </button>
                                    </form>
                                </div>

                                @if($item->room || $item->lecturer)
                                    <div class="mt-2 space-y-1 text-xs text-zinc-500 dark:text-zinc-400">
                                        @if($item->room)
                                            <p>📍 {{ $item->room }}</p>
                                        @endif
                                        @if($item->lecturer)
                                            <p>👤 {{ $item->lecturer }}</p>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @empty
                            <p class="py-8 text-center text-xs text-zinc-400">Tidak ada jadwal kelas.</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </section>

        <!-- TAMPILAN 2: TIMETABLE SLOT JAM (07:00 - 18:00) -->
        <section x-show="viewMode === 'timetable'" x-cloak
                 class="overflow-hidden rounded-2xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
            <div class="border-b border-zinc-100 px-5 py-3.5 dark:border-zinc-800">
                <h2 class="text-sm font-bold text-zinc-900 dark:text-zinc-50">Timetable Slot Jam (07:00 – 18:00)</h2>
                <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">Geser ke samping di layar kecil untuk melihat seluruh kolom hari.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] border-collapse text-left">
                    <thead>
                        <tr class="border-b border-zinc-200 bg-zinc-50/80 dark:border-zinc-800 dark:bg-zinc-950/40">
                            <th class="w-24 border-r border-zinc-200/80 px-3 py-3 text-[11px] font-bold uppercase tracking-wider text-zinc-400 dark:border-zinc-800">
                                Jam
                            </th>
                            @foreach($days as $dayNum => $dayLabel)
                                @php $isToday = $todayDayOfWeek === $dayNum; @endphp
                                <th class="border-r border-zinc-200/80 px-3 py-3 text-xs font-bold last:border-r-0 dark:border-zinc-800 {{ $isToday ? 'bg-blue-50/70 text-blue-700 dark:bg-blue-950/30 dark:text-blue-300' : 'text-zinc-700 dark:text-zinc-200' }}">
                                    <div class="flex items-center justify-between gap-1">
                                        <span>{{ $dayLabel }}</span>
                                        @if($isToday)
                                            <span class="rounded bg-blue-100 px-1.5 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950 dark:text-blue-300">
                                                Hari Ini
                                            </span>
                                        @endif
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                        @foreach($hours as $hour)
                            @php
                                $slotStart = sprintf('%02d:00', $hour);
                                $slotEnd = sprintf('%02d:00', $hour + 1);
                            @endphp
                            <tr class="align-top">
                                <td class="font-mono-num border-r border-zinc-200/80 bg-zinc-50/40 px-3 py-2.5 text-[11px] font-semibold text-zinc-400 dark:border-zinc-800 dark:bg-zinc-950/20">
                                    {{ $slotStart }}
                                </td>

                                @foreach($days as $dayNum => $dayLabel)
                                    @php
                                        $dayItems = $schedulesByDay->get($dayNum, collect())->filter(function ($item) use ($slotStart, $slotEnd) {
                                            return $item->start_time < $slotEnd && $item->end_time > $slotStart;
                                        });
                                        $isToday = $todayDayOfWeek === $dayNum;
                                    @endphp
                                    <td class="border-r border-zinc-200/80 p-1.5 last:border-r-0 dark:border-zinc-800 {{ $isToday ? 'bg-blue-50/20 dark:bg-blue-950/10' : '' }}">
                                        <div class="space-y-1.5">
                                            @foreach($dayItems as $item)
                                                @php
                                                    $theme = $colorMap[$item->course->color_theme ?? 'blue'] ?? $colorMap['blue'];
                                                    $isStartSlot = str_starts_with($item->start_time, sprintf('%02d:', $hour));
                                                @endphp
                                                @if($isStartSlot)
                                                    <div class="rounded-lg border border-zinc-200/80 border-l-4 bg-white p-2.5 text-xs opacity-100 shadow-2xs dark:border-zinc-700/80 dark:bg-zinc-800 {{ $theme['border'] }}">
                                                        <div class="flex items-start justify-between gap-1">
                                                            <span class="font-mono-num inline-block rounded px-1.5 py-0.5 text-[10px] font-bold {{ $theme['badge'] }}">
                                                                {{ $item->start_time }}–{{ $item->end_time }}
                                                            </span>
                                                            <form method="POST" action="{{ route('schedule.destroy', $item) }}">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" title="Hapus jadwal"
                                                                        class="cursor-pointer rounded px-1 text-[10px] font-bold text-zinc-400 hover:text-red-600">
                                                                    ✕
                                                                </button>
                                                            </form>
                                                        </div>
                                                        <p class="mt-1.5 break-words font-semibold leading-snug text-zinc-900 opacity-100 dark:text-zinc-100">
                                                            {{ $item->course->name ?? 'Mata Kuliah Terhapus' }}
                                                        </p>
                                                        @if($item->room || $item->lecturer)
                                                            <div class="mt-1.5 space-y-0.5 text-[10px] text-zinc-500 dark:text-zinc-400">
                                                                @if($item->room)
                                                                    <p class="truncate">📍 {{ $item->room }}</p>
                                                                @endif
                                                                @if($item->lecturer)
                                                                    <p class="truncate">👤 {{ $item->lecturer }}</p>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script>
        window.tuntasToggleTheme = function () {
            var isDark = document.documentElement.classList.contains('dark');
            var nextMode = isDark ? 'light' : 'dark';
            document.documentElement.classList.toggle('dark', nextMode === 'dark');
            try {
                localStorage.setItem('tuntas_theme', nextMode);
            } catch (e) {}
        };
    </script>
</body>
</html>