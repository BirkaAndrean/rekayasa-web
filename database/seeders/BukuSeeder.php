<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('bukus')->insert([
            [
                'judul' => 'Atomic Habits',
                'penulis' => 'James Clear',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2005,
                'isbn' => '9789793062792',
                'deskripsi' => 'Kebiasaan baik.',
                'gambar' => 'atomichabits.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'penerbit' => 'Kompas',
                'tahun_terbit' => 2019,
                'isbn' => '9786024244799',
                'deskripsi' => 'Filsafat Yunani-Romawi Kuno Untuk Mental Tangguh di Masa Kini.',
                'gambar' => 'filosofi-teras.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'How To Win Friends & Influence People',
                'penulis' => 'Dale Carnegie',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2023,
                'isbn' => '9789792248074',
                'deskripsi' => 'Friends”.',
                'gambar' => 'how-to-win.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Psychologi of Money',
                'penulis' => 'Morgan Housel',
                'penerbit' => 'Baca.com',
                'tahun_terbit' => 2022,
                'isbn' => '9786027870414',
                'deskripsi' => 'Buku keuangan terbaik.',
                'gambar' => 'psychologi-of-money.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'The Intellegent Investor',
                'penulis' => 'Benjamin Graham',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 1949,
                'isbn' => '9789793210230',
                'deskripsi' => 'Kisah cinta penuh nilai religius yang berlatar Mesir.',
                'gambar' => 'the-intelegent-investor.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Cara Kaya ala Investor Dunia - WAREN BUFFET',
                'penulis' => 'Waren Buffet',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 1982,
                'isbn' => '9789796866113',
                'deskripsi' => 'Kisah seorang ronggeng bernama Srintil di pedesaan Jawa.',
                'gambar' => 'waren_Buffet_Cara_Kaya_Ala-Investor_Dunia.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Zero to One',
                'penulis' => 'Peter Thiel',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2016,
                'isbn' => '9786020822120',
                'deskripsi' => 'Dari 0 ke 1.',
                'gambar' => 'zero-to-one.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Madilog',
                'penulis' => 'Tan Malaka',
                'penerbit' => 'Gramedia Pustaka Utama',
                'tahun_terbit' => 2002,
                'isbn' => '9786020314410',
                'deskripsi' => 'Sejarah Indonesia.',
                'gambar' => 'madilog.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'The Walth of Nations ',
                'penulis' => 'Adam Smith',
                'penerbit' => 'Gramedia',
                'tahun_terbit' => 2006,
                'isbn' => '9789793062778',
                'deskripsi' => 'sejarah.',
                'gambar' => 'adam-smith.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Analisa Sekuritas',
                'penulis' => 'Benjamin Graham',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2009,
                'isbn' => '9789791227988',
                'deskripsi' => 'Margin 0f Safety.',
                'gambar' => 'analisa-sekuritas.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
