<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    /**
     * Tampilkan daftar mahasiswa
     */
    public function index()
    {
        $mahasiswa = Mahasiswa::latest()->paginate(6);
        return view('mahasiswa.index', compact('mahasiswa'));
    }

    /**
     * Tampilkan form tambah data
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Simpan data mahasiswa baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20|unique:mahasiswas,nim',
            'prodi' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'angkatan' => 'nullable|string|max:10',
            'tgl_lahir' => 'nullable|date',
            'no_hp' => 'nullable|string|max:20',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload gambar (kalau ada)
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $gambarPath = $fileName;
        }

        // Simpan data
        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'jurusan' => $request->jurusan,
            'angkatan' => $request->angkatan,
            'tgl_lahir' => $request->tgl_lahir,
            'no_hp' => $request->no_hp,
            'gambar' => $gambarPath,
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil ditambahkan!');
    }

    /**
     * Tampilkan detail mahasiswa
     */
    public function show($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Form edit
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mahasiswa'));
    }

    /**
     * Update data mahasiswa
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:20|unique:mahasiswas,nim,' . $id,
            'prodi' => 'nullable|string|max:100',
            'jurusan' => 'nullable|string|max:100',
            'angkatan' => 'nullable|string|max:10',
            'tgl_lahir' => 'nullable|date',
            'no_hp' => 'nullable|string|max:20',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($id);

        // Update gambar jika ada file baru
        if ($request->hasFile('gambar')) {
            $file = $request->file('gambar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images'), $fileName);
            $mahasiswa->gambar = $fileName;
        }

        $mahasiswa->update($request->except('gambar'));
        $mahasiswa->save();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil diperbarui!');
    }

    /**
     * Hapus data mahasiswa
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        // Hapus gambar fisik
        if ($mahasiswa->gambar && file_exists(public_path('images/' . $mahasiswa->gambar))) {
            unlink(public_path('images/' . $mahasiswa->gambar));
        }

        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data berhasil dihapus!');
    }
}
