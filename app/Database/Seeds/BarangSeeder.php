<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['nama_barang' => 'Beras 5 Kg', 'harga' => 65000, 'stok' => 50],
            ['nama_barang' => 'Gula Pasir 1 Kg', 'harga' => 15000, 'stok' => 80],
            ['nama_barang' => 'Minyak Goreng 1 Liter', 'harga' => 14000, 'stok' => 70],
            ['nama_barang' => 'Telur Ayam 1 Kg', 'harga' => 28000, 'stok' => 60],
            ['nama_barang' => 'Tepung Terigu 1 Kg', 'harga' => 12000, 'stok' => 50],
            ['nama_barang' => 'Mie Instan (Dus)', 'harga' => 105000, 'stok' => 20],
            ['nama_barang' => 'Garam 500g', 'harga' => 4000, 'stok' => 100],
            ['nama_barang' => 'Kecap Manis 600ml', 'harga' => 18000, 'stok' => 40],
        ];

    $this->db->table('barang')->insertBatch($data);
    }
}
