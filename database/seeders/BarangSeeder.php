<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Barang;

class BarangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Barang::create([
            'gambar' => 'nophoto.jpg',
            'nama_barang' => 'Barang 1',
            'id_jenis' => 1,
            'harga_beli' => 1000000,
            'harga_jual' => 1500000,
            'stok' => 100
        ]);
    }
}
