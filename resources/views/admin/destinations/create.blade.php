@extends('layouts.admin')

@section('title', 'Tambah Destinasi — VisitAceh Admin')

@section('content')
    <div class="mb-6 border-b border-[#DCE4DF] pb-4">
        <a href="{{ route('admin.destinations.index') }}" class="font-mono text-xs text-[#1F5E4D] hover:underline">
            &larr; Kembali ke Daftar Destinasi
        </a>
        <h1 class="mt-2 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-3xl">Tambah Destinasi Baru</h1>
        <p class="mt-1 text-sm text-[#5A6B64]">
            Lengkapi informasi praktis lapangan untuk ditampilkan pada VisitAceh Guide.
        </p>
    </div>

    <form action="{{ route('admin.destinations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.destinations._form')
    </form>
@endsection
