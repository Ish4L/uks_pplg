<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
    
        Obat::insert([
            [
                'nama_obat' => 'Paracetamol',
                'kategori' => 'Obat Demam',
                'jumlah_stok' => '50',
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2028-08-14',
                'gambar_obat' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_obat' => 'Antasida',
                'kategori' => 'Obat Maag',
                'jumlah_stok' => '30',
                'satuan' => 'tablet',
                'tanggal_kadaluarsa' => '2029-03-22',
                'gambar_obat' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama_obat' => 'Plester Luka',
                'kategori' => 'Perlengkapan P3K',
                'jumlah_stok' => '100',
                'satuan' => 'pcs',
                'tanggal_kadaluarsa' => null,
                'gambar_obat' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
