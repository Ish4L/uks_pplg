<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        Siswa::insert([
            [
                'nama' => 'Ahmad Fauzan',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'L',
                'no_hp' => '08123456789',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Rizky Pratama',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 2',
                'jenis_kelamin' => 'L',
                'no_hp' => '08987654321',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'nama' => 'Dinda Putri',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'jenis_kelamin' => 'P',
                'no_hp' => '08135792468',
                'created_at' => $now,
                'updated_at' => $now,
            ]
        ]);
    }
}
