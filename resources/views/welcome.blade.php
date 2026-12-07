<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>tuntas.id — Ruang Kerja Tugas Mahasiswa & Pelajar</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='200' y1='124' x2='350' y2='340' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23FFFFFF'/%3E%3Cstop offset='100%25' stop-color='%2393C5FD'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='16' y='16' width='480' height='480' rx='124' fill='%2318181B'/%3E%3Crect x='20' y='20' width='472' height='472' rx='120' stroke='%2327272A' stroke-width='6'/%3E%3Cpath d='M204 124V296C204 334 232 354 268 330L348 268' stroke='url(%23g)' stroke-width='48' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M152 204H276' stroke='%23FFFFFF' stroke-width='48' stroke-linecap='round'/%3E%3Ccircle cx='364' cy='344' r='28' fill='%233B82F6'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-grid {
            background-size: 32px 32px;
            background-image: linear-gradient(to right, rgba(24, 24, 27, 0.035) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(24, 24, 27, 0.035) 1px, transparent 1px);
        }
    </style>
</head>
<body class="flex min-h-screen flex-col justify-between bg-[#FAFAFA] bg-grid text-zinc-900 antialiased selection:bg-blue-600 selection:text-white">

    <!-- Navbar -->
    <header class="border-b border-zinc-200/80 bg-white/85 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <svg class="h-8 w-8 shrink-0" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="navMonoGrad" x1="200" y1="124" x2="350" y2="340" gradientUnits="userSpaceOnUse">
                            <stop offset="0%" stop-color="#FFFFFF" />
                            <stop offset="100%" stop-color="#93C5FD" />
                        </linearGradient>
                    </defs>
                    <rect x="16" y="16" width="480" height="480" rx="124" fill="#18181B" />
                    <rect x="20" y="20" width="472" height="472" rx="120" stroke="#27272A" stroke-width="6" />
                    <path d="M204 124V296C204 334 232 354 268 330L348 268" stroke="url(#navMonoGrad)" stroke-width="48" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M152 204H276" stroke="#FFFFFF" stroke-width="48" stroke-linecap="round" />
                    <circle cx="364" cy="344" r="28" fill="#3B82F6" />
                </svg>
                <span class="text-lg font-bold tracking-tight text-zinc-900">
                    tuntas<span class="text-blue-600">.id</span>
                </span>
            </a>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}"
                   class="rounded-lg px-4 py-2 text-sm font-semibold text-zinc-600 transition hover:bg-zinc-100 hover:text-zinc-900">
                    Masuk
                </a>
                <a href="{{ route('register') }}"
                   class="rounded-lg bg-zinc-900 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-zinc-800">
                    Daftar Gratis
                </a>
            </div>
        </div>
    </header>

    <!-- Main Hero & Features -->
    <main class="relative flex-1 overflow-hidden">
        <div class="pointer-events-none absolute left-1/2 top-8 -z-10 h-80 w-[640px] -translate-x-1/2 rounded-full bg-blue-500/10 blur-3xl"></div>

        <section class="mx-auto max-w-5xl px-6 py-16 text-center sm:py-20">
            <div class="inline-flex items-center gap-2 rounded-full border border-zinc-200 bg-white px-3.5 py-1.5 text-xs font-semibold text-zinc-700 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                <span>Dirancang untuk Pelajar & Mahasiswa</span>
            </div>

            <h1 class="mx-auto mt-6 max-w-2xl text-4xl font-extrabold tracking-tight text-zinc-900 sm:text-5xl sm:leading-[1.15]">
                Kelola tugas kuliah tanpa drama
                <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">kejar deadline.</span>
            </h1>

            <p class="mx-auto mt-5 max-w-xl text-base leading-relaxed text-zinc-600">
                Ruang kerja minimalis untuk mengelompokkan mata kuliah, menyaring tugas mendesak lewat <strong>Panic Mode</strong>, dan menjaga fokus belajar dengan timer Pomodoro bawaan.
            </p>

            <!-- CTA Buttons -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <a href="{{ route('register') }}"
                   class="rounded-xl bg-blue-600 px-7 py-3.5 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                    Mulai Sekarang
                </a>
                <a href="{{ route('login') }}"
                   class="rounded-xl border border-zinc-200 bg-white px-7 py-3.5 text-sm font-semibold text-zinc-800 shadow-sm transition hover:bg-zinc-50">
                    Masuk ke Akun
                </a>
            </div>

            <!-- 3 Feature Cards -->
            <div class="mt-16 grid grid-cols-1 gap-5 text-left sm:grid-cols-3">
                <div class="rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-red-50 text-sm font-bold text-red-600">!</div>
                    <h2 class="mt-4 text-base font-bold text-zinc-900">Panic Mode (< 48 Jam)</h2>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-500">
                        Sembunyikan tugas jangka panjang dalam satu klik agar kamu fokus menuntaskan tugas dengan tenggat paling kritis.
                    </p>
                </div>

                <div class="rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-sm font-bold text-emerald-600">⚡</div>
                    <h2 class="mt-4 text-base font-bold text-zinc-900">Filter Level Energi</h2>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-500">
                        Pilih tugas <em>Ringan</em> saat lelah sepulang kuliah, atau kerjakan tugas <em>Berat</em> saat pikiran masih segar.
                    </p>
                </div>

                <div class="rounded-2xl border border-zinc-200/80 bg-white p-6 shadow-sm">
                    <div class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-sm font-bold text-blue-600">WA</div>
                    <h2 class="mt-4 text-base font-bold text-zinc-900">Salin ke Format WhatsApp</h2>
                    <p class="mt-2 text-xs leading-relaxed text-zinc-500">
                        Ubah daftar tugas aktif menjadi ringkasan teks rapi siap tempel ke grup kelas atau grup tugas kelompok.
                    </p>
                </div>
            </div>
        </section>
    </main>

    <!-- Minimal Footer -->
    <footer class="border-t border-zinc-200/70 bg-white py-5 text-center text-xs text-zinc-400">
        tuntas.id — Ruang kerja tugas untuk pelajar & mahasiswa.
    </footer>

</body>
</html>