@extends('layouts.admin')

@section('title', "Edit {$destination->name} — VisitAceh Admin")

@section('content')
    <div class="mb-6 border-b border-[#DCE4DF] pb-4">
        <a href="{{ route('admin.destinations.index') }}" class="font-mono text-xs text-[#1F5E4D] hover:underline">
            &larr; Kembali ke Daftar Destinasi
        </a>
        <h1 class="mt-2 font-serif text-2xl font-semibold tracking-tight text-[#1E2A26] sm:text-3xl">Edit Destinasi: {{ $destination->name }}</h1>
        <p class="mt-1 text-sm text-[#5A6B64]">
            Perbarui informasi akses jalan, fasilitas, aturan syariat, maupun foto destinasi.
        </p>
    </div>

    <form action="{{ route('admin.destinations.update', $destination) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.destinations._form')
    </form>
@endsection
