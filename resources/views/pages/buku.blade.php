@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 text-center">Daftar Buku</h2>

    <div class="row">
        @foreach ($bukus as $buku)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <img src="{{ asset('images/' . $buku->gambar) }}" 
                         alt="{{ $buku->judul }}" 
                         class="card-img-top" 
                         style="height: 350px; object-fit: cover; object-position: top;">
                    <div class="card-body">
                        <h4 class="card-title text-center">{{ $buku->judul }}</h4>
                        <p class="text-center mb-1"><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                        <p class="text-center mb-3"><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
                        <div class="text-center">
                            <a href="{{ route('buku.detail', $buku->id) }}" class="btn btn-primary">
                                Detail
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $bukus->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
