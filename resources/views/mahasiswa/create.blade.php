@extends('layouts.app')

@section('content')
<style>
    /* Tambahan CSS agar tampilan menyatu dan elegan */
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

    .btn-success {
        background-color: #198754;
        border-radius: 10px;
    }

    .btn-secondary {
        border-radius: 10px;
    }
</style>

<div class="form-container">
    <h2>Tambah Data Mahasiswa</h2>

    <form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>NIM</label>
            <input type="text" name="nim" class="form-control" placeholder="Masukkan NIM" required>
        </div>

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama" required>
        </div>

        <div class="mb-3">
            <label>Program Studi</label>
            <input type="text" name="prodi" class="form-control" placeholder="Masukkan Prodi">
        </div>

        <div class="mb-3">
            <label>Angkatan</label>
            <input type="text" name="angkatan" class="form-control" placeholder="Contoh: 2023">
        </div>

        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control">
        </div>

        <div class="mb-3">
            <label>No HP</label>
            <input type="text" name="no_hp" class="form-control" placeholder="Masukkan No HP">
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control">
        </div>

        <div class="text-center">
            <button class="btn btn-success px-4">Simpan</button>
            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary px-4">Kembali</a>
        </div>
    </form>
</div>
@endsection
