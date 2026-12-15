@extends('layouts.app')

@section('title', 'VisitAceh Guide — Panduan Wisata Praktis & Peta Sebaran Aceh')

@push('styles')
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        .leaflet-popup-content-wrapper {
            border-radius: 0.5rem;
            border: 1px solid #dce4df;
            box-shadow: 0 10px 24px -8px rgb(30 42 38 / 0.16);
        }
        .leaflet-popup-content {
            margin: 0.85rem 1rem;
        }
    </style>
@endpush

@section('content')
    @php
        $activeFilterCount = (int) ($filters['q'] !== '')
            + (int) ($filters['regency'] !== '')
            + (int) ($filters['category'] !== '')
            + count($filters['facilities']);
    @endphp

    {{-- Masthead Tenang & Nyaman di Mata --}}
    <section class="border-b border-[#DCE4DF] bg-white">
        <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 sm:py-9 lg:px-8 lg:py-11">
            <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                <div class="max-w-2xl">
                    <p class="font-mono text-[11px] font-medium tracking-[0.14em] text-[#1F5E4D] uppercase">
                        Direktori Lapangan · Provinsi Aceh
                    </p>
                    <h1 class="mt-2 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-4xl lg:leading-[1.15]">
                        Panduan praktis sebelum melangkah ke destinasi Aceh.
                    </h1>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#5A6B64] sm:text-base">
                        Temukan kondisi akses jalan, ketersediaan musala &amp; toilet, tarif masuk, aturan etika syariat setempat, dan rute transportasi umum menuju lokasi.
                    </p>
                </div>

                <dl class="grid grid-cols-3 gap-4 border-t border-[#E8EEEA] pt-4 text-xs sm:flex sm:items-center sm:gap-7 lg:border-t-0 lg:border-l lg:pl-7 lg:pt-0">
                    <div>
                        <dt class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">Destinasi</dt>
                        <dd class="mt-0.5 font-serif text-xl font-semibold text-[#1F5E4D] sm:text-2xl">{{ $destinations->count() }}</dd>
                    </div>
                    <div class="hidden h-8 w-px bg-[#DCE4DF] sm:block"></div>
                    <div>
                        <dt class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">Wilayah</dt>
                        <dd class="mt-0.5 font-serif text-xl font-semibold text-[#1E2A26] sm:text-2xl">{{ $regencies->count() }}</dd>
                    </div>
                    <div class="hidden h-8 w-px bg-[#DCE4DF] sm:block"></div>
                    <div>
                        <dt class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">Disimpan</dt>
                        <dd class="mt-0.5 font-serif text-xl font-semibold text-[#8A6232] sm:text-2xl" data-bookmark-count>{{ count($bookmarkIds) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-7 lg:px-8">
        {{-- Filter Multi-Kriteria Dinamis (Collapsible di Mobile, Selalu Terbuka di Desktop) --}}
        <section aria-labelledby="filter-heading" class="rounded-xl border border-[#DCE4DF] bg-white p-4 sm:p-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <h2 id="filter-heading" class="font-serif text-base font-semibold text-[#1E2A26] sm:text-lg">
                        Saring Destinasi &amp; Fasilitas
                    </h2>
                    <p class="text-xs text-[#5A6B64]">Daftar tempat dan penanda peta otomatis mengikuti pilihan Anda.</p>
                </div>

                <div class="flex items-center gap-2">
                    @if ($activeFilterCount > 0)
                        <a
                            href="{{ route('destinations.index') }}"
                            class="rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-2 text-xs font-semibold text-[#1E2A26] transition hover:bg-[#E2EBE6]"
                        >
                            Reset ({{ $activeFilterCount }})
                        </a>
                    @endif

                    <button
                        type="button"
                        id="mobile-filter-toggle-btn"
                        aria-expanded="{{ $activeFilterCount > 0 ? 'true' : 'false' }}"
                        aria-controls="destination-filter-form"
                        class="inline-flex min-h-[38px] items-center gap-1.5 rounded-lg border border-[#DCE4DF] bg-[#F4F6F4] px-3 py-1.5 text-xs font-semibold text-[#1E2A26] md:hidden cursor-pointer"
                    >
                        <span>Filter</span>
                        @if ($activeFilterCount > 0)
                            <span class="rounded bg-[#1F5E4D] px-1.5 py-0.5 font-mono text-[10px] text-white">{{ $activeFilterCount }}</span>
                        @endif
                    </button>
                </div>
            </div>

            <form
                id="destination-filter-form"
                action="{{ route('destinations.index') }}"
                method="GET"
                class="mt-4 space-y-4 border-t border-[#E8EEEA] pt-4 {{ $activeFilterCount > 0 ? 'block' : 'hidden md:block' }}"
            >
                <div class="grid gap-3.5 md:grid-cols-12">
                    <div class="md:col-span-5">
                        <label for="filter-q" class="mb-1.5 block font-mono text-[11px] font-medium tracking-wider text-[#5A6B64] uppercase">
                            Cari Nama / Alamat
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                id="filter-q"
                                name="q"
                                value="{{ $filters['q'] }}"
                                placeholder="Masjid Raya, Pantai Iboih, Takengon..."
                                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] py-2.5 pl-9 pr-3.5 text-sm text-[#1E2A26] placeholder:text-[#86948D] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                            >
                            <svg class="pointer-events-none absolute left-3 top-3 h-4 w-4 text-[#86948D]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" />
                                <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                            </svg>
                        </div>
                    </div>

                    <div class="md:col-span-3">
                        <label for="filter-regency" class="mb-1.5 block font-mono text-[11px] font-medium tracking-wider text-[#5A6B64] uppercase">
                            Kabupaten / Kota
                        </label>
                        <select
                            id="filter-regency"
                            name="regency"
                            data-auto-submit
                            class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                        >
                            <option value="">Semua Wilayah</option>
                            @foreach ($regencies as $regency)
                                <option value="{{ $regency->slug }}" @selected($filters['regency'] === $regency->slug)>
                                    {{ $regency->name }} ({{ $regency->destinations_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-4">
                        <label for="filter-category" class="mb-1.5 block font-mono text-[11px] font-medium tracking-wider text-[#5A6B64] uppercase">
                            Kategori Wisata
                        </label>
                        <select
                            id="filter-category"
                            name="category"
                            data-auto-submit
                            class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
                        >
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>
                                    {{ $category->name }} ({{ $category->destinations_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="flex flex-col gap-3 border-t border-[#E8EEEA] pt-3.5 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="mr-1 font-mono text-[11px] font-medium tracking-wider text-[#5A6B64] uppercase">Fasilitas:</span>
                        @foreach ($facilityLabels as $facilityKey => $facilityLabel)
                            @php
                                $isChecked = in_array($facilityKey, $filters['facilities'], true);
                            @endphp
                            <label
                                class="inline-flex min-h-[36px] cursor-pointer items-center gap-2 rounded-lg border px-3 py-1.5 text-xs font-medium transition {{ $isChecked ? 'border-[#1F5E4D] bg-[#1F5E4D] text-white' : 'border-[#DCE4DF] bg-[#EDF2EF] text-[#1E2A26] hover:border-[#A8B8B0]' }}"
                            >
                                <input
                                    type="checkbox"
                                    name="facilities[]"
                                    value="{{ $facilityKey }}"
                                    @checked($isChecked)
                                    data-auto-submit
                                    class="h-3.5 w-3.5 rounded border-[#B7C4BD] text-[#1F5E4D] focus:ring-[#1F5E4D]"
                                >
                                <span>{{ $facilityLabel }}</span>
                            </label>
                        @endforeach
                    </div>

                    <button
                        type="submit"
                        class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg bg-[#1F5E4D] px-5 py-2 text-xs font-semibold tracking-wide text-white uppercase transition hover:bg-[#184B3D] cursor-pointer sm:w-auto"
                    >
                        Terapkan Filter
                    </button>
                </div>
            </form>
        </section>

        {{-- Mode Switcher Khusus Mobile & Tablet (< lg) agar fleksibel antara Daftar dan Peta --}}
        <div class="mt-5 flex items-center gap-2 rounded-xl border border-[#DCE4DF] bg-white p-1.5 lg:hidden" role="tablist" aria-label="Pilih tampilan mobile">
            <button
                type="button"
                data-mobile-view-tab="both"
                class="flex-1 rounded-lg bg-[#1F5E4D] px-3 py-2 text-xs font-semibold text-white transition cursor-pointer"
            >
                Daftar &amp; Peta
            </button>
            <button
                type="button"
                data-mobile-view-tab="list"
                class="flex-1 rounded-lg px-3 py-2 text-xs font-semibold text-[#5A6B64] transition hover:bg-[#EDF2EF] cursor-pointer"
            >
                Daftar ({{ $destinations->count() }})
            </button>
            <button
                type="button"
                data-mobile-view-tab="map"
                class="flex-1 rounded-lg px-3 py-2 text-xs font-semibold text-[#5A6B64] transition hover:bg-[#EDF2EF] cursor-pointer"
            >
                Peta ({{ count($mapMarkers) }})
            </button>
        </div>

        {{-- Split Explorer: Daftar Kartu (Kiri) + Peta Sebaran Sticky (Kanan) --}}
        <div class="mt-6 grid items-start gap-7 lg:grid-cols-12">
            {{-- Daftar Kartu Destinasi --}}
            <section id="daftar-destinasi-panel" aria-labelledby="destinations-heading" class="order-2 min-w-0 lg:order-1 lg:col-span-7 lg:!block">
                <div class="mb-4 flex items-baseline justify-between border-b border-[#DCE4DF] pb-2.5">
                    <h2 id="destinations-heading" class="font-serif text-xl font-semibold text-[#1E2A26] sm:text-2xl">
                        Daftar Destinasi
                    </h2>
                    <p class="font-mono text-xs text-[#5A6B64]">
                        {{ $destinations->count() }} lokasi
                    </p>
                </div>

                @if ($destinations->isEmpty())
                    <div class="rounded-xl border border-dashed border-[#C7D2CC] bg-white px-6 py-14 text-center">
                        <p class="font-serif text-lg font-semibold text-[#1E2A26]">Tidak ada destinasi yang cocok</p>
                        <p class="mt-1.5 text-sm text-[#5A6B64]">Kurangi centang fasilitas atau ubah kata kunci pencarian untuk melihat lokasi lainnya.</p>
                        <a
                            href="{{ route('destinations.index') }}"
                            class="mt-5 inline-flex items-center rounded-lg bg-[#1F5E4D] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#184B3D]"
                        >
                            Tampilkan Semua Destinasi
                        </a>
                    </div>
                @else
                    <div class="grid gap-5 sm:grid-cols-2">
                        @foreach ($destinations as $index => $destination)
                            @php
                                $isSaved = in_array($destination->id, $bookmarkIds, true);
                                $imageUrl = $destination->resolvedImageUrl();
                                $entryNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                            @endphp
                            <article class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-[#DCE4DF] bg-white transition hover:border-[#A8B8B0]">
                                @if ($imageUrl)
                                    <div class="relative aspect-[16/9] overflow-hidden border-b border-[#DCE4DF] bg-[#EDF2EF]">
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $destination->name }}"
                                            class="h-full w-full object-cover"
                                            loading="lazy"
                                        >
                                    </div>
                                @endif

                                {{-- Header Kartu --}}
                                <div class="border-b border-[#E8EEEA] {{ $imageUrl ? 'bg-white' : 'bg-[#EDF2EF]' }} px-4 py-4 sm:px-5">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="truncate font-mono text-[10px] font-semibold tracking-[0.1em] text-[#1F5E4D] uppercase">
                                            {{ $entryNumber }} · {{ $destination->regency?->name }}
                                        </span>
                                        @if ($destination->latitude && $destination->longitude)
                                            <button
                                                type="button"
                                                data-focus-marker="{{ $destination->slug }}"
                                                title="Sorot titik di peta"
                                                class="shrink-0 font-mono text-[10px] font-medium text-[#5A6B64] underline decoration-[#C7D2CC] underline-offset-2 transition hover:text-[#1F5E4D] cursor-pointer"
                                            >
                                                {{ number_format($destination->latitude, 4) }}, {{ number_format($destination->longitude, 4) }}
                                            </button>
                                        @endif
                                    </div>

                                    <h3 class="mt-1.5 font-serif text-lg font-semibold leading-snug text-[#1E2A26] sm:text-xl">
                                        <a href="{{ route('destinations.show', $destination) }}" class="transition hover:text-[#1F5E4D]">
                                            {{ $destination->name }}
                                        </a>
                                    </h3>

                                    <p class="mt-0.5 text-xs font-medium text-[#5A6B64]">
                                        {{ $destination->category?->name }}
                                    </p>
                                </div>

                                {{-- Isi Informasi Praktis --}}
                                <div class="flex flex-1 flex-col p-4 sm:p-5">
                                    <p class="line-clamp-2 text-sm leading-relaxed text-[#46554F]">
                                        {{ $destination->description }}
                                    </p>

                                    <dl class="mt-4 grid grid-cols-2 gap-3 border-y border-[#E8EEEA] py-3 text-xs">
                                        <div class="min-w-0">
                                            <dt class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">Tiket Masuk</dt>
                                            <dd class="mt-0.5 truncate font-mono font-semibold text-[#1F5E4D]">{{ $destination->formattedEstimatedTicket() }}</dd>
                                        </div>
                                        <div class="min-w-0">
                                            <dt class="font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">Jam Buka</dt>
                                            <dd class="mt-0.5 line-clamp-1 font-medium text-[#1E2A26]" title="{{ $destination->opening_hours }}">
                                                {{ $destination->opening_hours }}
                                            </dd>
                                        </div>
                                    </dl>

                                    {{-- Indikator Fasilitas Ringkas --}}
                                    <ul class="mt-3.5 grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs">
                                        @foreach ($facilityLabels as $facilityKey => $facilityLabel)
                                            @php
                                                $hasItem = $destination->hasFacility($facilityKey);
                                            @endphp
                                            <li class="flex min-w-0 items-center gap-1.5 {{ $hasItem ? 'font-medium text-[#1E2A26]' : 'text-[#96A39D] line-through' }}">
                                                <span class="inline-block h-1.5 w-1.5 shrink-0 rounded-full {{ $hasItem ? 'bg-[#1F5E4D]' : 'bg-[#D0DAD5]' }}"></span>
                                                <span class="truncate">{{ $facilityLabel }}</span>
                                            </li>
                                        @endforeach
                                    </ul>

                                    {{-- Aksi Kartu --}}
                                    <div class="mt-auto space-y-2 pt-5">
                                        <div class="flex gap-2">
                                            <a
                                                href="{{ route('destinations.show', $destination) }}"
                                                class="inline-flex min-h-[40px] flex-1 items-center justify-center rounded-lg bg-[#1E2A26] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#1F5E4D]"
                                            >
                                                Lihat Panduan &rarr;
                                            </a>
                                            @if ($destination->latitude && $destination->longitude)
                                                <button
                                                    type="button"
                                                    data-focus-marker="{{ $destination->slug }}"
                                                    class="inline-flex min-h-[40px] items-center justify-center rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-2 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D] hover:bg-[#E2EBE6] cursor-pointer"
                                                >
                                                    Pin Peta
                                                </button>
                                            @endif
                                        </div>

                                        <form
                                            action="{{ route('destinations.bookmark.toggle', $destination) }}"
                                            method="POST"
                                            data-bookmark-form
                                            data-destination-id="{{ $destination->id }}"
                                        >
                                            @csrf
                                            <button
                                                type="submit"
                                                data-bookmark-button
                                                data-destination-id="{{ $destination->id }}"
                                                data-bookmarked="{{ $isSaved ? 'true' : 'false' }}"
                                                data-saved-text="Tersimpan di Daftar"
                                                data-unsaved-text="Simpan ke Daftar Kunjungan"
                                                class="inline-flex min-h-[40px] w-full items-center justify-center gap-1.5 rounded-lg border px-3.5 py-2 text-xs font-semibold transition cursor-pointer {{ $isSaved ? 'border-[#1F5E4D] bg-[#1F5E4D] text-white hover:bg-[#184B3D]' : 'border-[#DCE4DF] bg-white text-[#1E2A26] hover:border-[#1F5E4D] hover:bg-[#EDF2EF]' }}"
                                            >
                                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16l-7-3.5L5 21V5Z" />
                                                </svg>
                                                <span data-bookmark-label>{{ $isSaved ? 'Tersimpan di Daftar' : 'Simpan ke Daftar Kunjungan' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>

            {{-- Peta Sebaran Interaktif Aceh (Sticky di Desktop, Fleksibel di Mobile) --}}
            <aside id="peta-sebaran" aria-labelledby="map-heading" class="order-1 min-w-0 rounded-xl border border-[#DCE4DF] bg-white p-4 sm:p-5 lg:sticky lg:top-20 lg:order-2 lg:col-span-5 lg:!block">
                <div class="flex items-start justify-between gap-2 border-b border-[#E8EEEA] pb-3">
                    <div>
                        <p class="font-mono text-[10px] tracking-[0.12em] text-[#1F5E4D] uppercase">Peta Sebaran Aceh</p>
                        <h2 id="map-heading" class="mt-0.5 font-serif text-lg font-semibold text-[#1E2A26]">Peta Lokasi Interaktif</h2>
                    </div>
                    <span class="inline-flex shrink-0 items-center rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1 font-mono text-[11px] font-semibold text-[#1F5E4D]">
                        {{ count($mapMarkers) }} pin
                    </span>
                </div>

                {{-- Fokus Wilayah Cepat (Scrollable horizontal di mobile kecil) --}}
                <div class="no-scrollbar mt-3 flex gap-1.5 overflow-x-auto pb-1 sm:flex-wrap sm:overflow-visible sm:pb-0" role="group" aria-label="Fokus area peta">
                    <button
                        type="button"
                        id="fit-map-bounds-btn"
                        class="shrink-0 rounded-md border border-[#1F5E4D] bg-[#1F5E4D] px-2.5 py-1.5 text-[11px] font-semibold text-white transition hover:bg-[#184B3D] cursor-pointer"
                    >
                        Semua Hasil
                    </button>
                    <button
                        type="button"
                        data-map-region="5.551,95.316,14"
                        class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1.5 text-[11px] font-medium text-[#1E2A26] transition hover:border-[#1F5E4D] cursor-pointer"
                    >
                        Banda Aceh
                    </button>
                    <button
                        type="button"
                        data-map-region="5.878,95.257,14"
                        class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1.5 text-[11px] font-medium text-[#1E2A26] transition hover:border-[#1F5E4D] cursor-pointer"
                    >
                        Sabang (Iboih)
                    </button>
                    <button
                        type="button"
                        data-map-region="5.503,95.250,12"
                        class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1.5 text-[11px] font-medium text-[#1E2A26] transition hover:border-[#1F5E4D] cursor-pointer"
                    >
                        Aceh Besar
                    </button>
                    <button
                        type="button"
                        data-map-region="4.628,96.865,11"
                        class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1.5 text-[11px] font-medium text-[#1E2A26] transition hover:border-[#1F5E4D] cursor-pointer"
                    >
                        Takengon
                    </button>
                </div>

                <div id="aceh-map" class="relative z-10 mt-3 h-[300px] w-full overflow-hidden rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] sm:h-[380px] lg:h-[520px]"></div>

                <p class="mt-2.5 text-[11px] leading-relaxed text-[#5A6B64]">
                    Klik pin pada peta atau tombol <strong class="font-semibold text-[#1E2A26]">Pin Peta</strong> pada kartu untuk melihat harga tiket dan tautan panduan lengkap.
                </p>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        (() => {
            const filterForm = document.getElementById('destination-filter-form');
            const filterToggleBtn = document.getElementById('mobile-filter-toggle-btn');

            filterToggleBtn?.addEventListener('click', () => {
                const isHidden = filterForm?.classList.toggle('hidden');
                filterToggleBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });

            filterForm?.querySelectorAll('[data-auto-submit]').forEach((control) => {
                control.addEventListener('change', () => filterForm.submit());
            });

            const listPanel = document.getElementById('daftar-destinasi-panel');
            const mapPanel = document.getElementById('peta-sebaran');
            const viewTabs = document.querySelectorAll('[data-mobile-view-tab]');

            const setMobileView = (mode) => {
                viewTabs.forEach((tab) => {
                    const active = tab.dataset.mobileViewTab === mode;
                    tab.classList.toggle('bg-[#1F5E4D]', active);
                    tab.classList.toggle('text-white', active);
                    tab.classList.toggle('text-[#5A6B64]', !active);
                });

                if (mode === 'list') {
                    listPanel?.classList.remove('hidden');
                    mapPanel?.classList.add('hidden');
                } else if (mode === 'map') {
                    listPanel?.classList.add('hidden');
                    mapPanel?.classList.remove('hidden');
                } else {
                    listPanel?.classList.remove('hidden');
                    mapPanel?.classList.remove('hidden');
                }
            };

            const mapContainer = document.getElementById('aceh-map');
            if (!mapContainer || typeof L === 'undefined') {
                viewTabs.forEach((tab) => {
                    tab.addEventListener('click', () => setMobileView(tab.dataset.mobileViewTab));
                });
                return;
            }

            const markersData = @json($mapMarkers);
            const map = L.map('aceh-map').setView([5.15, 95.95], 8);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 18,
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            const createPinIcon = () => L.divIcon({
                className: 'visitaceh-pin',
                html: `<svg width="32" height="42" viewBox="0 0 32 42" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 3px 5px rgba(30,42,38,0.32));">
                    <path d="M16 1C7.716 1 1 7.716 1 16C1 27.25 16 41 16 41C16 41 31 27.25 31 16C31 7.716 24.284 1 16 1Z" fill="#1F5E4D" stroke="#FFFFFF" stroke-width="2"/>
                    <circle cx="16" cy="16" r="5" fill="#F4F6F4"/>
                </svg>`,
                iconSize: [32, 42],
                iconAnchor: [16, 42],
                popupAnchor: [0, -38],
                tooltipAnchor: [0, -34],
            });

            const pinIcon = createPinIcon();

            const escapeHtml = (value) => {
                const div = document.createElement('div');
                div.textContent = value ?? '';
                return div.innerHTML;
            };

            const bounds = [];
            const markerRegistry = {};

            markersData.forEach((item) => {
                if (item.latitude === null || item.longitude === null) {
                    return;
                }

                const latLng = [Number(item.latitude), Number(item.longitude)];
                bounds.push(latLng);

                const popupHtml = `
                    <div style="min-width: 215px; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: #1E2A26;">
                        <p style="margin:0; font-family: 'JetBrains Mono', monospace; font-size:10px; font-weight:600; color:#1F5E4D; text-transform:uppercase; letter-spacing:0.06em;">
                            ${escapeHtml(item.regency)}
                        </p>
                        <h3 style="margin:4px 0 6px; font-family: 'Fraunces', Georgia, serif; font-size:16px; font-weight:600; color:#1E2A26;">
                            ${escapeHtml(item.name)}
                        </h3>
                        <p style="margin:0 0 10px; font-size:12px; color:#5A6B64; line-height:1.45;">
                            <strong style="color:#1E2A26;">Tiket:</strong> ${escapeHtml(item.ticket_price)}
                        </p>
                        <a
                            href="${escapeHtml(item.url)}"
                            style="display:inline-block; width:100%; text-align:center; background:#1F5E4D; color:#FFFFFF; text-decoration:none; font-size:12px; font-weight:600; padding:8px 12px; border-radius:6px;"
                        >
                            Lihat Panduan
                        </a>
                    </div>
                `;

                const marker = L.marker(latLng, { icon: pinIcon, riseOnHover: true })
                    .addTo(map)
                    .bindTooltip(escapeHtml(item.name), { direction: 'top' })
                    .bindPopup(popupHtml);

                markerRegistry[item.slug] = { marker, latLng };
            });

            const fitMapToMarkers = () => {
                if (bounds.length === 1) {
                    map.setView(bounds[0], 14);
                } else if (bounds.length > 1) {
                    map.fitBounds(bounds, { padding: [36, 36], maxZoom: 13 });
                } else {
                    map.setView([5.15, 95.95], 8);
                }
            };

            fitMapToMarkers();
            setTimeout(() => map.invalidateSize(), 150);
            window.addEventListener('resize', () => map.invalidateSize());

            viewTabs.forEach((tab) => {
                tab.addEventListener('click', () => {
                    const mode = tab.dataset.mobileViewTab;
                    setMobileView(mode);
                    if (mode !== 'list') {
                        setTimeout(() => {
                            map.invalidateSize();
                            fitMapToMarkers();
                        }, 80);
                    }
                });
            });

            document.getElementById('fit-map-bounds-btn')?.addEventListener('click', fitMapToMarkers);

            document.querySelectorAll('[data-map-region]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const parts = (btn.dataset.mapRegion || '').split(',').map(Number);
                    if (parts.length === 3 && !parts.some(Number.isNaN)) {
                        map.flyTo([parts[0], parts[1]], parts[2], { duration: 0.7 });
                    }
                });
            });

            document.querySelectorAll('[data-focus-marker]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const entry = markerRegistry[btn.dataset.focusMarker];
                    if (!entry) {
                        return;
                    }
                    if (window.innerWidth < 1024 && mapPanel?.classList.contains('hidden')) {
                        setMobileView('both');
                    }
                    mapPanel?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    setTimeout(() => {
                        map.invalidateSize();
                        map.flyTo(entry.latLng, 15, { duration: 0.7 });
                        setTimeout(() => entry.marker.openPopup(), 350);
                    }, 100);
                });
            });
        })();
    </script>
@endpush
