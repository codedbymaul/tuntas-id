<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Streak & Daily Quest — tuntas.id</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='200' y1='124' x2='350' y2='340' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23FFFFFF'/%3E%3Cstop offset='100%25' stop-color='%2393C5FD'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='16' y='16' width='480' height='480' rx='124' fill='%2318181B'/%3E%3Crect x='20' y='20' width='472' height='472' rx='120' stroke='%2327272A' stroke-width='6'/%3E%3Cpath d='M204 124V296C204 334 232 354 268 330L348 268' stroke='url(%23g)' stroke-width='48' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M152 204H276' stroke='%23FFFFFF' stroke-width='48' stroke-linecap='round'/%3E%3Ccircle cx='364' cy='344' r='28' fill='%233B82F6'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono-num { font-family: 'JetBrains Mono', monospace; }
        [x-cloak] { display: none !important; }

        @keyframes mascotFloat {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        @keyframes mascotBounce {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-9px) scale(1.03); }
        }
        @keyframes mascotSleep {
            0%, 100% { transform: scaleY(1); }
            50% { transform: scaleY(0.97) translateY(2px); }
        }
        @keyframes floatZ {
            0% { opacity: 0; transform: translate(0, 6px) scale(0.85); }
            50% { opacity: 1; }
            100% { opacity: 0; transform: translate(8px, -14px) scale(1.1); }
        }

        .mascot-active { animation: mascotFloat 3s ease-in-out infinite; transform-origin: center bottom; }
        .mascot-celebrate { animation: mascotBounce 1.8s ease-in-out infinite; transform-origin: center bottom; }
        .mascot-sleepy { animation: mascotSleep 3.8s ease-in-out infinite; transform-origin: center bottom; }
        .zzz-1 { animation: floatZ 2.6s ease-in-out infinite; }
        .zzz-2 { animation: floatZ 2.6s ease-in-out 1.1s infinite; }
    </style>

    <script>
        try {
            if (localStorage.getItem('tuntas_theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>
</head>
<body class="min-h-full overflow-x-clip bg-[#F4F5F7] text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50">
    @php
        $streakUser = auth()->user();
        $streakAvatarUrl = $streakUser->getAvatarUrl();
        $streakInitials = $streakUser->getInitials();

        $levelStyles = [
            'Bronze'   => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300',
            'Silver'   => 'bg-zinc-200 text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200',
            'Gold'     => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-950/70 dark:text-yellow-300',
            'Platinum' => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-950/70 dark:text-cyan-300',
            'Diamond'  => 'bg-blue-100 text-blue-800 dark:bg-blue-950/70 dark:text-blue-300',
        ];
        $badgeTone = $levelStyles[$levelInfo['name']] ?? $levelStyles['Bronze'];

        $moodLabels = [
            'sleepy'    => ['text' => 'Menunggu Check-in', 'tone' => 'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300'],
            'active'    => ['text' => 'Streak Aktif!', 'tone' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300'],
            'celebrate' => ['text' => 'On Fire!', 'tone' => 'bg-amber-100 text-amber-800 dark:bg-amber-950/70 dark:text-amber-300'],
        ];
        $moodBadge = $moodLabels[$mascotMood];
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

            <div class="flex items-center gap-2">
                <a href="{{ route('schedule.index') }}"
                   class="rounded-lg border border-zinc-200 bg-zinc-50 px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                    Jadwal
                </a>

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
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <div>
            <h1 class="text-xl font-bold tracking-tight text-zinc-900 dark:text-zinc-50 sm:text-2xl">
                Streak & Daily Quest
            </h1>
            <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400 sm:text-sm">
                Jaga konsistensi belajar harian dengan misi ringan dan kumpulkan XP untuk naik level.
            </p>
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

        <!-- Layout Dua Kolom: Kiri (Streak + Maskot + Strip Minggu) | Kanan (Level + Daily Quest) -->
        <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
            <!-- KOLOM KIRI -->
            <div class="space-y-6 lg:col-span-5">
                <!-- Kartu Maskot Utama -->
                <section class="relative overflow-hidden rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold {{ $moodBadge['tone'] }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $mascotMood === 'sleepy' ? 'bg-zinc-400' : ($mascotMood === 'active' ? 'bg-emerald-500' : 'bg-amber-500') }}"></span>
                            {{ $moodBadge['text'] }}
                        </span>

                        <span class="font-mono-num text-xs font-bold text-zinc-500 dark:text-zinc-400">
                            {{ $claimedCount }}/{{ $totalQuestCount }} misi
                        </span>
                    </div>

                    <!-- Maskot SVG Inline -->
                    <div class="mt-4 flex flex-col items-center">
                        <div class="relative flex h-44 w-52 items-center justify-center rounded-2xl bg-gradient-to-b from-blue-50/80 to-zinc-50 dark:from-blue-950/30 dark:to-zinc-800/30">
                            <svg viewBox="0 0 220 190" width="208" height="176" class="h-44 w-52" role="img" aria-label="Maskot tuntas.id">
                                <!-- Ground Shadow -->
                                <ellipse cx="110" cy="170" rx="48" ry="8" class="fill-zinc-300/60 dark:fill-zinc-950/80" />

                                <g class="{{ $mascotMood === 'celebrate' ? 'mascot-celebrate' : ($mascotMood === 'active' ? 'mascot-active' : 'mascot-sleepy') }}">
                                    <!-- Antena / Crest ala logo tuntas.id -->
                                    <path d="M110 64 Q112 46 110 38" stroke="#3B82F6" stroke-width="5" stroke-linecap="round" fill="none" />
                                    <circle cx="110" cy="34" r="9"
                                            fill="{{ $mascotMood === 'celebrate' ? '#F59E0B' : ($mascotMood === 'active' ? '#3B82F6' : '#94A3B8') }}" />
                                    <circle cx="107" cy="31" r="2.5" fill="#FFFFFF" opacity="0.8" />

                                    <!-- Tangan -->
                                    @if ($mascotMood === 'celebrate')
                                        <ellipse cx="44" cy="96" rx="11" ry="18" transform="rotate(-38 44 96)" fill="#2563EB" />
                                        <ellipse cx="176" cy="96" rx="11" ry="18" transform="rotate(38 176 96)" fill="#2563EB" />
                                    @else
                                        <ellipse cx="48" cy="122" rx="10" ry="17" transform="rotate(14 48 122)"
                                                 fill="{{ $mascotMood === 'active' ? '#2563EB' : '#64748B' }}" />
                                        <ellipse cx="172" cy="122" rx="10" ry="17" transform="rotate(-14 172 122)"
                                                 fill="{{ $mascotMood === 'active' ? '#2563EB' : '#64748B' }}" />
                                    @endif

                                    <!-- Kaki -->
                                    <ellipse cx="86" cy="160" rx="16" ry="8" fill="#1E293B" />
                                    <ellipse cx="134" cy="160" rx="16" ry="8" fill="#1E293B" />

                                    <!-- Badan Utama -->
                                    <rect x="52" y="64" width="116" height="96" rx="46"
                                          fill="{{ $mascotMood === 'sleepy' ? '#475569' : '#2563EB' }}" />
                                    <!-- Highlight halus di atas kepala -->
                                    <ellipse cx="92" cy="80" rx="22" ry="7" fill="#FFFFFF" opacity="0.16" />

                                    <!-- Perut / Chest Patch -->
                                    <ellipse cx="110" cy="130" rx="34" ry="22" fill="#EFF6FF" opacity="0.95" />
                                    <!-- Mini Checkmark logo di dada -->
                                    <path d="M100 130 L107 137 L121 122"
                                          stroke="{{ $mascotMood === 'celebrate' ? '#F59E0B' : ($mascotMood === 'active' ? '#2563EB' : '#64748B') }}"
                                          stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round" fill="none" />

                                    <!-- Wajah berdasarkan mood -->
                                    @if ($mascotMood === 'sleepy')
                                        <!-- Mata terpejam santai -->
                                        <path d="M80 100 Q88 106 96 100" stroke="#F8FAFC" stroke-width="4" stroke-linecap="round" fill="none" />
                                        <path d="M124 100 Q132 106 140 100" stroke="#F8FAFC" stroke-width="4" stroke-linecap="round" fill="none" />
                                        <path d="M105 110 Q110 113 115 110" stroke="#E2E8F0" stroke-width="3" stroke-linecap="round" fill="none" />
                                    @elseif ($mascotMood === 'active')
                                        <!-- Mata berbinar ceria -->
                                        <circle cx="88" cy="99" r="7" fill="#FFFFFF" />
                                        <circle cx="89.5" cy="99" r="3.6" fill="#0F172A" />
                                        <circle cx="91" cy="97" r="1.4" fill="#FFFFFF" />

                                        <circle cx="132" cy="99" r="7" fill="#FFFFFF" />
                                        <circle cx="130.5" cy="99" r="3.6" fill="#0F172A" />
                                        <circle cx="132" cy="97" r="1.4" fill="#FFFFFF" />

                                        <ellipse cx="75" cy="108" rx="6" ry="3.5" fill="#93C5FD" opacity="0.7" />
                                        <ellipse cx="145" cy="108" rx="6" ry="3.5" fill="#93C5FD" opacity="0.7" />
                                        <path d="M100 108 Q110 118 120 108" stroke="#FFFFFF" stroke-width="3.5" stroke-linecap="round" fill="none" />
                                    @else
                                        <!-- Celebrate: mata melengkung senang + senyum lebar -->
                                        <path d="M79 102 Q88 92 97 102" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" fill="none" />
                                        <path d="M123 102 Q132 92 141 102" stroke="#FFFFFF" stroke-width="4.5" stroke-linecap="round" fill="none" />
                                        <ellipse cx="75" cy="108" rx="6.5" ry="3.5" fill="#FDE68A" opacity="0.7" />
                                        <ellipse cx="145" cy="108" rx="6.5" ry="3.5" fill="#FDE68A" opacity="0.7" />
                                        <path d="M98 108 Q110 122 122 108 Z" fill="#FFFFFF" />
                                    @endif
                                </g>

                                <!-- Efek tambahan sesuai mood -->
                                @if ($mascotMood === 'sleepy')
                                    <text x="158" y="66" class="zzz-1 fill-zinc-400 dark:fill-zinc-500" font-family="JetBrains Mono, monospace" font-size="16" font-weight="700">Z</text>
                                    <text x="174" y="48" class="zzz-2 fill-zinc-400 dark:fill-zinc-500" font-family="JetBrains Mono, monospace" font-size="12" font-weight="700">z</text>
                                @elseif ($mascotMood === 'celebrate')
                                    <circle cx="42" cy="48" r="4" fill="#F59E0B" />
                                    <circle cx="178" cy="44" r="4.5" fill="#10B981" />
                                    <circle cx="190" cy="70" r="3" fill="#3B82F6" />
                                    <circle cx="32" cy="74" r="3" fill="#EC4899" />
                                    <path d="M164 26 L167 34 L175 37 L167 40 L164 48 L161 40 L153 37 L161 34 Z" fill="#FBBF24" />
                                    <path d="M56 30 L58 35 L63 37 L58 39 L56 44 L54 39 L49 37 L54 35 Z" fill="#60A5FA" />
                                @endif
                            </svg>
                        </div>

                        <p class="mt-4 text-center text-xs leading-relaxed text-zinc-600 dark:text-zinc-300">
                            {{ $mascotMessage }}
                        </p>
                    </div>

                    <!-- Statistik Angka Streak -->
                    <div class="mt-5 grid grid-cols-2 gap-3 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                        <div class="rounded-xl bg-zinc-50 p-3 text-center dark:bg-zinc-800/60">
                            <p class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-400">Streak Saat Ini</p>
                            <p class="font-mono-num mt-1 text-2xl font-bold text-blue-600 dark:text-blue-400">
                                {{ $currentStreak }} <span class="text-xs font-semibold text-zinc-500">hari</span>
                            </p>
                        </div>

                        <div class="rounded-xl bg-zinc-50 p-3 text-center dark:bg-zinc-800/60">
                            <p class="text-[11px] font-semibold text-zinc-500 dark:text-zinc-400">Rekor Terbaik</p>
                            <p class="font-mono-num mt-1 text-2xl font-bold text-zinc-900 dark:text-zinc-50">
                                {{ $bestStreak }} <span class="text-xs font-semibold text-zinc-500">hari</span>
                            </p>
                        </div>
                    </div>
                </section>

                <!-- Strip Minggu Ini -->
                <section class="rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-bold text-zinc-900 dark:text-zinc-50">Minggu Ini</h2>
                        <span class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">
                            Hari ini: {{ $todayLabel }}
                        </span>
                    </div>

                    <div class="mt-4 grid grid-cols-7 gap-1.5 text-center">
                        @foreach ($weekDays as $day)
                            <div class="flex flex-col items-center gap-1.5">
                                <span class="text-[11px] font-semibold {{ $day['is_today'] ? 'text-blue-600 dark:text-blue-400' : 'text-zinc-400' }}">
                                    {{ $day['label'] }}
                                </span>
                                <div class="font-mono-num flex h-9 w-9 items-center justify-center rounded-full text-xs font-bold transition
                                    @if ($day['is_active'])
                                        bg-emerald-500 text-white shadow-sm
                                    @elseif ($day['is_today'])
                                        bg-blue-600 text-white ring-4 ring-blue-500/20
                                    @else
                                        bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400
                                    @endif">
                                    {{ $day['day_num'] }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Ringkasan singkat kelas hari ini -->
                    <div class="mt-5 border-t border-zinc-100 pt-4 dark:border-zinc-800">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-xs font-bold text-zinc-700 dark:text-zinc-200">Jadwal Kelas Hari Ini</h3>
                            <form method="POST" action="{{ route('streak.event') }}">
                                @csrf
                                <input type="hidden" name="type" value="schedule">
                                <input type="hidden" name="redirect" value="1">
                                <button type="submit" class="cursor-pointer text-[11px] font-semibold text-blue-600 hover:underline dark:text-blue-400">
                                    Lihat semua →
                                </button>
                            </form>
                        </div>

                        @if ($todaySchedules->isEmpty())
                            <p class="mt-2.5 rounded-xl bg-zinc-50 px-3 py-4 text-center text-xs text-zinc-400 dark:bg-zinc-800/40">
                                Tidak ada jadwal kelas di hari ini.
                            </p>
                        @else
                            <div class="mt-2.5 space-y-2">
                                @foreach ($todaySchedules as $item)
                                    <div class="flex items-center justify-between gap-3 rounded-xl border border-zinc-200/70 bg-zinc-50/70 px-3 py-2.5 dark:border-zinc-800 dark:bg-zinc-800/40">
                                        <div class="min-w-0">
                                            <p class="truncate text-xs font-semibold text-zinc-900 dark:text-zinc-100">
                                                {{ $item->course->name ?? 'Mata Kuliah' }}
                                            </p>
                                            @if ($item->room)
                                                <p class="text-[11px] text-zinc-500 dark:text-zinc-400">📍 {{ $item->room }}</p>
                                            @endif
                                        </div>
                                        <span class="font-mono-num shrink-0 rounded bg-blue-100 px-2 py-0.5 text-[10px] font-bold text-blue-700 dark:bg-blue-950/70 dark:text-blue-300">
                                            {{ $item->start_time }}–{{ $item->end_time }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </section>
            </div>

            <!-- KOLOM KANAN: Profil Level + XP Bar + Daily Quest -->
            <div class="space-y-6 lg:col-span-7">
                <!-- Panel Level & XP -->
                <section class="rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex min-w-0 items-center gap-3.5">
                            <a href="{{ route('profile.edit') }}" title="Atur foto & profil"
                               class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-blue-600 text-base font-bold text-white shadow-sm transition hover:opacity-90">
                                @if ($streakAvatarUrl)
                                    <img src="{{ $streakAvatarUrl }}"
                                         alt="Foto {{ $streakUser->name }}"
                                         class="h-full w-full object-cover object-top">
                                @else
                                    {{ $streakInitials }}
                                @endif
                            </a>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-bold text-zinc-900 dark:text-zinc-50">
                                    {{ $streakUser->name }}
                                </p>
                                <div class="mt-1 flex items-center gap-2">
                                    <span class="rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide {{ $badgeTone }}">
                                        {{ $levelInfo['name'] }}
                                    </span>
                                    <span class="font-mono-num text-xs font-bold text-zinc-600 dark:text-zinc-300">
                                        {{ number_format($totalXp, 0, ',', '.') }} XP
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-[11px] font-medium text-zinc-500 dark:text-zinc-400">XP Hari Ini</p>
                            <p class="font-mono-num text-lg font-bold text-emerald-600 dark:text-emerald-400">
                                +{{ $todayLog->xp_earned }} XP
                            </p>
                        </div>
                    </div>

                    <!-- Progress Bar Level -->
                    <div class="mt-5">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-zinc-700 dark:text-zinc-300">{{ $levelInfo['name'] }}</span>
                            @if ($levelInfo['next_name'])
                                <span class="text-zinc-500 dark:text-zinc-400">
                                    {{ number_format($levelInfo['xp_to_next'], 0, ',', '.') }} XP lagi ke {{ $levelInfo['next_name'] }}
                                </span>
                            @else
                                <span class="text-blue-600 dark:text-blue-400">Level Maksimal</span>
                            @endif
                        </div>

                        <div class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-zinc-100 dark:bg-zinc-800">
                            <div class="h-full rounded-full bg-blue-600 transition-all duration-500"
                                 style="width: {{ $levelInfo['progress_percent'] }}%"></div>
                        </div>
                    </div>
                </section>

                <!-- Panel Daily Quest -->
                <section class="rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
                    <div class="flex items-center justify-between gap-2 border-b border-zinc-100 pb-4 dark:border-zinc-800">
                        <div>
                            <h2 class="text-sm font-bold text-zinc-900 dark:text-zinc-50">Daily Quest</h2>
                            <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                Reset otomatis setiap pukul 00:00 WIB.
                            </p>
                        </div>
                        <span class="font-mono-num rounded-lg bg-zinc-100 px-2.5 py-1 text-xs font-bold text-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                            {{ $claimedCount }} / {{ $totalQuestCount }}
                        </span>
                    </div>

                    <div class="mt-4 space-y-3">
                        @foreach ($quests as $quest)
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border p-4 transition
                                @if ($quest['claimed'])
                                    border-emerald-200/70 bg-emerald-50/50 dark:border-emerald-900/50 dark:bg-emerald-950/20
                                @elseif ($quest['unlocked'])
                                    border-blue-200 bg-blue-50/40 dark:border-blue-900/60 dark:bg-blue-950/20
                                @else
                                    border-zinc-200/80 bg-zinc-50/60 dark:border-zinc-800 dark:bg-zinc-800/30
                                @endif">
                                <div class="flex min-w-0 flex-1 items-start gap-3">
                                    <!-- Ikon status / XP badge -->
                                    @if ($quest['claimed'])
                                        <span class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-emerald-500 text-xs font-bold text-white">
                                            ✓
                                        </span>
                                    @else
                                        <span class="font-mono-num mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-[11px] font-bold
                                            {{ $quest['unlocked'] ? 'bg-amber-400 text-amber-950' : 'bg-zinc-200 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300' }}">
                                            +{{ $quest['xp'] }}
                                        </span>
                                    @endif

                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold {{ $quest['claimed'] ? 'text-emerald-800 line-through dark:text-emerald-300' : 'text-zinc-900 dark:text-zinc-100' }}">
                                            {{ $quest['title'] }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                                            {{ $quest['description'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="shrink-0">
                                    @if ($quest['claimed'])
                                        <span class="inline-block rounded-lg bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700 dark:bg-emerald-950/70 dark:text-emerald-300">
                                            Diklaim
                                        </span>
                                    @elseif ($quest['unlocked'])
                                        <form method="POST" action="{{ route('streak.claim') }}">
                                            @csrf
                                            <input type="hidden" name="quest" value="{{ $quest['key'] }}">
                                            <button type="submit"
                                                    class="cursor-pointer rounded-lg bg-blue-600 px-4 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-blue-700">
                                                Klaim
                                            </button>
                                        </form>
                                    @elseif ($quest['key'] === 'check_schedule')
                                        <form method="POST" action="{{ route('streak.event') }}">
                                            @csrf
                                            <input type="hidden" name="type" value="schedule">
                                            <input type="hidden" name="redirect" value="1">
                                            <button type="submit"
                                                    class="cursor-pointer rounded-lg border border-zinc-300 bg-white px-3 py-1.5 text-xs font-semibold text-zinc-700 transition hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200 dark:hover:bg-zinc-700">
                                                Buka Jadwal
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('dashboard') }}"
                                           class="inline-block rounded-lg border border-zinc-200 bg-zinc-100 px-3 py-1.5 text-xs font-semibold text-zinc-500 transition hover:bg-zinc-200 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                                            Ke Dashboard
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-4 rounded-xl bg-zinc-50 px-3.5 py-2.5 text-[11px] leading-relaxed text-zinc-500 dark:bg-zinc-800/40 dark:text-zinc-400">
                        Hari dihitung aktif pada kalender streak ketika minimal satu misi sudah diklaim atau ada tugas, sub-tugas, maupun sesi fokus yang dicatat atau diselesaikan pada tanggal tersebut (zona waktu WIB).
                    </p>
                </section>
            </div>
        </div>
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