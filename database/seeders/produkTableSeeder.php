<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Barang;

class ProdukTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cara-2: Menggunakan model Eloquent
        Barang::insert([
            [
                'name' => 'Piring',
                'id_kategori' => 1,
                'qty' => 12,
                'harga_beli' => 50000,
                'harga_jual' => 540000,
            ],
            [
                'name' => 'Sendok',
                'id_kategori' => 1,
                'qty' => 12,
                'harga_beli' => 40000,
                'harga_jual' => 450000,
            ],
        ]);
    }
}
