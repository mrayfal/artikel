@extends('layouts.app')

@section('content')
<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>Daftar Artikel</h3>
        <a href="{{ route('artikel.create') }}" class="btn btn-primary">Tambah Artikel</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Judul</th>
                <th>Gambar</th>
                <th>Tanggal</th>
                <th>Penulis</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($artikel as $a)
            <tr>
                <td>{{ $a->judul }}</td>

                <td>
                    @if($a->gambar_1)
                        <img src="{{ asset('storage/'.$a->gambar_1) }}" width="80">
                    @else
                        <span class="text-muted">Tidak ada</span>
                    @endif
                </td>

                <td>{{ $a->tanggal }}</td>
                <td>{{ $a->penulis }}</td>

                <td>
                    <a href="{{ route('artikel.show', $a->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('artikel.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('artikel.destroy', $a->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus artikel?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Pagination -->
    {{ $artikel->links() }}

</div>
@endsection
