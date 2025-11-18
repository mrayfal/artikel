@extends('layouts.app')

@section('content')
<div class="container col-md-8 bg-white p-4 rounded shadow">

    <h2 class="fw-bold mb-3">Buat Artikel</h2>

    <form action="{{ route('artikel.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label class="fw-bold">Judul</label>
        <input type="text" name="judul" class="form-control mb-3" required>

        <label class="fw-bold">Gambar 1</label>
        <input type="file" name="gambar_1" class="form-control mb-3">

        <label class="fw-bold">Tanggal</label>
        <input type="date" name="tanggal" class="form-control mb-3">

        <label class="fw-bold">Penulis</label>
        <input type="text" name="penulis" class="form-control mb-3">

        <label class="fw-bold">Deskripsi 1</label>
        <textarea name="deskripsi_1" class="form-control mb-3"></textarea>

        <label class="fw-bold">Materi PDF</label>
        <input type="file" name="materi_pdf" class="form-control mb-3">

        <label class="fw-bold">Gambar 2</label>
        <input type="file" name="gambar_2" class="form-control mb-3">

        <label class="fw-bold">Deskripsi 2</label>
        <textarea name="deskripsi_2" class="form-control mb-4"></textarea>

        <button class="btn btn-primary">Simpan Artikel</button>
    </form>

</div>
@endsection
