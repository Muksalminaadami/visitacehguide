<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'VisitAceh Guide — Panduan Wisata Praktis Aceh')</title>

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
<body class="min-h-screen bg-[#F4F6F4] text-[#1E2A26] antialiased flex flex-col selection:bg-[#1F5E4D] selection:text-white">
    @php
        $summary = $bookmarkSummary ?? [
            'bookmarkIds' => [],
            'bookmarkedDestinations' => collect(),
            'totalEstimatedTicket' => 0,
            'formattedTotalEstimatedTicket' => 'Rp 0',
        ];
        $bookmarkCount = count($summary['bookmarkIds']);
    @endphp

    <header class="sticky top-0 z-40 border-b border-[#DCE4DF] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 py-3 sm:px-6 lg:px-8">
            <a href="{{ route('destinations.index') }}" class="flex min-w-0 items-center gap-3 group">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#1F5E4D] text-white transition group-hover:bg-[#184B3D]">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-7-4.35-7-10a7 7 0 1 1 14 0c0 5.65-7 10-7 10Z" />
                        <circle cx="12" cy="11" r="2.2" />
                    </svg>
                </span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate font-serif text-base font-semibold tracking-tight text-[#1E2A26] sm:text-lg">VisitAceh Guide</span>
                    <span class="block truncate font-mono text-[10px] tracking-[0.12em] text-[#5A6B64] uppercase">Panduan Wisata Aceh</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-[#5A6B64] md:flex">
                <a
                    href="{{ route('destinations.index') }}"
                    class="border-b-2 py-1 transition {{ request()->routeIs('destinations.index') ? 'border-[#1F5E4D] font-semibold text-[#1E2A26]' : 'border-transparent hover:text-[#1E2A26]' }}"
                >
                    Direktori Wisata
                </a>
                <a
                    href="{{ route('destinations.index') }}#peta-sebaran"
                    class="border-b-2 border-transparent py-1 transition hover:text-[#1E2A26]"
                >
                    Peta Sebaran
                </a>
                <a
                    href="{{ route('destinations.bookmarks') }}"
                    class="border-b-2 py-1 transition {{ request()->routeIs('destinations.bookmarks') ? 'border-[#1F5E4D] font-semibold text-[#1E2A26]' : 'border-transparent hover:text-[#1E2A26]' }}"
                >
                    Daftar Kunjungan
                </a>
            </nav>

            <div class="flex shrink-0 items-center gap-2">
                <button
                    type="button"
                    id="open-visit-modal-btn"
                    class="inline-flex min-h-[40px] items-center gap-2 rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-2 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D] hover:bg-[#E2EBE6] cursor-pointer"
                >
                    <svg class="h-4 w-4 text-[#1F5E4D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16l-7-3.5L5 21V5Z" />
                    </svg>
                    <span class="hidden sm:inline">Panduan Saku</span>
                    <span
                        data-bookmark-count
                        class="inline-flex min-w-5 items-center justify-center rounded-md bg-[#1F5E4D] px-1.5 py-0.5 font-mono text-[11px] font-semibold text-white"
                    >
                        {{ $bookmarkCount }}
                    </span>
                </button>

                <button
                    type="button"
                    id="mobile-nav-toggle-btn"
                    aria-expanded="false"
                    aria-controls="mobile-nav-menu"
                    aria-label="Buka menu navigasi"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-[#DCE4DF] bg-white text-[#1E2A26] transition hover:bg-[#EDF2EF] md:hidden cursor-pointer"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- Menu Navigasi Mobile (< md) --}}
        <nav id="mobile-nav-menu" class="hidden border-t border-[#DCE4DF] bg-[#FAFBF9] px-4 py-3 md:hidden">
            <div class="flex flex-col gap-1 text-sm font-medium">
                <a
                    href="{{ route('destinations.index') }}"
                    class="rounded-lg px-3 py-2.5 transition {{ request()->routeIs('destinations.index') ? 'bg-[#E6F0EC] font-semibold text-[#1F5E4D]' : 'text-[#5A6B64] hover:bg-[#EDF2EF] hover:text-[#1E2A26]' }}"
                >
                    Direktori Wisata
                </a>
                <a
                    href="{{ route('destinations.index') }}#peta-sebaran"
                    class="rounded-lg px-3 py-2.5 text-[#5A6B64] transition hover:bg-[#EDF2EF] hover:text-[#1E2A26]"
                >
                    Peta Sebaran Aceh
                </a>
                <a
                    href="{{ route('destinations.bookmarks') }}"
                    class="rounded-lg px-3 py-2.5 transition {{ request()->routeIs('destinations.bookmarks') ? 'bg-[#E6F0EC] font-semibold text-[#1F5E4D]' : 'text-[#5A6B64] hover:bg-[#EDF2EF] hover:text-[#1E2A26]' }}"
                >
                    Daftar Kunjungan Saya
                </a>
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="rounded-lg px-3 py-2.5 text-xs text-[#5A6B64] transition hover:bg-[#EDF2EF] hover:text-[#1E2A26]"
                >
                    Panel Admin
                </a>
            </div>
        </nav>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-4 w-full max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-lg border border-[#C6DAD0] border-l-4 border-l-[#1F5E4D] bg-white px-4 py-3 text-sm font-medium text-[#1E2A26]">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <div
        id="bookmark-toast"
        role="status"
        aria-live="polite"
        class="pointer-events-none fixed bottom-4 left-4 right-4 z-[60] hidden rounded-lg border border-[#2F433B] bg-[#1E2A26] px-4 py-3 text-xs font-medium text-white shadow-lg sm:left-auto sm:right-5 sm:bottom-5 sm:max-w-sm"
    ></div>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-[#DCE4DF] bg-white">
        <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-4 px-4 py-8 text-xs text-[#5A6B64] sm:flex-row sm:items-center sm:px-6 lg:px-8">
            <div>
                <p class="font-serif text-sm font-semibold text-[#1E2A26]">VisitAceh Guide</p>
                <p class="mt-1">Catatan lapangan pariwisata Aceh: akses jalan, fasilitas publik, etika syariat, estimasi tiket, dan transportasi lokal.</p>
            </div>
            <div class="flex flex-wrap items-center gap-5 font-medium">
                <a href="{{ route('destinations.index') }}" class="transition hover:text-[#1F5E4D]">Direktori Destinasi</a>
                <a href="{{ route('destinations.bookmarks') }}" class="transition hover:text-[#1F5E4D]">Daftar Kunjungan Saya</a>
                <a href="{{ route('admin.dashboard') }}" class="text-[#1E2A26] underline decoration-[#C5D1CA] underline-offset-4 transition hover:text-[#1F5E4D]">Panel Admin</a>
            </div>
        </div>
    </footer>

    {{-- Modal Slide-over: Daftar Kunjungan Saya --}}
    <div
        id="visit-list-modal"
        class="fixed inset-0 z-50 hidden"
        role="dialog"
        aria-modal="true"
        aria-labelledby="visit-list-modal-title"
    >
        <div id="visit-list-backdrop" class="fixed inset-0 bg-[#1E2A26]/40 backdrop-blur-[2px]"></div>
        <div class="fixed inset-y-0 right-0 flex w-full max-w-md flex-col border-l border-[#DCE4DF] bg-white shadow-xl">
            <div class="flex items-center justify-between border-b border-[#DCE4DF] px-5 py-4">
                <div>
                    <p class="font-mono text-[10px] tracking-[0.12em] text-[#5A6B64] uppercase">Catatan Perjalanan</p>
                    <h2 id="visit-list-modal-title" class="font-serif text-xl font-semibold text-[#1E2A26]">Daftar Kunjungan Saya</h2>
                </div>
                <button
                    type="button"
                    id="close-visit-modal-btn"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-[#5A6B64] transition hover:bg-[#EDF2EF] hover:text-[#1E2A26] cursor-pointer"
                    aria-label="Tutup modal"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div id="visit-modal-items" class="flex-1 divide-y divide-[#E8EEEA] overflow-y-auto px-5 py-2">
                @forelse ($summary['bookmarkedDestinations'] as $saved)
                    <div class="py-4" data-modal-item-id="{{ $saved->id }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">{{ $saved->regency?->name }}</p>
                                <a href="{{ route('destinations.show', $saved) }}" class="mt-0.5 block font-serif text-base font-semibold text-[#1E2A26] hover:text-[#1F5E4D]">
                                    {{ $saved->name }}
                                </a>
                            </div>
                            <span class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1 font-mono text-xs font-semibold text-[#1F5E4D]">
                                {{ $saved->formattedEstimatedTicket() }}
                            </span>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2 text-xs">
                            <a href="{{ route('destinations.show', $saved) }}" class="font-semibold text-[#1F5E4D] hover:underline">
                                Buka Panduan &rarr;
                            </a>
                            <form action="{{ route('destinations.bookmark.toggle', $saved) }}" method="POST" data-bookmark-form data-destination-id="{{ $saved->id }}">
                                @csrf
                                <button type="submit" class="font-medium text-[#9E3F3B] hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="my-6 rounded-lg border border-dashed border-[#C7D2CC] bg-[#F4F6F4] p-7 text-center">
                        <p class="font-serif text-base font-semibold text-[#1E2A26]">Belum ada destinasi disimpan</p>
                        <p class="mt-1 text-xs leading-relaxed text-[#5A6B64]">Klik "Simpan ke Daftar Kunjungan" di destinasi manapun untuk menghitung estimasi biaya tiket perjalanan Anda.</p>
                    </div>
                @endforelse
            </div>

            <div class="border-t border-[#DCE4DF] bg-[#F4F6F4] p-5">
                <div class="flex items-baseline justify-between">
                    <span class="text-xs font-semibold tracking-wide text-[#5A6B64] uppercase">Total Estimasi Tiket</span>
                    <span data-bookmark-total class="font-mono text-xl font-semibold text-[#1F5E4D]">
                        {{ $summary['formattedTotalEstimatedTicket'] }}
                    </span>
                </div>
                <p class="mt-1 text-[11px] text-[#5A6B64]">
                    Estimasi tiket masuk standar domestik (di luar parkir atau sewa perahu opsional).
                </p>

                <div class="mt-4 flex items-center gap-2.5">
                    <a
                        href="{{ route('destinations.bookmarks') }}"
                        class="flex-1 rounded-lg bg-[#1F5E4D] px-4 py-2.5 text-center text-xs font-semibold text-white transition hover:bg-[#184B3D]"
                    >
                        Lihat Daftar Lengkap
                    </a>
                    <form action="{{ route('destinations.bookmarks.clear') }}" method="POST" id="clear-bookmarks-modal-form">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            id="clear-bookmarks-modal-btn"
                            @disabled($bookmarkCount === 0)
                            class="rounded-lg border border-[#DCE4DF] bg-white px-3.5 py-2.5 text-xs font-semibold text-[#1E2A26] transition hover:bg-[#EDF2EF] disabled:cursor-not-allowed disabled:opacity-45 cursor-pointer"
                        >
                            Kosongkan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const mobileNavBtn = document.getElementById('mobile-nav-toggle-btn');
            const mobileNavMenu = document.getElementById('mobile-nav-menu');
            mobileNavBtn?.addEventListener('click', () => {
                const isHidden = mobileNavMenu?.classList.toggle('hidden');
                mobileNavBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });

            const modal = document.getElementById('visit-list-modal');
            const openBtn = document.getElementById('open-visit-modal-btn');
            const closeBtn = document.getElementById('close-visit-modal-btn');
            const backdrop = document.getElementById('visit-list-backdrop');
            const modalItems = document.getElementById('visit-modal-items');
            const toast = document.getElementById('bookmark-toast');
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
            let toastTimer = null;

            const openModal = () => modal?.classList.remove('hidden');
            const closeModal = () => modal?.classList.add('hidden');

            openBtn?.addEventListener('click', openModal);
            closeBtn?.addEventListener('click', closeModal);
            backdrop?.addEventListener('click', closeModal);
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeModal();
                }
            });

            const showToast = (message) => {
                if (!toast || !message) {
                    return;
                }
                toast.textContent = message;
                toast.classList.remove('hidden');
                clearTimeout(toastTimer);
                toastTimer = setTimeout(() => toast.classList.add('hidden'), 2800);
            };

            const escapeHtml = (value) => {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            };

            const renderModalItems = (items) => {
                if (!modalItems) {
                    return;
                }

                if (!items || items.length === 0) {
                    modalItems.innerHTML = `
                        <div class="my-6 rounded-lg border border-dashed border-[#C7D2CC] bg-[#F4F6F4] p-7 text-center">
                            <p class="font-serif text-base font-semibold text-[#1E2A26]">Belum ada destinasi disimpan</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#5A6B64]">Klik "Simpan ke Daftar Kunjungan" di destinasi manapun untuk menghitung estimasi biaya tiket perjalanan Anda.</p>
                        </div>
                    `;
                    return;
                }

                modalItems.innerHTML = items.map((item) => `
                    <div class="py-4" data-modal-item-id="${item.id}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">${escapeHtml(item.regency)}</p>
                                <a href="${escapeHtml(item.url)}" class="mt-0.5 block font-serif text-base font-semibold text-[#1E2A26] hover:text-[#1F5E4D]">
                                    ${escapeHtml(item.name)}
                                </a>
                            </div>
                            <span class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1 font-mono text-xs font-semibold text-[#1F5E4D]">
                                ${escapeHtml(item.estimated_ticket)}
                            </span>
                        </div>
                        <div class="mt-2.5 flex items-center justify-between gap-2 text-xs">
                            <a href="${escapeHtml(item.url)}" class="font-semibold text-[#1F5E4D] hover:underline">
                                Buka Panduan &rarr;
                            </a>
                            <form action="${escapeHtml(item.toggle_url)}" method="POST" data-bookmark-form data-destination-id="${item.id}">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <button type="submit" class="font-medium text-[#9E3F3B] hover:underline cursor-pointer">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                `).join('');
            };

            const syncBookmarkButtons = (destinationId, bookmarked) => {
                document.querySelectorAll(`[data-bookmark-button][data-destination-id="${destinationId}"]`).forEach((button) => {
                    button.dataset.bookmarked = bookmarked ? 'true' : 'false';
                    const label = button.querySelector('[data-bookmark-label]');
                    if (bookmarked) {
                        button.classList.remove('border-[#DCE4DF]', 'bg-white', 'text-[#1E2A26]', 'hover:border-[#1F5E4D]', 'hover:bg-[#EDF2EF]');
                        button.classList.add('border-[#1F5E4D]', 'bg-[#1F5E4D]', 'text-white', 'hover:bg-[#184B3D]');
                        if (label) {
                            label.textContent = button.dataset.savedText || 'Tersimpan';
                        }
                    } else {
                        button.classList.remove('border-[#1F5E4D]', 'bg-[#1F5E4D]', 'text-white', 'hover:bg-[#184B3D]');
                        button.classList.add('border-[#DCE4DF]', 'bg-white', 'text-[#1E2A26]', 'hover:border-[#1F5E4D]', 'hover:bg-[#EDF2EF]');
                        if (label) {
                            label.textContent = button.dataset.unsavedText || 'Simpan ke Daftar Kunjungan';
                        }
                    }
                });
            };

            const syncSummary = (data) => {
                const count = Number(data.count ?? 0);
                document.querySelectorAll('[data-bookmark-count]').forEach((el) => {
                    el.textContent = String(count);
                });
                document.querySelectorAll('[data-bookmark-total]').forEach((el) => {
                    el.textContent = data.formatted_total_estimated_ticket ?? 'Rp 0';
                });
                const clearBtn = document.getElementById('clear-bookmarks-modal-btn');
                if (clearBtn) {
                    clearBtn.disabled = count === 0;
                }
                renderModalItems(data.items ?? []);
            };

            const resetAllBookmarkButtons = () => {
                document.querySelectorAll('[data-bookmark-button]').forEach((button) => {
                    const id = button.dataset.destinationId;
                    if (id) {
                        syncBookmarkButtons(id, false);
                    }
                });
            };

            document.getElementById('clear-bookmarks-modal-form')?.addEventListener('submit', async (event) => {
                if (document.body.dataset.bookmarkPage === 'true') {
                    return;
                }

                event.preventDefault();
                const form = event.currentTarget;

                try {
                    const response = await fetch(form.action, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        form.submit();
                        return;
                    }

                    const data = await response.json();
                    resetAllBookmarkButtons();
                    syncSummary(data);
                    showToast(data.message);
                } catch (_error) {
                    form.submit();
                }
            });

            document.addEventListener('submit', async (event) => {
                const form = event.target.closest('form[data-bookmark-form]');
                if (!form) {
                    return;
                }

                if (document.body.dataset.bookmarkPage === 'true') {
                    return;
                }

                event.preventDefault();

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                    });

                    if (!response.ok) {
                        form.submit();
                        return;
                    }

                    const data = await response.json();
                    syncBookmarkButtons(data.destination_id, data.bookmarked);
                    syncSummary(data);
                    showToast(data.message);
                } catch (_error) {
                    form.submit();
                }
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
