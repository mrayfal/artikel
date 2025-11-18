@extends('layouts.app')

@section('content')
<div class="container col-md-8 bg-white p-4 rounded shadow">

    <h2 class="fw-bold mb-3">Edit Artikel</h2>

    <form action="{{ route('artikel.update', $artikel->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="fw-bold">Judul</label>
        <input type="text" name="judul" class="form-control mb-3" value="{{ $artikel->judul }}" required>

        <label class="fw-bold">Gambar 1</label>
        <input type="file" name="gambar_1" class="form-control mb-3">

        @if($artikel->gambar_1)
        <img src="{{ asset('storage/'.$artikel->gambar_1) }}" width="150" class="rounded mb-3">
        @endif

        <label class="fw-bold">Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3" value="{{ $artikel->tanggal }}">

        <label class="fw-bold">Penulis</label>
        <input type="text" name="penulis" class="form-control mb-3" value="{{ $artikel->penulis }}">

        <label class="fw-bold">Deskripsi 1</label>
        <textarea name="deskripsi_1" class="form-control mb-3">{{ $artikel->deskripsi_1 }}</textarea>

        <label class="fw-bold">Materi PDF</label>
        <input type="file" name="materi_pdf" class="form-control mb-3">

        @if($artikel->materi_pdf)
        <a href="{{ asset('storage/'.$artikel->materi_pdf) }}" target="_blank">Lihat PDF</a>
        @endif

        <label class="fw-bold">Gambar 2</label>
        <input type="file" name="gambar_2" class="form-control mb-3">

        @if($artikel->gambar_2)
        <img src="{{ asset('storage/'.$artikel->gambar_2) }}" width="150" class="rounded mb-3">
        @endif

        <label class="fw-bold">Deskripsi 2</label>
        <textarea name="deskripsi_2" class="form-control mb-4">{{ $artikel->deskripsi_2 }}</textarea>

        <button class="btn btn-primary">Perbarui Artikel</button>
    </form>

</div>
@endsection
