<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalSiswa       = Siswa::count();
        $totalObat        = Obat::count();
        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', Carbon::today())->count();
        $totalKunjungan   = Kunjungan::count();

        $kunjunganTerbaru = Kunjungan::with(['siswas', 'obats'])
            ->latest('tanggal_kunjungan')
            ->take(5)
            ->get();

        $obatMenipis = Obat::where('jumlah_stok', '<=', 10)
            ->orderBy('jumlah_stok', 'asc')
            ->get();

        return view('dashboard', compact(
            'totalSiswa',
            'totalObat',
            'kunjunganHariIni',
            'totalKunjungan',
            'kunjunganTerbaru',
            'obatMenipis'
        ));
    }
}