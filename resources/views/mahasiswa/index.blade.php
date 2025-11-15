@extends('layouts.app')

@section('title', 'Daftar Mahasiswa')

@section('content')
<style>
    body {
        background-color: #f8fafc;
    }

    .table-container {
        max-width: 1100px;
        margin: 40px auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        padding: 25px 30px;
    }

    h2 {
        text-align: center;
        font-weight: 600;
        margin-bottom: 25px;
        color: #333;
    }

    table th, table td {
        vertical-align: middle !important;
        text-align: center;
    }

    .table img {
        width: 60px;
        height: 60px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #eee;
    }

    .btn {
        border-radius: 8px;
        font-size: 14px;
    }

    .pagination {
        margin-top: 20px;
    }
</style>

<div class="table-container">
    <h2>Daftar Mahasiswa</h2>

    <div class="text-end mb-3">
        <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary shadow-sm">
            + Tambah Mahasiswa
        </a>
    </div>

    {{-- Pesan Sukses --}}
    @if(session('success'))
        <div class="alert alert-success text-center">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered table-striped align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama</th>
                <th>NIM</th>
                <th>Prodi</th>
                <th>Angkatan</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswa as $index => $mhs)
                <tr>
                    <td>{{ $index + $mahasiswa->firstItem() }}</td>
                    <td>
                        @if($mhs->gambar)
                            <img src="{{ asset('storage/images/' . $mhs->gambar) }}" alt="{{ $mhs->nama }}">
                        @else
                            <img src="https://via.placeholder.com/60?text=No+Img" alt="Tidak ada gambar">
                        @endif
                    </td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->nim }}</td>
                    <td>{{ $mhs->prodi ?? '-' }}</td>
                    <td>{{ $mhs->angkatan ?? '-' }}</td>
                    <td>{{ $mhs->no_hp ?? '-' }}</td>
                    <td>
                        <a href="{{ route('mahasiswa.show', $mhs->id) }}" class="btn btn-info btn-sm">Detail</a>
                        <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus data ini?')">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Belum ada data mahasiswa</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-center mt-3">
        {{ $mahasiswa->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
