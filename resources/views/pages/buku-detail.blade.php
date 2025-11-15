@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="card shadow-sm">
        <div class="row g-0">
            <div class="col-md-4">
                <img src="{{ asset('images/' . $buku->gambar) }}" 
                     alt="{{ $buku->judul }}" 
                     class="img-fluid rounded-start" 
                     style="height: 100%; object-fit: cover;">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h2 class="card-title">{{ $buku->judul }}</h2>
                    <p><strong>Penulis:</strong> {{ $buku->penulis }}</p>
                    <p><strong>Penerbit:</strong> {{ $buku->penerbit }}</p>
                    <p><strong>Tahun Terbit:</strong> {{ $buku->tahun_terbit }}</p>
                    <p><strong>ISBN:</strong> {{ $buku->isbn }}</p>
                    @if($buku->deskripsi)
                    <p><strong>Deskripsi:</strong></p>
                    <p>{{ $buku->deskripsi }}</p>
                    @endif

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary mt-3">
                        Kembali ke Daftar Buku
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
