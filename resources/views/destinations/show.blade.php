@extends('layouts.app')

@section('title', "{$destination->name} — Panduan Lapangan VisitAceh Guide")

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
        }
    </style>
@endpush

@section('content')
    @php
        $imageUrl = $destination->resolvedImageUrl();
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-2 font-mono text-xs text-[#5A6B64]">
            <a href="{{ route('destinations.index') }}" class="hover:text-[#1F5E4D]">Direktori</a>
            <span>/</span>
            @if ($destination->regency)
                <a href="{{ route('destinations.index', ['regency' => $destination->regency->slug]) }}" class="hover:text-[#1F5E4D]">
                    {{ $destination->regency->name }}
                </a>
                <span>/</span>
            @endif
            <span class="font-semibold text-[#1E2A26]">{{ $destination->name }}</span>
        </nav>

        {{-- Dossier Header Destinasi --}}
        <section class="overflow-hidden rounded-xl border border-[#DCE4DF] bg-white">
            <div class="grid lg:grid-cols-12">
                <div class="p-5 sm:p-8 lg:p-10 {{ $imageUrl ? 'lg:col-span-7' : 'lg:col-span-12' }}">
                    <div class="flex flex-wrap items-center gap-2.5 font-mono text-[11px] font-semibold tracking-wider uppercase">
                        <span class="rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-2.5 py-1 text-[#1F5E4D]">
                            {{ $destination->category?->name }}
                        </span>
                        <span class="text-[#5A6B64]">{{ $destination->regency?->name }}</span>
                    </div>

                    <h1 class="mt-3.5 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-4xl">
                        {{ $destination->name }}
                    </h1>
                    <p class="mt-3 max-w-3xl text-sm leading-relaxed text-[#46554F] sm:text-base">
                        {{ $destination->description }}
                    </p>

                    <div class="mt-6 flex flex-col gap-2.5 sm:flex-row sm:flex-wrap sm:items-center">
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
                                data-bookmarked="{{ $isBookmarked ? 'true' : 'false' }}"
                                data-saved-text="Tersimpan di Daftar Kunjungan"
                                data-unsaved-text="Simpan ke Daftar Kunjungan"
                                class="inline-flex min-h-[42px] w-full items-center justify-center gap-2 rounded-lg border px-4 py-2.5 text-xs font-semibold transition cursor-pointer sm:w-auto {{ $isBookmarked ? 'border-[#1F5E4D] bg-[#1F5E4D] text-white hover:bg-[#184B3D]' : 'border-[#DCE4DF] bg-white text-[#1E2A26] hover:border-[#1F5E4D] hover:bg-[#EDF2EF]' }}"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16l-7-3.5L5 21V5Z" />
                                </svg>
                                <span data-bookmark-label>{{ $isBookmarked ? 'Tersimpan di Daftar Kunjungan' : 'Simpan ke Daftar Kunjungan' }}</span>
                            </button>
                        </form>

                        @if ($destination->latitude && $destination->longitude)
                            <a
                                href="https://www.google.com/maps/search/?api=1&query={{ $destination->latitude }},{{ $destination->longitude }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-h-[42px] w-full items-center justify-center gap-2 rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-4 py-2.5 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D] hover:bg-[#E2EBE6] sm:w-auto"
                            >
                                Buka Google Maps &nearr;
                            </a>
                        @endif
                    </div>
                </div>

                @if ($imageUrl)
                    <div class="border-t border-[#DCE4DF] bg-[#EDF2EF] lg:col-span-5 lg:border-t-0 lg:border-l">
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $destination->name }}"
                            class="h-56 w-full object-cover sm:h-72 lg:h-full"
                        >
                    </div>
                @endif
            </div>

            {{-- Strip Spesifikasi Lapangan --}}
            <dl class="grid divide-y divide-[#E8EEEA] border-t border-[#DCE4DF] bg-[#F4F6F4] sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4">
                <div class="p-4 sm:p-5">
                    <dt class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Harga Tiket Masuk</dt>
                    <dd class="mt-1.5 font-mono text-lg font-semibold text-[#1F5E4D]">{{ $destination->formattedEstimatedTicket() }}</dd>
                    <dd class="mt-1 text-xs leading-relaxed text-[#5A6B64]">{{ $destination->ticket_price }}</dd>
                </div>
                <div class="p-4 sm:p-5">
                    <dt class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Jam Operasional</dt>
                    <dd class="mt-1.5 text-sm font-medium leading-relaxed text-[#1E2A26]">{{ $destination->opening_hours }}</dd>
                </div>
                <div class="p-4 sm:p-5">
                    <dt class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Alamat Lokasi</dt>
                    <dd class="mt-1.5 text-sm leading-relaxed text-[#46554F]">{{ $destination->address }}</dd>
                </div>
                <div class="p-4 sm:p-5">
                    <dt class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Koordinat GPS</dt>
                    @if ($destination->latitude && $destination->longitude)
                        <dd class="mt-1.5 font-mono text-sm font-semibold text-[#1E2A26]">
                            {{ number_format($destination->latitude, 5) }}, {{ number_format($destination->longitude, 5) }}
                        </dd>
                        <dd class="mt-1 text-xs text-[#5A6B64]">Titik terverifikasi peta</dd>
                    @else
                        <dd class="mt-1.5 text-sm text-[#5A6B64]">Belum tersedia</dd>
                    @endif
                </div>
            </dl>
        </section>

        {{-- Konten Panduan Lapangan & Sidebar --}}
        <div class="mt-7 grid gap-7 lg:grid-cols-12">
            {{-- Kolom Kiri --}}
            <div class="space-y-5 lg:col-span-8">
                {{-- 01. Fasilitas Publik --}}
                <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
                    <div class="flex items-baseline justify-between border-b border-[#E8EEEA] pb-3">
                        <h2 class="font-serif text-lg font-semibold text-[#1E2A26] sm:text-xl">
                            <span class="mr-2 font-mono text-xs text-[#1F5E4D]">01</span>
                            Ketersediaan Fasilitas Publik &amp; Akses
                        </h2>
                        <span class="hidden font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase sm:inline">Audit Lapangan</span>
                    </div>

                    <div class="mt-4 grid gap-2.5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($facilityLabels as $facilityKey => $facilityLabel)
                            @php
                                $available = $destination->hasFacility($facilityKey);
                            @endphp
                            <div class="flex items-center justify-between rounded-lg border px-3.5 py-2.5 {{ $available ? 'border-[#C6DAD0] bg-[#EDF2EF]' : 'border-[#E8EEEA] bg-[#F4F6F4]' }}">
                                <span class="text-xs font-semibold {{ $available ? 'text-[#1F5E4D]' : 'text-[#77857F]' }}">
                                    {{ $facilityLabel }}
                                </span>
                                <span class="font-mono text-[11px] font-semibold {{ $available ? 'text-[#1F5E4D]' : 'text-[#8D9A94]' }}">
                                    {{ $available ? 'Tersedia' : 'Tidak Ada' }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    @if (! empty($destination->facilities['notes']))
                        <div class="mt-4 rounded-lg border border-[#E8EEEA] bg-[#F4F6F4] p-4 text-sm leading-relaxed text-[#46554F]">
                            <span class="font-semibold text-[#1E2A26]">Catatan Lapangan:</span>
                            {{ $destination->facilities['notes'] }}
                        </div>
                    @endif
                </section>

                {{-- 02. Kondisi & Akses Jalan --}}
                <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
                    <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26] sm:text-xl">
                        <span class="mr-2 font-mono text-xs text-[#1F5E4D]">02</span>
                        Kondisi &amp; Akses Jalan
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#46554F]">
                        {{ $destination->road_access }}
                    </p>
                </section>

                {{-- 03. Aturan Lokal & Etika Syariat --}}
                <section class="rounded-xl border border-[#E6DEC8] border-l-4 border-l-[#8A6232] bg-[#F8F4EC] p-5 sm:p-6">
                    <h2 class="font-serif text-lg font-semibold text-[#1E2A26] sm:text-xl">
                        <span class="mr-2 font-mono text-xs text-[#8A6232]">03</span>
                        Aturan Lokal &amp; Etika Syariat Setempat
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#3E3528]">
                        {{ $destination->local_rules }}
                    </p>
                </section>

                {{-- 04. Panduan Transportasi --}}
                <section class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
                    <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26] sm:text-xl">
                        <span class="mr-2 font-mono text-xs text-[#1F5E4D]">04</span>
                        Panduan Transportasi Menuju Lokasi
                    </h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#46554F]">
                        {{ $destination->transport_guide }}
                    </p>
                </section>
            </div>

            {{-- Kolom Kanan: Mini Map & Destinasi Terkait --}}
            <aside class="space-y-6 lg:col-span-4">
                <section class="rounded-xl border border-[#DCE4DF] bg-white p-5">
                    <p class="font-mono text-[10px] tracking-[0.12em] text-[#1F5E4D] uppercase">Peta Lokasi</p>
                    <h2 class="mt-0.5 font-serif text-lg font-semibold text-[#1E2A26]">Titik Koordinat Destinasi</h2>
                    <p class="text-xs text-[#5A6B64]">{{ $destination->regency?->name }}</p>

                    @if ($destination->latitude && $destination->longitude)
                        <div id="detail-map" class="relative z-10 mt-3 h-56 w-full overflow-hidden rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] sm:h-64"></div>
                        <a
                            href="https://www.google.com/maps/search/?api=1&query={{ $destination->latitude }},{{ $destination->longitude }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="mt-3 inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-4 py-2.5 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D] hover:bg-[#E2EBE6]"
                        >
                            Arahkan via Google Maps &nearr;
                        </a>
                    @else
                        <p class="mt-3 text-xs text-[#5A6B64]">Koordinat peta belum tersedia untuk destinasi ini.</p>
                    @endif
                </section>

                @if ($relatedDestinations->isNotEmpty())
                    <section class="rounded-xl border border-[#DCE4DF] bg-white p-5">
                        <h2 class="border-b border-[#E8EEEA] pb-2.5 font-serif text-lg font-semibold text-[#1E2A26]">Destinasi Terkait</h2>
                        <div class="divide-y divide-[#E8EEEA]">
                            @foreach ($relatedDestinations as $related)
                                <a
                                    href="{{ route('destinations.show', $related) }}"
                                    class="block py-3.5 transition hover:text-[#1F5E4D]"
                                >
                                    <div class="flex items-center justify-between gap-2 font-mono text-[10px] uppercase">
                                        <span class="text-[#5A6B64]">{{ $related->regency?->name }}</span>
                                        <span class="font-semibold text-[#1F5E4D]">{{ $related->formattedEstimatedTicket() }}</span>
                                    </div>
                                    <p class="mt-1 font-serif text-base font-semibold text-[#1E2A26]">{{ $related->name }}</p>
                                    <p class="text-xs text-[#5A6B64]">{{ $related->category?->name }}</p>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <a
                    href="{{ route('destinations.index') }}"
                    class="inline-flex min-h-[42px] w-full items-center justify-center rounded-lg border border-[#DCE4DF] bg-white px-4 py-3 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D] hover:bg-[#EDF2EF]"
                >
                    &larr; Kembali ke Direktori Wisata
                </a>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    @if ($destination->latitude && $destination->longitude)
        <script
            src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
            crossorigin=""
        ></script>
        <script>
            (() => {
                const container = document.getElementById('detail-map');
                if (!container || typeof L === 'undefined') {
                    return;
                }

                const lat = {{ (float) $destination->latitude }};
                const lng = {{ (float) $destination->longitude }};
                const map = L.map('detail-map').setView([lat, lng], 15);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 18,
                    attribution: '&copy; OpenStreetMap contributors',
                }).addTo(map);

                const pinIcon = L.divIcon({
                    className: 'visitaceh-pin',
                    html: `<svg width="32" height="42" viewBox="0 0 32 42" fill="none" xmlns="http://www.w3.org/2000/svg" style="filter: drop-shadow(0 3px 5px rgba(30,42,38,0.32));">
                        <path d="M16 1C7.716 1 1 7.716 1 16C1 27.25 16 41 16 41C16 41 31 27.25 31 16C31 7.716 24.284 1 16 1Z" fill="#1F5E4D" stroke="#FFFFFF" stroke-width="2"/>
                        <circle cx="16" cy="16" r="5" fill="#F4F6F4"/>
                    </svg>`,
                    iconSize: [32, 42],
                    iconAnchor: [16, 42],
                    popupAnchor: [0, -38],
                });

                L.marker([lat, lng], { icon: pinIcon })
                    .addTo(map)
                    .bindPopup(@json($destination->name))
                    .openPopup();

                setTimeout(() => map.invalidateSize(), 150);
                window.addEventListener('resize', () => map.invalidateSize());
            })();
        </script>
    @endif
@endpush
