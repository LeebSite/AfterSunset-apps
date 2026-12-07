<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Menu contoh gaya prasmanan (bofet) dan angkringan:
     * lauk bisa diambil per item, minuman dan camilan khas angkringan.
     * Aman dijalankan ulang: menu dicari berdasarkan nama dulu.
     */
    public function run(): void
    {
        $makanan = Kategori::firstOrCreate(['nama' => 'Makanan']);
        $minuman = Kategori::firstOrCreate(['nama' => 'Minuman']);
        $camilan = Kategori::firstOrCreate(['nama' => 'Camilan']);

        $menus = [
            // Makanan — prasmanan / angkringan
            ['nama' => 'Nasi Putih', 'harga' => 5000, 'kategori_id' => $makanan->id],
            ['nama' => 'Nasi Kucing', 'harga' => 3000, 'kategori_id' => $makanan->id],
            ['nama' => 'Nasi Goreng AfterSunset', 'harga' => 15000, 'kategori_id' => $makanan->id],
            ['nama' => 'Mie Goreng Jawa', 'harga' => 12000, 'kategori_id' => $makanan->id],
            ['nama' => 'Indomie Goreng Telur', 'harga' => 12000, 'kategori_id' => $makanan->id],
            ['nama' => 'Ayam Goreng Kampung', 'harga' => 12000, 'kategori_id' => $makanan->id],
            ['nama' => 'Ayam Bakar Kecap', 'harga' => 13000, 'kategori_id' => $makanan->id],
            ['nama' => 'Ikan Lele Goreng', 'harga' => 10000, 'kategori_id' => $makanan->id],
            ['nama' => 'Telur Balado', 'harga' => 5000, 'kategori_id' => $makanan->id],
            ['nama' => 'Sate Usus', 'harga' => 3000, 'kategori_id' => $makanan->id],
            ['nama' => 'Sate Telur Puyuh', 'harga' => 3000, 'kategori_id' => $makanan->id],
            ['nama' => 'Sate Ati Ampela', 'harga' => 4000, 'kategori_id' => $makanan->id],
            ['nama' => 'Tempe Orek', 'harga' => 4000, 'kategori_id' => $makanan->id],
            ['nama' => 'Tahu Bacem', 'harga' => 3000, 'kategori_id' => $makanan->id],
            ['nama' => 'Sayur Lodeh', 'harga' => 6000, 'kategori_id' => $makanan->id],
            ['nama' => 'Sayur Nangka', 'harga' => 6000, 'kategori_id' => $makanan->id],
            ['nama' => 'Sambal Terasi', 'harga' => 2000, 'kategori_id' => $makanan->id],

            // Minuman — angkringan
            ['nama' => 'Teh Manis Panas', 'harga' => 5000, 'kategori_id' => $minuman->id],
            ['nama' => 'Es Teh Manis', 'harga' => 6000, 'kategori_id' => $minuman->id],
            ['nama' => 'Kopi Tubruk', 'harga' => 6000, 'kategori_id' => $minuman->id],
            ['nama' => 'Kopi Susu Gula Aren', 'harga' => 10000, 'kategori_id' => $minuman->id],
            ['nama' => 'Wedang Jahe', 'harga' => 8000, 'kategori_id' => $minuman->id],
            ['nama' => 'Wedang Uwuh', 'harga' => 8000, 'kategori_id' => $minuman->id],
            ['nama' => 'Es Jeruk Peras', 'harga' => 7000, 'kategori_id' => $minuman->id],
            ['nama' => 'Es Kelapa Muda', 'harga' => 10000, 'kategori_id' => $minuman->id],
            ['nama' => 'Jus Alpukat', 'harga' => 12000, 'kategori_id' => $minuman->id],
            ['nama' => 'Air Mineral', 'harga' => 5000, 'kategori_id' => $minuman->id],

            // Camilan — gorengan angkringan
            ['nama' => 'Pisang Goreng', 'harga' => 5000, 'kategori_id' => $camilan->id],
            ['nama' => 'Tahu Isi', 'harga' => 2000, 'kategori_id' => $camilan->id],
            ['nama' => 'Bakwan Jagung', 'harga' => 2000, 'kategori_id' => $camilan->id],
            ['nama' => 'Singkong Goreng', 'harga' => 5000, 'kategori_id' => $camilan->id],
            ['nama' => 'Roti Bakar Coklat Keju', 'harga' => 8000, 'kategori_id' => $camilan->id],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate(
                ['nama' => $menu['nama']],
                [
                    'harga' => $menu['harga'],
                    'kategori_id' => $menu['kategori_id'],
                    'gambar' => 'images/menu-placeholder.svg',
                ]
            );
        }
    }
}
