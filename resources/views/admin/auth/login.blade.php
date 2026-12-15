<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk Panel Admin — VisitAceh Guide</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif
</head>
<body class="min-h-screen bg-[#F4F6F4] text-[#1E2A26] antialiased flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="mb-6 flex items-center justify-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#1F5E4D] text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.35-7-10a7 7 0 1 1 14 0c0 5.65-7 10-7 10Z" />
                    <circle cx="12" cy="11" r="2.2" />
                </svg>
            </span>
            <div>
                <span class="block font-serif text-xl font-semibold text-[#1E2A26]">VisitAceh Guide</span>
                <span class="block font-mono text-[10px] tracking-[0.12em] text-[#5A6B64] uppercase">Panel Administrator</span>
            </div>
        </div>

        <div class="rounded-xl border border-[#DCE4DF] bg-white p-6 sm:p-8">
            <h1 class="font-serif text-2xl font-semibold text-[#1E2A26]">Login Admin</h1>
            <p class="mt-1 text-xs leading-relaxed text-[#5A6B64]">
                Masuk untuk mengelola data destinasi, fasilitas publik, akses jalan, dan panduan wisata Aceh.
            </p>

            @if (session('status'))
                <div class="mt-4 rounded-lg border border-[#C6DAD0] border-l-4 border-l-[#1F5E4D] bg-[#EDF2EF] px-3.5 py-2.5 text-xs font-medium text-[#1E2A26]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-[#F1D2D0] border-l-4 border-l-[#9E3F3B] bg-[#FDF3F2] px-3.5 py-2.5 text-xs font-medium text-[#9E3F3B]">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('admin.login.store') }}" method="POST" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">Email Admin</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="admin@visitaceh.id"
                        class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password" class="mb-1.5 block font-mono text-[11px] font-semibold tracking-wider text-[#5A6B64] uppercase">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                    >
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-[#5A6B64] cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-[#B7C4BD] text-[#1F5E4D] focus:ring-[#1F5E4D]">
                    <span>Ingat sesi login saya</span>
                </label>

                <button
                    type="submit"
                    class="min-h-[42px] w-full rounded-lg bg-[#1F5E4D] px-4 py-2.5 text-xs font-semibold tracking-wide text-white uppercase transition hover:bg-[#184B3D] cursor-pointer"
                >
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="mt-5 text-center text-xs text-[#5A6B64]">
            <a href="{{ route('destinations.index') }}" class="font-semibold text-[#1F5E4D] hover:underline">
                &larr; Kembali ke Direktori Pengunjung
            </a>
        </p>
    </div>
</body>
</html>
