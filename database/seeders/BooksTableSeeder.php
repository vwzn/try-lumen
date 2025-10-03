<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BooksTableSeeder extends Seeder
{
    public function run()
    {
        $books = [
            [
                'judul' => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'deskripsi' => 'Novel tentang persahabatan dan pendidikan',
                'tahun_terbit' => 2005,
                'penerbit' => 'Bentang Pustaka'
            ],
            [
                'judul' => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'deskripsi' => 'Novel sejarah tentang pergerakan nasional',
                'tahun_terbit' => 1980,
                'penerbit' => 'Hasta Mitra'
            ],
            [
                'judul' => 'Filosofi Teras',
                'penulis' => 'Henry Manampiring',
                'deskripsi' => 'Buku tentang filsafat stoisisme',
                'tahun_terbit' => 2018,
                'penerbit' => 'Kompas'
            ]
        ];

        foreach ($books as $book) {
            Book::create($book);
        }
    }
}