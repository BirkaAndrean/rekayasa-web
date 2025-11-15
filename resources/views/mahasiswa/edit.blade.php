@extends('layouts.app')

@section('content')
<style>
    body {
        background-color: #f9fafb;
    }

    .form-container {
        max-width: 600px;
        margin: 40px auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        padding: 30px 40px;
    }

    .form-container h2 {
        text-align: center;
        margin-bottom: 25px;
        font-weight: 600;
        color: #333;
    }

    label {
        font-weight: 500;
        color: #444;
    }

    .form-control {
        border-radius: 10px;
    }

    .btn-warning {
        border-radius: 10px;
        background-color: #ffc107;
        border: none;
        color: #000;
    }

    .btn-secondary {
        border-radius: 10px;
    }
</style>
<div class="container mt-4">
<div class="form-container">
    <h2>Edit Data Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" value="{{ $mahasiswa->nim }}" required>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $mahasiswa->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Program Studi</label>
            <input type="text" name="prodi" class="form-control" value="{{ $mahasiswa->prodi }}">
        </div>

        <div class="mb-3">
            <label>Angkatan</label>
            <input type="text" name="angkatan" class="form-control" value="{{ $mahasiswa->angkatan }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control" value="{{ $mahasiswa->tgl_lahir }}">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $mahasiswa->no_hp }}">
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
            @if ($mahasiswa->gambar)
                <div class="mt-2">
                    <img src="{{ asset('storage/images/' . $mahasiswa->gambar) }}" alt="Foto Mahasiswa" width="120" class="rounded shadow-sm">
                </div>
            @endif
        </div>

        <div class="text-center">
            <button class="btn btn-warning px-4">Update</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection
<a class="btn btn-secondary">Batal</a>
    </form>
</div>

