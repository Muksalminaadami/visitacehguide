@extends('layouts.admin')

@section('title', 'Kelola Destinasi — VisitAceh Admin')

@section('content')
    <div class="flex flex-col justify-between gap-4 border-b border-[#DCE4DF] pb-5 sm:flex-row sm:items-end">
        <div>
            <p class="font-mono text-[10px] tracking-[0.12em] text-[#1F5E4D] uppercase">Basis Data Wisata</p>
            <h1 class="mt-1 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-3xl">Daftar Destinasi Wisata</h1>
            <p class="mt-1 text-sm text-[#5A6B64]">
                Tambah, ubah, atau hapus destinasi beserta foto, fasilitas publik, aturan lokal, dan panduan transportasi.
            </p>
        </div>

        <a
            href="{{ route('admin.destinations.create') }}"
            class="inline-flex min-h-[40px] items-center justify-center rounded-lg bg-[#1F5E4D] px-4 py-2.5 text-xs font-semibold tracking-wide text-white uppercase transition hover:bg-[#184B3D]"
        >
            + Tambah Destinasi
        </a>
    </div>

    {{-- Pencarian & Filter --}}
    <form action="{{ route('admin.destinations.index') }}" method="GET" class="mt-6 grid gap-3 rounded-xl border border-[#DCE4DF] bg-white p-4 sm:grid-cols-12">
        <div class="sm:col-span-5">
            <input
                type="text"
                name="q"
                value="{{ $filters['q'] }}"
                placeholder="Cari nama destinasi atau alamat..."
                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
            >
        </div>

        <div class="sm:col-span-4">
            <select
                name="regency"
                class="w-full rounded-lg border border-[#DCE4DF] bg-[#FAFBF9] px-3.5 py-2.5 text-sm text-[#1E2A26] focus:border-[#1F5E4D] focus:bg-white focus:ring-1 focus:ring-[#1F5E4D] focus:outline-none"
            >
                <option value="">Semua Kabupaten / Kota</option>
                @foreach ($regencies as $regency)
                    <option value="{{ $regency->slug }}" @selected($filters['regency'] === $regency->slug)>
                        {{ $regency->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex items-center gap-2 sm:col-span-3">
            <button
                type="submit"
                class="min-h-[40px] flex-1 rounded-lg bg-[#1E2A26] px-4 py-2 text-xs font-semibold tracking-wide text-white uppercase transition hover:bg-[#1F5E4D] cursor-pointer"
            >
                Filter
            </button>
            @if ($filters['q'] !== '' || $filters['regency'] !== '')
                <a
                    href="{{ route('admin.destinations.index') }}"
                    class="inline-flex min-h-[40px] items-center rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-2 text-xs font-semibold text-[#1E2A26] hover:bg-[#E2EBE6]"
                >
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- Daftar Kartu Mobile (< md) --}}
    <div class="mt-6 space-y-3 md:hidden">
        @forelse ($destinations as $destination)
            @php
                $imageUrl = $destination->resolvedImageUrl();
            @endphp
            <article class="rounded-xl border border-[#DCE4DF] bg-white p-4">
                <div class="flex items-start gap-3">
                    @if ($imageUrl)
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $destination->name }}"
                            class="h-14 w-16 shrink-0 rounded-lg border border-[#DCE4DF] object-cover"
                        >
                    @else
                        <div class="flex h-14 w-16 shrink-0 items-center justify-center rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] font-mono text-[10px] font-medium text-[#5A6B64]">
                            FOTO —
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="font-mono text-[10px] font-semibold text-[#1F5E4D] uppercase">{{ $destination->regency?->name }}</p>
                        <h2 class="truncate font-serif text-base font-semibold text-[#1E2A26]">{{ $destination->name }}</h2>
                        <p class="text-xs text-[#5A6B64]">{{ $destination->category?->name }} · {{ $destination->formattedEstimatedTicket() }}</p>
                    </div>
                </div>

                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach ($facilityLabels as $facilityKey => $facilityLabel)
                        @if ($destination->hasFacility($facilityKey))
                            <span class="rounded border border-[#C6DAD0] bg-[#EDF2EF] px-2 py-0.5 text-[10px] font-medium text-[#1F5E4D]">
                                {{ $facilityLabel }}
                            </span>
                        @endif
                    @endforeach
                </div>

                <div class="mt-4 flex items-center gap-2 border-t border-[#E8EEEA] pt-3">
                    <a
                        href="{{ route('destinations.show', $destination) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex-1 rounded-lg border border-[#DCE4DF] bg-white py-2 text-center text-xs font-medium text-[#5A6B64]"
                    >
                        Lihat
                    </a>
                    <a
                        href="{{ route('admin.destinations.edit', $destination) }}"
                        class="flex-1 rounded-lg border border-[#DCE4DF] bg-[#EDF2EF] py-2 text-center text-xs font-semibold text-[#1E2A26]"
                    >
                        Edit
                    </a>
                    <form
                        action="{{ route('admin.destinations.destroy', $destination) }}"
                        method="POST"
                        class="flex-1"
                        onsubmit="return confirm('Yakin ingin menghapus destinasi {{ addslashes($destination->name) }}?');"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="w-full rounded-lg border border-[#DCE4DF] bg-white py-2 text-xs font-semibold text-[#9E3F3B] cursor-pointer"
                        >
                            Hapus
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-xl border border-[#DCE4DF] bg-white p-8 text-center text-sm text-[#5A6B64]">
                Belum ada data destinasi yang sesuai.
            </div>
        @endforelse
    </div>

    {{-- Tabel Destinasi Desktop (md+) --}}
    <div class="mt-6 hidden overflow-hidden rounded-xl border border-[#DCE4DF] bg-white md:block">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-[#DCE4DF] text-left text-sm">
                <thead class="bg-[#F4F6F4] font-mono text-[10px] font-semibold tracking-wider text-[#5A6B64] uppercase">
                    <tr>
                        <th class="px-5 py-3.5">Destinasi</th>
                        <th class="px-4 py-3.5">Wilayah &amp; Kategori</th>
                        <th class="px-4 py-3.5">Tiket &amp; Jam Buka</th>
                        <th class="px-4 py-3.5">Fasilitas Tersedia</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E8EEEA]">
                    @forelse ($destinations as $destination)
                        @php
                            $imageUrl = $destination->resolvedImageUrl();
                        @endphp
                        <tr class="hover:bg-[#F4F6F4]/70">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3.5">
                                    @if ($imageUrl)
                                        <img
                                            src="{{ $imageUrl }}"
                                            alt="{{ $destination->name }}"
                                            class="h-12 w-16 shrink-0 rounded-md border border-[#DCE4DF] object-cover"
                                        >
                                    @else
                                        <div class="flex h-12 w-16 shrink-0 items-center justify-center rounded-md border border-[#DCE4DF] bg-[#EDF2EF] font-mono text-[10px] font-medium text-[#5A6B64]">
                                            FOTO —
                                        </div>
                                    @endif

                                    <div>
                                        <p class="font-serif text-base font-semibold text-[#1E2A26]">{{ $destination->name }}</p>
                                        <p class="font-mono text-[11px] text-[#5A6B64]">/{{ $destination->slug }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4">
                                <p class="text-xs font-semibold text-[#1E2A26]">{{ $destination->regency?->name }}</p>
                                <p class="text-xs text-[#5A6B64]">{{ $destination->category?->name }}</p>
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-mono text-xs font-semibold text-[#1F5E4D]">{{ $destination->formattedEstimatedTicket() }}</p>
                                <p class="max-w-xs truncate text-xs text-[#5A6B64]" title="{{ $destination->opening_hours }}">
                                    {{ $destination->opening_hours }}
                                </p>
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex max-w-xs flex-wrap gap-1.5">
                                    @foreach ($facilityLabels as $facilityKey => $facilityLabel)
                                        @if ($destination->hasFacility($facilityKey))
                                            <span class="rounded border border-[#C6DAD0] bg-[#EDF2EF] px-2 py-0.5 text-[11px] font-medium text-[#1F5E4D]">
                                                {{ $facilityLabel }}
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>

                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <a
                                        href="{{ route('destinations.show', $destination) }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="rounded-md border border-[#DCE4DF] bg-white px-2.5 py-1.5 text-xs font-medium text-[#5A6B64] transition hover:border-[#1E2A26] hover:text-[#1E2A26]"
                                    >
                                        Lihat
                                    </a>
                                    <a
                                        href="{{ route('admin.destinations.edit', $destination) }}"
                                        class="rounded-md border border-[#DCE4DF] bg-[#EDF2EF] px-3 py-1.5 text-xs font-semibold text-[#1E2A26] transition hover:border-[#1F5E4D]"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        action="{{ route('admin.destinations.destroy', $destination) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus destinasi {{ addslashes($destination->name) }}?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-md border border-[#DCE4DF] bg-white px-3 py-1.5 text-xs font-semibold text-[#9E3F3B] transition hover:border-[#9E3F3B] hover:bg-[#FDF3F2] cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-[#5A6B64]">
                                Belum ada data destinasi yang sesuai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($destinations->hasPages())
            <div class="border-t border-[#DCE4DF] px-5 py-4">
                {{ $destinations->links() }}
            </div>
        @endif
    </div>

    @if ($destinations->hasPages())
        <div class="mt-4 md:hidden">
            {{ $destinations->links() }}
        </div>
    @endif
@endsection
