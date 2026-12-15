<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::truncate();

        $data = [
            ['Nasi Goreng', 'Nasi goreng bumbu rempah dengan telur mata sapi dan kerupuk.', 15000, 'nasi-goreng.jpg', true, true],
            ['Mie Ayam', 'Mie kenyal dengan topping ayam kecap dan pangsit goreng.', 13000, 'mie-ayam.jpg', false, true],
            ['Soto Ayam', 'Soto ayam kuah kuning hangat dengan suwiran ayam dan telur.', 14000, 'soto-ayam.jpg', true, true],
            ['Es Teh', 'Teh manis dingin yang menyegarkan.', 4000, 'es-teh.jpg', true, false],
            ['Es Jeruk', 'Perasan jeruk segar dengan es batu.', 6000, 'es-jeruk.jpg', true, false],
            ['Kopi Hitam', 'Kopi hitam panas khas warung.', 5000, 'kopi-hitam.jpg', true, false],
        ];

        foreach ($data as [$nama, $deskripsi, $harga, $gambar, $tersedia, $unggulan]) {
            Menu::create(compact('nama', 'deskripsi', 'harga', 'gambar', 'tersedia', 'unggulan'));
        }
    }
}