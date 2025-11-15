<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        $mahasiswas = [

            [
        'nim' => '241011700075',
        'nama' => 'Birka Andrean',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'andi.jpg',
            ],

              [
        'nim' => '241011700074',
        'nama' => 'Petrus',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'bambang.jpg',
            ],

              [
        'nim' => '241011700073',
        'nama' => 'Afif',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'dewi.jpg',
            ],

              [
        'nim' => '241011700072',
        'nama' => 'Jokowi',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'fajar.jpg', 
            ],

              [
        'nim' => '241011700070',
        'nama' => 'jagur',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'fitrian.jpg',
            ],

              [
        'nim' => '241011700060',
        'nama' => 'Mahfud',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'lina.jpg',
            ],

              [
        'nim' => '241011700061',
        'nama' => 'Purbaya',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'rina.jpg',
            ],

              [
        'nim' => '241011700062',
        'nama' => 'M.Amin',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'rizky.jpg',
            ],

             [
        'nim' => '241011700066',
        'nama' => 'M.Amin',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'sari.jpg',
            ],

             [
        'nim' => '241011700055',
        'nama' => 'M.Amin',
        'prodi' => 'Sistem Informasi',
        'angkatan' => '2024',
        'tgl_lahir' => '2005-08-07',
        'no_hp' => '082133212568',
        'gambar' => 'yusuf.jpg',
            ],
        

        ];

        foreach ($mahasiswas as $mhs) {
    \App\Models\Mahasiswa::create($mhs);
}

    }
}
