<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BukuSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('bukus')->insert([
            [
                'Judul' => 'Laskar Pelangi',
                'Penulis' => 'Andrea Hirata',
                'Penerbit' => 'Bentang',
                'TahunTerbit' => 2005
            ],
            [
                'Judul' => 'Bumi',
                'Penulis' => 'Tere Liye',
                'Penerbit' => 'Gramedia',
                'TahunTerbit' => 2014
            ],
            [
                'Judul' => 'Negeri 5 Menara',
                'Penulis' => 'Ahmad Fuadi',
                'Penerbit' => 'Gramedia',
                'TahunTerbit' => 2009
            ],
            [
                'Judul' => 'Dilan 1990',
                'Penulis' => 'Pidi Baiq',
                'Penerbit' => 'Mizan',
                'TahunTerbit' => 2014
            ],
            [
                'Judul' => 'Ayat Ayat Cinta',
                'Penulis' => 'Habiburrahman El Shirazy',
                'Penerbit' => 'Republika',
                'TahunTerbit' => 2004
            ],
            [
                'Judul' => 'Perahu Kertas',
                'Penulis' => 'Dee Lestari',
                'Penerbit' => 'Bentang',
                'TahunTerbit' => 2009
            ]
        ]);
    }
}
