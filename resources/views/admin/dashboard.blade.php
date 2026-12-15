@extends('layouts.admin')

@section('title', 'Dashboard Admin — VisitAceh Guide')

@section('content')
    <div class="flex flex-col justify-between gap-4 border-b border-[#DCE4DF] pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="font-mono text-[10px] tracking-[0.12em] text-[#1F5E4D] uppercase">Ikhtisar Sistem</p>
            <h1 class="mt-1 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-3xl">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-[#5A6B64]">
                Ringkasan data pariwisata VisitAceh Guide yang siap dikelola.
            </p>
        </div>

        <a
            href="{{ route('admin.destinations.create') }}"
            class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#1F5E4D] px-4 py-2.5 text-xs font-semibold tracking-wide text-white uppercase transition hover:bg-[#184B3D]"
        >
            + Tambah Destinasi
        </a>
    </div>

    {{-- Kartu Ringkasan --}}
    <section class="mt-6 grid divide-y divide-[#E8EEEA] overflow-hidden rounded-xl border border-[#DCE4DF] bg-white sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        <div class="p-5 sm:p-6">
            <p class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Total Destinasi</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-[#1F5E4D] sm:text-4xl">{{ $totalDestinations }}</p>
            <p class="mt-1 text-xs text-[#5A6B64]">Panduan destinasi aktif di database</p>
            <a href="{{ route('admin.destinations.index') }}" class="mt-4 inline-block text-xs font-semibold text-[#1F5E4D] hover:underline">
                Kelola Semua Destinasi &rarr;
            </a>
        </div>

        <div class="p-5 sm:p-6">
            <p class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Kabupaten / Kota</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-[#1E2A26] sm:text-4xl">{{ $totalRegencies }}</p>
            <p class="mt-1 text-xs text-[#5A6B64]">Wilayah cakupan Provinsi Aceh</p>
        </div>

        <div class="p-5 sm:p-6">
            <p class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">Kategori Wisata</p>
            <p class="mt-2 font-serif text-3xl font-semibold text-[#8A6232] sm:text-4xl">{{ $totalCategories }}</p>
            <p class="mt-1 text-xs text-[#5A6B64]">Klasifikasi wisata fungsional</p>
        </div>
    </section>

    {{-- Sebaran per Kabupaten & Kategori --}}
    <section class="mt-7 grid gap-6 lg:grid-cols-2">
        <div class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
            <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26]">Distribusi per Kabupaten / Kota</h2>
            <div class="divide-y divide-[#E8EEEA]">
                @foreach ($regencies as $regency)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <span class="font-medium text-[#1E2A26]">{{ $regency->name }}</span>
                        <span class="font-mono text-xs font-semibold text-[#1F5E4D]">
                            {{ $regency->destinations_count }} destinasi
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
            <h2 class="border-b border-[#E8EEEA] pb-3 font-serif text-lg font-semibold text-[#1E2A26]">Distribusi per Kategori Wisata</h2>
            <div class="divide-y divide-[#E8EEEA]">
                @foreach ($categories as $category)
                    <div class="flex items-center justify-between py-3 text-sm">
                        <span class="font-medium text-[#1E2A26]">{{ $category->name }}</span>
                        <span class="font-mono text-xs font-semibold text-[#8A6232]">
                            {{ $category->destinations_count }} destinasi
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Destinasi Terbaru Diperbarui --}}
    <section class="mt-7 rounded-xl border border-[#DCE4DF] bg-white p-5 sm:p-6">
        <div class="flex items-center justify-between gap-3 border-b border-[#E8EEEA] pb-3">
            <h2 class="font-serif text-lg font-semibold text-[#1E2A26]">Destinasi Terakhir Diperbarui</h2>
            <a href="{{ route('admin.destinations.index') }}" class="text-xs font-semibold text-[#1F5E4D] hover:underline">
                Lihat Semua &rarr;
            </a>
        </div>

        {{-- Daftar Mobile (< md) --}}
        <div class="divide-y divide-[#E8EEEA] md:hidden">
            @foreach ($recentDestinations as $destination)
                <div class="flex items-center justify-between gap-3 py-3.5">
                    <div class="min-w-0">
                        <p class="truncate font-serif font-semibold text-[#1E2A26]">{{ $destination->name }}</p>
                        <p class="text-xs text-[#5A6B64]">{{ $destination->regency?->name }} · {{ $destination->formattedEstimatedTicket() }}</p>
                    </div>
                    <a
                        href="{{ route('admin.destinations.edit', $destination) }}"
                        class="shrink-0 rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-1.5 text-xs font-semibold text-[#1E2A26]"
                    >
                        Edit
                    </a>
                </div>
            @endforeach
        </div>

        {{-- Tabel Desktop (md+) --}}
        <div class="mt-3 hidden overflow-x-auto md:block">
            <table class="min-w-full divide-y divide-[#E8EEEA] text-left text-sm">
                <thead>
                    <tr class="font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                        <th class="py-3 pr-4">Destinasi</th>
                        <th class="px-4 py-3">Kabupaten/Kota</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Tiket</th>
                        <th class="py-3 pl-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EEEA]">
                    @foreach ($recentDestinations as $destination)
                        <tr>
                            <td class="py-3 pr-4 font-serif font-semibold text-[#1E2A26]">{{ $destination->name }}</td>
                            <td class="px-4 py-3 text-xs text-[#5A6B64]">{{ $destination->regency?->name }}</td>
                            <td class="px-4 py-3 text-xs text-[#5A6B64]">{{ $destination->category?->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-[#1F5E4D]">{{ $destination->formattedEstimatedTicket() }}</td>
                            <td class="py-3 pl-4 text-right">
                                <a
                                    href="{{ route('admin.destinations.edit', $destination) }}"
                                    class="inline-flex rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-1 text-xs font-semibold text-[#1E2A26] hover:border-[#1F5E4D]"
                                >
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
