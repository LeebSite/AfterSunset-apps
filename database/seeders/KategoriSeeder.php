<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Makanan', 'Minuman', 'Camilan'] as $nama) {
            Kategori::firstOrCreate(['nama' => $nama]);
        }
    }
}
