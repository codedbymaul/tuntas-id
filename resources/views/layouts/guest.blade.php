<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk — tuntas.id</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='200' y1='124' x2='350' y2='340' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23FFFFFF'/%3E%3Cstop offset='100%25' stop-color='%2393C5FD'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='16' y='16' width='480' height='480' rx='124' fill='%2318181B'/%3E%3Crect x='20' y='20' width='472' height='472' rx='120' stroke='%2327272A' stroke-width='6'/%3E%3Cpath d='M204 124V296C204 334 232 354 268 330L348 268' stroke='url(%23g)' stroke-width='48' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M152 204H276' stroke='%23FFFFFF' stroke-width='48' stroke-linecap='round'/%3E%3Ccircle cx='364' cy='344' r='28' fill='%233B82F6'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-grid {
            background-size: 32px 32px;
            background-image: linear-gradient(to right, rgba(24, 24, 27, 0.04) 1px, transparent 1px),
                              linear-gradient(to bottom, rgba(24, 24, 27, 0.04) 1px, transparent 1px);
        }
    </style>
</head>
<body class="min-h-screen bg-[#FAFAFA] bg-grid text-zinc-900 antialiased">
    <div class="relative flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <!-- Ambient Glow -->
        <div class="pointer-events-none absolute top-1/4 -z-10 h-64 w-96 rounded-full bg-blue-500/10 blur-3xl"></div>

        <!-- Logo Brand -->
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <svg class="h-10 w-10 shrink-0 shadow-md rounded-xl" viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="authMonoGrad" x1="200" y1="124" x2="350" y2="340" gradientUnits="userSpaceOnUse">
                        <stop offset="0%" stop-color="#FFFFFF" />
                        <stop offset="100%" stop-color="#93C5FD" />
                    </linearGradient>
                </defs>
                <rect x="16" y="16" width="480" height="480" rx="124" fill="#18181B" />
                <rect x="20" y="20" width="472" height="472" rx="120" stroke="#27272A" stroke-width="6" />
                <path d="M204 124V296C204 334 232 354 268 330L348 268" stroke="url(#authMonoGrad)" stroke-width="48" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M152 204H276" stroke="#FFFFFF" stroke-width="48" stroke-linecap="round" />
                <circle cx="364" cy="344" r="28" fill="#3B82F6" />
            </svg>
            <span class="text-2xl font-bold tracking-tight text-zinc-900">
                tuntas<span class="text-blue-600">.id</span>
            </span>
        </a>

        <p class="mt-2 text-xs font-medium text-zinc-500">Ruang kerja tugas kuliah tanpa drama deadline</p>

        <!-- Auth Card -->
        <div class="mt-6 w-full max-w-md rounded-2xl border border-zinc-200/90 bg-white px-7 py-7 shadow-xl shadow-zinc-900/5">
            {{ $slot }}
        </div>

        <a href="{{ route('home') }}" class="mt-6 text-xs font-medium text-zinc-400 transition hover:text-zinc-700">
            ← Kembali ke halaman utama
        </a>
    </div>
</body>
</html>