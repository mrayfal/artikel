@extends('layouts.app')

@section('content')
<div class="container col-md-8 bg-white p-4 rounded shadow">

    <h1 class="fw-bold">{{ $artikel->judul }}</h1>

    @if($artikel->gambar_1)
        <img src="{{ asset('storage/'.$artikel->gambar_1) }}" class="img-fluid rounded mb-4">
    @endif

    <p class="text-muted">{{ $artikel->tanggal }} — {{ $artikel->penulis }}</p>

    <p>{{ $artikel->deskripsi_1 }}</p>

    @if($artikel->materi_pdf)
        <a href="{{ asset('storage/'.$artikel->materi_pdf) }}" target="_blank" class="btn btn-outline-primary mt-3">
            Buka Materi PDF
        </a>
    @endif

    @if($artikel->gambar_2)
        <hr class="my-4">
        <img src="{{ asset('storage/'.$artikel->gambar_2) }}" class="img-fluid rounded mb-4">
    @endif

    <p>{{ $artikel->deskripsi_2 }}</p>

</div>
@endsection
