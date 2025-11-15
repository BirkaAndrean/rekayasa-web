<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    /**
     * Menampilkan daftar semua buku (dengan pagination)
     */
    public function index()
    {
        // Ambil semua data buku, 6 per halaman
        $bukus = Buku::paginate(6);

        // Kirim ke view resources/views/pages/buku.blade.php
        return view('pages.buku', compact('bukus'));
    }

   
    public function show($id)
    {
        // Cari buku berdasarkan ID
        $buku = Buku::findOrFail($id);

        // Kirim ke view resources/views/pages/buku-detail.blade.php
        return view('pages.buku-detail', compact('buku'));
    }
}
