<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pengaturan Profil — tuntas.id</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 512 512' fill='none'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='200' y1='124' x2='350' y2='340' gradientUnits='userSpaceOnUse'%3E%3Cstop offset='0%25' stop-color='%23FFFFFF'/%3E%3Cstop offset='100%25' stop-color='%2393C5FD'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect x='16' y='16' width='480' height='480' rx='124' fill='%2318181B'/%3E%3Crect x='20' y='20' width='472' height='472' rx='120' stroke='%2327272A' stroke-width='6'/%3E%3Cpath d='M204 124V296C204 334 232 354 268 330L348 268' stroke='url(%23g)' stroke-width='48' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M152 204H276' stroke='%23FFFFFF' stroke-width='48' stroke-linecap='round'/%3E%3Ccircle cx='364' cy='344' r='28' fill='%233B82F6'/%3E%3C/svg%3E">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-mono-id { font-family: 'JetBrains Mono', monospace; }
        #delete-modal {
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, visibility 0.2s ease;
        }
        #delete-modal.is-open {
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
<body class="min-h-full overflow-x-clip bg-[#F4F5F7] text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-50">
    @php
        $avatarUrl = $user->getAvatarUrl();
        $initials = $user->getInitials();
    @endphp

    <!-- Header Sticky -->
    <header class="sticky top-0 z-30 border-b border-zinc-200 bg-white/95 backdrop-blur-sm dark:border-zinc-800 dark:bg-zinc-900/95">
        <div class="mx-auto flex max-w-3xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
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

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-zinc-200 px-3 py-1.5 text-xs font-medium text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:border-zinc-700 dark:text-zinc-400 dark:hover:bg-zinc-800 dark:hover:text-zinc-100">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <!-- Banner Status Sukses -->
        @if (session('status') === 'profile-updated')
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                Profil berhasil diperbarui.
            </div>
        @elseif (session('status') === 'password-updated')
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-xs font-semibold text-emerald-700 dark:border-emerald-900/60 dark:bg-emerald-950/50 dark:text-emerald-300">
                Password berhasil diperbarui.
            </div>
        @endif

        <!-- ==================== KARTU MAHASISWA DIGITAL (KTM) ==================== -->
        <section aria-label="Kartu Mahasiswa Digital">
            <div class="relative mx-auto w-full max-w-xl overflow-hidden rounded-2xl border border-zinc-700/80 bg-gradient-to-br from-slate-900 via-zinc-900 to-blue-950 p-5 text-white shadow-xl sm:p-6">
                <!-- Ornamen cahaya lembut di sudut kartu -->
                <div class="pointer-events-none absolute -right-14 -top-14 h-44 w-44 rounded-full bg-blue-500/20 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-10 h-40 w-40 rounded-full bg-indigo-500/15 blur-2xl"></div>

                <!-- Header Kartu -->
                <div class="relative flex items-start justify-between gap-3 border-b border-white/10 pb-3.5">
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-300">
                            Kartu Mahasiswa Digital
                        </p>
                        <p class="mt-0.5 truncate text-sm font-semibold text-white">
                            {{ $user->institution ?: 'Belum mengatur sekolah / kampus' }}
                        </p>
                    </div>
                    <span class="shrink-0 rounded-lg border border-white/15 bg-white/5 px-2.5 py-1 text-xs font-bold tracking-tight">
                        tuntas<span class="text-blue-400">.id</span>
                    </span>
                </div>

                <!-- Isi Kartu: Foto 3:4 + Identitas -->
                <div class="relative mt-4 flex flex-col items-center gap-4 sm:flex-row sm:items-stretch sm:gap-5">
                    <!-- Bingkai Foto (klik langsung untuk pilih foto) -->
                    <label for="avatar-input" title="Klik untuk ganti foto kartu"
                           class="group relative aspect-[3/4] w-28 shrink-0 cursor-pointer overflow-hidden rounded-xl border-2 border-white/20 bg-gradient-to-br from-blue-600 to-indigo-700 shadow-lg sm:w-32">
                        @if($avatarUrl)
                            <img id="ktm-avatar-preview"
                                 src="{{ $avatarUrl }}"
                                 data-original-src="{{ $avatarUrl }}"
                                 alt="Foto {{ $user->name }}"
                                 class="h-full w-full object-cover">
                            <span id="ktm-avatar-initials"
                                  class="hidden h-full w-full items-center justify-center text-3xl font-bold tracking-wider text-white">
                                {{ $initials }}
                            </span>
                        @else
                            <img id="ktm-avatar-preview"
                                 data-original-src=""
                                 alt="Preview foto"
                                 class="hidden h-full w-full object-cover">
                            <span id="ktm-avatar-initials"
                                  class="flex h-full w-full items-center justify-center text-3xl font-bold tracking-wider text-white">
                                {{ $initials }}
                            </span>
                        @endif

                        <span class="absolute inset-x-0 bottom-0 bg-black/65 py-1 text-center text-[10px] font-semibold text-white opacity-95 backdrop-blur-sm transition group-hover:bg-blue-600/90">
                            Ubah Foto
                        </span>
                    </label>

                    <!-- Data Identitas -->
                    <div class="flex min-w-0 flex-1 flex-col justify-between text-center sm:text-left">
                        <div>
                            <h1 class="break-words text-lg font-bold leading-tight tracking-tight text-white sm:text-xl">
                                {{ $user->name }}
                            </h1>
                            <p class="font-mono-id mt-1 text-xs font-semibold tracking-wider text-blue-300">
                                {{ $user->student_id ?: 'NIM / NIS belum diisi' }}
                            </p>
                            <p class="mt-2 break-words text-xs text-zinc-300">
                                {{ $user->major ?: 'Kelas / Jurusan / Semester belum diatur' }}
                            </p>

                            @if($user->bio)
                                <p class="mt-3 line-clamp-2 border-l-2 border-blue-400/70 pl-2.5 text-left text-xs italic text-zinc-300">
                                    "{{ $user->bio }}"
                                </p>
                            @endif
                        </div>

                        <!-- Strip Bawah Kartu -->
                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 border-t border-white/10 pt-2.5 sm:justify-between">
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-wider text-emerald-300">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                Aktif
                            </span>
                            <span class="font-mono-id text-[10px] tracking-widest text-zinc-400">
                                ID #{{ str_pad((string) $user->id, 4, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Form 1: Informasi Profil -->
        <section class="rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-6">
            <div>
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Informasi Profil</h2>
                <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                    Perbarui foto kartu, identitas akun, asal sekolah/kampus, dan nomor WhatsApp untuk tombol Kirim ke WA.
                </p>
            </div>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <form id="send-verification" method="POST" action="{{ route('verification.send') }}">
                    @csrf
                </form>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf
                @method('patch')

                <!-- Upload Foto Kartu Mahasiswa -->
                <div class="rounded-xl border border-dashed border-zinc-300 bg-zinc-50/70 p-3.5 dark:border-zinc-700 dark:bg-zinc-800/40">
                    <label for="avatar-input" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                        Foto Kartu Mahasiswa <span class="font-normal text-zinc-400">(JPG/PNG/WebP, maks. 2 MB)</span>
                    </label>
                    <div class="mt-2 flex flex-wrap items-center gap-3">
                        <input id="avatar-input" name="avatar" type="file"
                               accept="image/jpeg,image/png,image/webp"
                               onchange="tuntasPreviewAvatar(this)"
                               class="block w-full max-w-xs text-xs text-zinc-500 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-blue-700 dark:text-zinc-300">

                        @if($user->avatar)
                            <label class="inline-flex cursor-pointer items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400">
                                <input id="remove-avatar-checkbox" type="checkbox" name="remove_avatar" value="1"
                                       onchange="tuntasToggleRemoveAvatar(this)"
                                       class="rounded border-zinc-300 text-red-600 focus:ring-red-500 dark:border-zinc-600 dark:bg-zinc-800">
                                Hapus foto saat ini
                            </label>
                        @endif
                    </div>
                    <p class="mt-1.5 text-[11px] text-zinc-400">
                        Klik foto di kartu atas atau pilih file di sini, lalu tekan <strong>Simpan Profil</strong> untuk menyimpan perubahan.
                    </p>
                    @error('avatar')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="name" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Nama Lengkap</label>
                        <input id="name" name="name" type="text" required autocomplete="name"
                               value="{{ old('name', $user->name) }}"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Email</label>
                        <input id="email" name="email" type="email" required autocomplete="email"
                               value="{{ old('email', $user->email) }}"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <p class="mt-1.5 text-[11px] text-amber-600 dark:text-amber-400">
                                Email belum diverifikasi.
                                <button form="send-verification" class="underline hover:text-amber-700">Kirim ulang link verifikasi.</button>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="whatsapp_number" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            Nomor WhatsApp <span class="font-normal text-zinc-400">(opsional)</span>
                        </label>
                        <input id="whatsapp_number" name="whatsapp_number" type="tel" autocomplete="tel"
                               value="{{ old('whatsapp_number', $user->whatsapp_number) }}"
                               placeholder="Contoh: 081234567890"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        <p class="mt-1 text-[11px] text-zinc-400">
                            Spasi/tanda hubung dibersihkan, awalan <code class="rounded bg-zinc-100 px-1 dark:bg-zinc-800">08</code> jadi <code class="rounded bg-zinc-100 px-1 dark:bg-zinc-800">628</code>.
                        </p>
                        @error('whatsapp_number')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="student_id" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            NIM / NIS <span class="font-normal text-zinc-400">(opsional)</span>
                        </label>
                        <input id="student_id" name="student_id" type="text" maxlength="50"
                               value="{{ old('student_id', $user->student_id) }}"
                               placeholder="Contoh: 2403071"
                               class="font-mono-id mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        <p class="mt-1 text-[11px] text-zinc-400">
                            Ditampilkan di kartu mahasiswa digital bagian atas.
                        </p>
                        @error('student_id')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="institution" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            Sekolah / Kampus <span class="font-normal text-zinc-400">(opsional)</span>
                        </label>
                        <input id="institution" name="institution" type="text" autocomplete="organization"
                               value="{{ old('institution', $user->institution) }}"
                               placeholder="Contoh: SMA Negeri / Universitas"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @error('institution')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="major" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                            Kelas / Jurusan / Semester <span class="font-normal text-zinc-400">(opsional)</span>
                        </label>
                        <input id="major" name="major" type="text"
                               value="{{ old('major', $user->major) }}"
                               placeholder="Contoh: XI IPA / Informatika - Sem 3"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @error('major')
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="bio" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                        Bio / Target Belajar Singkat <span class="font-normal text-zinc-400">(opsional)</span>
                    </label>
                    <textarea id="bio" name="bio" rows="3" maxlength="300"
                              placeholder="Contoh: Fokus nyicil tugas tiap sore biar nggak begadang."
                              class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end pt-1">
                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-blue-700 sm:w-auto">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </section>

        <!-- Form 2: Ganti Password -->
        <section class="rounded-2xl border border-zinc-200/80 bg-white p-5 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 sm:p-6">
            <div>
                <h2 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Ganti Password</h2>
                <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                    Gunakan password yang kuat dan unik agar akun tetap aman.
                </p>
            </div>

            <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('put')

                <div>
                    <label for="update_password_current_password" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Password Saat Ini</label>
                    <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                           class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                    @if ($errors->updatePassword->has('current_password'))
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $errors->updatePassword->first('current_password') }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="update_password_password" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Password Baru</label>
                        <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @if ($errors->updatePassword->has('password'))
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $errors->updatePassword->first('password') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="update_password_password_confirmation" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Ulangi Password Baru</label>
                        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                               class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                        @if ($errors->updatePassword->has('password_confirmation'))
                            <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center justify-end pt-1">
                    <button type="submit"
                            class="w-full rounded-lg bg-zinc-900 px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-zinc-800 dark:bg-zinc-700 dark:hover:bg-zinc-600 sm:w-auto">
                        Perbarui Password
                    </button>
                </div>
            </form>
        </section>

        <!-- Form 3: Hapus Akun -->
        <section class="rounded-2xl border border-red-200 bg-white p-5 shadow-sm dark:border-red-900/50 dark:bg-zinc-900 sm:p-6">
            <div>
                <h2 class="text-base font-bold text-red-600 dark:text-red-400">Hapus Akun</h2>
                <p class="mt-0.5 text-xs text-zinc-500 dark:text-zinc-400">
                    Setelah akun dihapus, seluruh mata kuliah, tugas, dan pengaturan akan terhapus permanen.
                </p>
            </div>

            <div class="mt-4">
                <button type="button" onclick="openDeleteModal()"
                        class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100 dark:border-red-900/60 dark:bg-red-950/50 dark:text-red-400 dark:hover:bg-red-950 sm:w-auto">
                    Hapus Akun Permanen
                </button>
            </div>
        </section>
    </main>

    <!-- Modal Konfirmasi Hapus Akun -->
    <div id="delete-modal" onclick="if (event.target === this) closeDeleteModal()"
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 {{ $errors->userDeletion->isNotEmpty() ? 'is-open' : '' }}">
        <div class="w-full max-w-sm rounded-2xl bg-white p-6 shadow-xl dark:border dark:border-zinc-800 dark:bg-zinc-900">
            <h3 class="text-base font-bold text-zinc-900 dark:text-zinc-50">Yakin hapus akun?</h3>
            <p class="mt-1.5 text-xs leading-relaxed text-zinc-500 dark:text-zinc-400">
                Masukkan password saat ini untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="delete_password" class="block text-xs font-semibold text-zinc-700 dark:text-zinc-300">Password</label>
                    <input id="delete_password" name="password" type="password" required placeholder="Masukkan password kamu"
                           class="mt-1.5 w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/20 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-100">
                    @if ($errors->userDeletion->has('password'))
                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" onclick="closeDeleteModal()"
                            class="rounded-lg px-3 py-2 text-xs font-medium text-zinc-500 hover:bg-zinc-100 dark:hover:bg-zinc-800">
                        Batal
                    </button>
                    <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-xs font-semibold text-white hover:bg-red-700">
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        window.tuntasToggleTheme = function () {
            var isDark = document.documentElement.classList.contains('dark');
            var nextMode = isDark ? 'light' : 'dark';
            document.documentElement.classList.toggle('dark', nextMode === 'dark');
            try {
                localStorage.setItem('tuntas_theme', nextMode);
            } catch (e) {}
        };

        window.tuntasPreviewAvatar = function (input) {
            var preview = document.getElementById('ktm-avatar-preview');
            var initials = document.getElementById('ktm-avatar-initials');
            var removeCheckbox = document.getElementById('remove-avatar-checkbox');
            if (!input.files || !input.files[0] || !preview || !initials) return;

            if (removeCheckbox) {
                removeCheckbox.checked = false;
            }

            var reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('hidden');
                initials.classList.add('hidden');
                initials.classList.remove('flex');
            };
            reader.readAsDataURL(input.files[0]);
        };

        window.tuntasToggleRemoveAvatar = function (checkbox) {
            var preview = document.getElementById('ktm-avatar-preview');
            var initials = document.getElementById('ktm-avatar-initials');
            var fileInput = document.getElementById('avatar-input');
            if (!preview || !initials) return;

            if (checkbox.checked) {
                if (fileInput) fileInput.value = '';
                preview.classList.add('hidden');
                initials.classList.remove('hidden');
                initials.classList.add('flex');
            } else {
                var originalSrc = preview.getAttribute('data-original-src');
                if (originalSrc) {
                    preview.src = originalSrc;
                    preview.classList.remove('hidden');
                    initials.classList.add('hidden');
                    initials.classList.remove('flex');
                }
            }
        };

        window.openDeleteModal = function () {
            document.getElementById('delete-modal')?.classList.add('is-open');
        };

        window.closeDeleteModal = function () {
            document.getElementById('delete-modal')?.classList.remove('is-open');
        };

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                window.closeDeleteModal();
            }
        });
    </script>
</body>
</html>