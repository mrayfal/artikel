@extends('layouts.app')

@section('content')

<style>
    .kartu-artikel {
        transition: 0.2s;
    }
    .kartu-artikel:hover {
        transform: scale(1.02);
    }
</style>

<div class="container">

    {{-- SLIDER BERITA --}}
    <div id="sliderBerita" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner">

            @foreach($artikel_terbaru as $index => $a)
            <div class="carousel-item @if($index==0) active @endif">
                @if($a->gambar_1)
                <img src="{{ asset('storage/'.$a->gambar_1) }}" class="d-block w-100" style="height:380px; object-fit:cover;">
                @endif
                <div class="carousel-caption bg-dark bg-opacity-50 p-3 rounded">
                    <h4 class="fw-bold">{{ $a->judul }}</h4>
                </div>
            </div>
            @endforeach

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#sliderBerita" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#sliderBerita" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>

    {{-- GRID ARTIKEL --}} 
    <h3 class="fw-bold mb-3">Artikel Terbaru</h3>

    <div class="row">
        @foreach($artikel_terbaru as $a)
        <div class="col-md-4">
            <div class="card kartu-artikel mb-4 shadow-sm">

                @if($a->gambar_1)
                <img src="{{ asset('storage/'.$a->gambar_1) }}" class="card-img-top" style="height:180px; object-fit:cover;">
                @endif

                <div class="card-body">
                    <h5 class="fw-bold">{{ $a->judul }}</h5>
                    <p class="text-muted">{{ $a->tanggal }} — {{ $a->penulis }}</p>

                    <p>{{ Str::limit($a->deskripsi_1, 100) }}</p>

                    <a href="{{ route('artikel.show', $a->id) }}" class="btn btn-outline-primary btn-sm">
                        Baca selengkapnya
                    </a>
                </div>

            </div>
        </div>
        @endforeach
    </div>

</div>

@endsection
