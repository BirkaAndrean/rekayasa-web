@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
<style>
    body {
        background-color: #f8fafc;
    }

    .detail-container {
        max-width: 800px;
        margin: 40px auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 30px;
    }

    .profile-image {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #dee2e6;
        margin-bottom: 20px;
    }

    h2 {
        font-weight: 600;
        color: #333;
        text-align: center;
        margin-bottom: 30px;
    }

    .info-item {
        margin-bottom: 10px;
        font-size: 16px;
        color: #444;
    }

    .info-label {
        font-weight: bold;
        width: 150px;
        display: inline-block;
        color: #555;
    }

    .btn {
        border-radius: 8px;
    }
</style>

<div class="detail-container">
    <h2>Detail Mahasiswa</h2>

    <div class="text-center">
        @if ($mahasiswa->gambar && file_exists(storage_path('app/public/' . $mahasiswa->gambar)))
            <img src="{{ asset('storage/' . $mahasiswa->gambar) }}" 
                 alt="{{ $mahasiswa->nama }}" class="profile-image">
        @else
            <img src="https://via.placeholder.com/150?text=No+Image" 
                 alt="No Image" class="profile-image">
        @endif
    </div>

    <div class="mt-3">
        <div class="info-item"><span class="info-label">Nama:</span> {{ $mahasiswa->nama }}</div>
        <div class="info-item"><span class="info-label">NIM:</span> {{ $mahasiswa->nim }}</div>
        <div class="info-item"><span class="info-label">Prodi:</span> {{ $mahasiswa->prodi ?? '-' }}</div>
        <div class="info-item"><span class="info-label">Angkatan:</span> {{ $mahasiswa->angkatan ?? '-' }}</div>
        <div class="info-item"><span class="info-label">Tanggal Lahir:</span> {{ $mahasiswa->tgl_lahir ?? '-' }}</div>
        <div class="info-item"><span class="info-label">No HP:</span> {{ $mahasiswa->no_hp ?? '-' }}</div>
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary px-4">Kembali</a>
        <a href="{{ route('mahasiswa.edit', $mahasiswa->id) }}" class="btn btn-warning px-4">Edit</a>
    </div>
</div>
@endsection
