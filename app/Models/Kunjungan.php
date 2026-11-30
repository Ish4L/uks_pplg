<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    public $fillable = [
        'siswa_id',
        'obat_id',
        'tanggal_kunjungan',
        'keluhan',
        'jumlah_obat',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kunjungan' => 'datetime',
        ];
    }

    public function siswas()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function obats()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}