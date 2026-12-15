@extends('layouts.app')

@section('title', 'Daftar Kunjungan Saya — VisitAceh Guide')

@section('content')
    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8" data-bookmark-page-wrapper>
        <script>
            document.body.dataset.bookmarkPage = 'true';
        </script>

        <div class="flex flex-col justify-between gap-4 border-b border-[#DCE4DF] pb-5 sm:flex-row sm:items-end">
            <div>
                <a href="{{ route('destinations.index') }}" class="font-mono text-xs text-[#1F5E4D] hover:underline">
                    &larr; Kembali ke Direktori Wisata
                </a>
                <h1 class="mt-2 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-3xl">
                    Daftar Kunjungan Saya
                </h1>
                <p class="mt-1 text-sm text-[#5A6B64]">
                    Panduan saku pribadi Anda yang tersimpan otomatis di sesi browser tanpa perlu login.
                </p>
            </div>

            @if ($bookmarkedDestinations->isNotEmpty())
                <form action="{{ route('destinations.bookmarks.clear') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button
                        type="submit"
                        class="min-h-[40px] w-full rounded-lg border border-[#DCE4DF] bg-white px-4 py-2 text-xs font-semibold text-[#9E3F3B] transition hover:border-[#9E3F3B] hover:bg-[#FDF3F2] cursor-pointer sm:w-auto"
                    >
                        Kosongkan Semua Daftar
                    </button>
                </form>
            @endif
        </div>

        {{-- Ringkasan Total Estimasi Biaya --}}
        <section class="mt-6 rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="font-mono text-[10px] font-semibold tracking-[0.12em] text-[#1F5E4D] uppercase">
                        Ringkasan Anggaran Tiket Masuk
                    </p>
                    <p class="mt-1 text-sm text-[#46554F]">
                        Total estimasi untuk <span class="font-semibold text-[#1E2A26]">{{ $bookmarkedDestinations->count() }}</span> destinasi tersimpan
                    </p>
                    <p class="mt-1 text-xs text-[#5A6B64]">
                        Dihitung berdasarkan tarif masuk standar domestik per orang (di luar biaya parkir atau sewa perahu opsional).
                    </p>
                </div>
                <div class="rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-5 py-4 text-left sm:text-right">
                    <span class="block font-mono text-[10px] tracking-wider text-[#5A6B64] uppercase">Total Estimasi Tiket</span>
                    <span class="mt-1 block font-mono text-2xl font-semibold text-[#1F5E4D] sm:text-3xl">
                        {{ $formattedTotalEstimatedTicket }}
                    </span>
                </div>
            </div>
        </section>

        {{-- Daftar Destinasi Tersimpan --}}
        @if ($bookmarkedDestinations->isEmpty())
            <div class="mt-8 rounded-xl border border-dashed border-[#C7D2CC] bg-white px-6 py-14 text-center">
                <p class="font-serif text-xl font-semibold text-[#1E2A26]">Daftar Kunjungan Anda masih kosong</p>
                <p class="mt-1.5 text-sm text-[#5A6B64]">
                    Pilih destinasi menarik di Aceh dan klik "Simpan ke Daftar Kunjungan" untuk menyusun rencana perjalanan serta menghitung total biaya tiket.
                </p>
                <a
                    href="{{ route('destinations.index') }}"
                    class="mt-5 inline-flex items-center rounded-lg bg-[#1F5E4D] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#184B3D]"
                >
                    Eksplorasi Destinasi Aceh
                </a>
            </div>
        @else
            <div class="mt-6 divide-y divide-[#E8EEEA] overflow-hidden rounded-xl border border-[#DCE4DF] bg-white">
                @foreach ($bookmarkedDestinations as $destination)
                    <article class="flex flex-col justify-between gap-4 p-5 sm:flex-row sm:items-center">
                        <div class="min-w-0 space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2 font-mono text-[10px] uppercase">
                                <span class="font-semibold text-[#1F5E4D]">{{ $destination->regency?->name }}</span>
                                <span class="text-[#C7D2CC]">·</span>
                                <span class="text-[#5A6B64]">{{ $destination->category?->name }}</span>
                            </div>

                            <h2 class="font-serif text-lg font-semibold text-[#1E2A26] sm:text-xl">
                                <a href="{{ route('destinations.show', $destination) }}" class="hover:text-[#1F5E4D]">
                                    {{ $destination->name }}
                                </a>
                            </h2>

                            <p class="text-xs text-[#5A6B64]">
                                <span class="font-semibold text-[#1E2A26]">Jam Buka:</span> {{ $destination->opening_hours }}
                            </p>
                            <p class="text-xs text-[#46554F]">
                                <span class="font-semibold text-[#1E2A26]">Rincian Tarif:</span> {{ $destination->ticket_price }}
                            </p>
                        </div>

                        <div class="flex shrink-0 flex-col items-stretch gap-3 sm:items-end">
                            <span class="self-start rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-1 font-mono text-sm font-semibold text-[#1F5E4D] sm:self-end">
                                {{ $destination->formattedEstimatedTicket() }}
                            </span>

                            <div class="flex items-center gap-2">
                                <a
                                    href="{{ route('destinations.show', $destination) }}"
                                    class="inline-flex min-h-[38px] flex-1 items-center justify-center rounded-lg bg-[#1E2A26] px-4 py-2 text-xs font-semibold text-white transition hover:bg-[#1F5E4D] sm:flex-none"
                                >
                                    Lihat Panduan
                                </a>
                                <form action="{{ route('destinations.bookmark.toggle', $destination) }}" method="POST">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="min-h-[38px] rounded-lg border border-[#DCE4DF] bg-white px-3.5 py-2 text-xs font-semibold text-[#9E3F3B] transition hover:border-[#9E3F3B] hover:bg-[#FDF3F2] cursor-pointer"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
