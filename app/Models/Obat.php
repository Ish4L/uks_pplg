<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    public $fillable = [
        'nama_obat',
        'kategori',
        'jumlah_stok',
        'satuan',
        'tanggal_kadaluarsa',
        'gambar_obat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kadaluarsa' => 'date',
        ];
    }

    public function kunjungans()
    {
        return $this->hasMany(Kunjungan::class);
    }
}