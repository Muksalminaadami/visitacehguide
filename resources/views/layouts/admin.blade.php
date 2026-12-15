<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Panel Admin — VisitAceh Guide')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endif

    @stack('styles')
</head>
<body class="min-h-screen bg-[#F4F6F4] text-[#1E2A26] antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 border-b border-[#DCE4DF] bg-white/95 backdrop-blur-md">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <div class="flex items-center gap-7">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#1F5E4D] text-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.35-7-10a7 7 0 1 1 14 0c0 5.65-7 10-7 10Z" />
                                <circle cx="12" cy="11" r="2.2" />
                            </svg>
                        </span>
                        <span class="leading-tight">
                            <span class="block font-serif text-base font-semibold text-[#1E2A26]">VisitAceh Admin</span>
                            <span class="block font-mono text-[10px] tracking-[0.12em] text-[#5A6B64] uppercase">Manajemen Data Wisata</span>
                        </span>
                    </a>

                    <nav class="hidden items-center gap-5 text-sm font-medium text-[#5A6B64] md:flex">
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="border-b-2 py-1 transition {{ request()->routeIs('admin.dashboard') ? 'border-[#1F5E4D] font-semibold text-[#1E2A26]' : 'border-transparent hover:text-[#1E2A26]' }}"
                        >
                            Dashboard
                        </a>
                        <a
                            href="{{ route('admin.destinations.index') }}"
                            class="border-b-2 py-1 transition {{ request()->routeIs('admin.destinations.*') ? 'border-[#1F5E4D] font-semibold text-[#1E2A26]' : 'border-transparent hover:text-[#1E2A26]' }}"
                        >
                            Kelola Destinasi
                        </a>
                    </nav>
                </div>

                <div class="flex items-center gap-2.5">
                    <a
                        href="{{ route('destinations.index') }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="hidden rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-1.5 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D] sm:inline-flex"
                    >
                        Web Publik &nearr;
                    </a>

                    <div class="hidden text-right sm:block">
                        <p class="text-xs font-semibold text-[#1E2A26]">{{ auth()->user()?->name }}</p>
                        <p class="font-mono text-[10px] text-[#5A6B64]">{{ auth()->user()?->email }}</p>
                    </div>

                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="min-h-[38px] rounded-lg border border-[#DCE4DF] bg-white px-3 py-1.5 text-xs font-semibold text-[#9E3F3B] transition hover:border-[#9E3F3B] hover:bg-[#FDF3F2] cursor-pointer"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </div>

            <div class="flex items-center gap-3 border-t border-[#E8EEEA] px-4 py-2 text-xs font-medium md:hidden">
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-md px-2.5 py-1 {{ request()->routeIs('admin.dashboard') ? 'bg-[#E6F0EC] font-semibold text-[#1F5E4D]' : 'text-[#5A6B64]' }}"
                >
                    Dashboard
                </a>
                <a
                    href="{{ route('admin.destinations.index') }}"
                    class="rounded-md px-2.5 py-1 {{ request()->routeIs('admin.destinations.*') ? 'bg-[#E6F0EC] font-semibold text-[#1F5E4D]' : 'text-[#5A6B64]' }}"
                >
                    Kelola Destinasi
                </a>
                <a href="{{ route('destinations.index') }}" class="ml-auto font-semibold text-[#1F5E4D]">Web Publik &nearr;</a>
            </div>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
            @if (session('status'))
                <div class="mb-6 rounded-lg border border-[#C6DAD0] border-l-4 border-l-[#1F5E4D] bg-white px-4 py-3 text-sm font-medium text-[#1E2A26]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-lg border border-[#F1D2D0] border-l-4 border-l-[#9E3F3B] bg-[#FDF3F2] p-4 text-sm text-[#7A2D2B]">
                    <p class="font-bold">Periksa kembali data yang Anda masukkan:</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
