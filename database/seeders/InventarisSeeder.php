<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Inventaris;

class InventarisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nama_produk' => 'Mouse Nirkabel',
                'sku' => 'WM-001',
                'kategori' => 'Elektronik',
                'jumlah' => 45,
                'stok_min' => 20,
                'harga' => 450000,
                'supplier' => 'TechSupply Co',
                'status' => 'Tersedia',
                'terakhir_diperbarui' => now(),
            ],
            [
                'nama_produk' => 'Kabel USB-C',
                'sku' => 'UC-002',
                'kategori' => 'Aksesoris',
                'jumlah' => 15,
                'stok_min' => 30,
                'harga' => 150000,
                'supplier' => 'Cable World',
                'status' => 'Stok Rendah',
                'terakhir_diperbarui' => now(),
            ],
            [
                'nama_produk' => 'Dudukan Laptop',
                'sku' => 'LS-003',
                'kategori' => 'Perabatan',
                'jumlah' => 28,
                'stok_min' => 15,
                'harga' => 750000,
                'supplier' => 'Office Depot',
                'status' => 'Tersedia',
                'terakhir_diperbarui' => now(),
            ],
            [
                'nama_produk' => 'Keyboard Mekanik',
                'sku' => 'MK-004',
                'kategori' => 'Elektronik',
                'jumlah' => 8,
                'stok_min' => 10,
                'harga' => 1350000,
                'supplier' => 'TechSupply Co',
                'status' => 'Stok Rendah',
                'terakhir_diperbarui' => now(),
            ],
            [
                'nama_produk' => 'Webcam HD',
                'sku' => 'WC-005',
                'kategori' => 'Elektronik',
                'jumlah' => 22,
                'stok_min' => 12,
                'harga' => 1050000,
                'supplier' => 'TechSupply Co',
                'status' => 'Tersedia',
                'terakhir_diperbarui' => now(),
            ],
        ];

        foreach ($data as $item) {
            Inventaris::create($item);
        }
    }
}
