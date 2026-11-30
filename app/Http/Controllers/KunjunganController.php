<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class KunjunganController extends Controller
{
    public function index(Request $request)
{
    $obats = Obat::all();

    $kunjungans = Kunjungan::with(['siswas', 'obats'])->when($request->filled('search'), 
        function ($query) use ($request) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('keluhan', 'like', "%{$search}%")
                ->orWhereHas('siswas', function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%");
                })->orWhereHas('obats', function ($sub) use ($search) {
                    $sub->where('nama_obat', 'like', "%{$search}%");
                });
            });
        }
    )->when($request->filled('obat_id'), 
        function ($query) use ($request) {
            $query->where('obat_id', $request->obat_id);
        }
    )->when($request->filled('tanggal'), 
        function ($query) use ($request) {
            try {
                $tanggal = Carbon::createFromFormat('d-m-Y', $request->tanggal)->format('Y-m-d');
                $query->whereDate('tanggal_kunjungan', $tanggal);
            } catch (\Exception $e) {}
        }
    )->latest('tanggal_kunjungan')->get();

    return view('kunjungan', compact('kunjungans', 'obats'));
}

    public function create()
    {
        $siswas = Siswa::all();
        $obats = Obat::all();

        return view('kunjungan_create', compact('siswas', 'obats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'siswa_id'          => 'required|exists:siswas,id',
            'obat_id'           => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date_format:d-m-Y',
            'keluhan'           => 'required|string',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        $obat = Obat::findOrFail($request->obat_id);

        if ($obat->jumlah_stok < $request->jumlah_obat) {
            return back()->withInput()->with('error', 'Stok ' . $obat->nama_obat . ' tidak mencukupi (tersisa ' . $obat->jumlah_stok . ' ' . $obat->satuan . ').');
        }

        $data = $request->all();
        $data['tanggal_kunjungan'] = Carbon::createFromFormat('d-m-Y', $request->tanggal_kunjungan)->format('Y-m-d');

        DB::transaction(function () use ($data, $obat, $request) {
            Kunjungan::create($data);
            $obat->decrement('jumlah_stok', $request->jumlah_obat);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil ditambah');
    }

    public function show(Kunjungan $kunjungan)
    {
        //
    }

    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $siswas = Siswa::all();
        $obats = Obat::all();

        return view('kunjungan_edit', compact('kunjungan', 'siswas', 'obats'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'siswa_id'          => 'required|exists:siswas,id',
            'obat_id'           => 'required|exists:obats,id',
            'tanggal_kunjungan' => 'required|date_format:d-m-Y',
            'keluhan'           => 'required|string',
            'jumlah_obat'       => 'required|integer|min:1',
        ]);

        $kunjungan = Kunjungan::findOrFail($id);
        $obatBaru = Obat::findOrFail($request->obat_id);

        $stokTersedia = ($kunjungan->obat_id == $obatBaru->id)
            ? $obatBaru->jumlah_stok + $kunjungan->jumlah_obat
            : $obatBaru->jumlah_stok;

        if ($stokTersedia < $request->jumlah_obat) {
            return back()->withInput()->with('error', 'Stok ' . $obatBaru->nama_obat . ' tidak mencukupi (tersedia ' . $stokTersedia . ' ' . $obatBaru->satuan . ').');
        }

        $data = $request->except(['_token', '_method']);
        $data['tanggal_kunjungan'] = Carbon::createFromFormat('d-m-Y', $request->tanggal_kunjungan)->format('Y-m-d');

        DB::transaction(function () use ($kunjungan, $data, $request) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);

            Obat::where('id', $request->obat_id)->decrement('jumlah_stok', $request->jumlah_obat);

            $kunjungan->update($data);
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil diubah');
    }

    public function destroy($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        DB::transaction(function () use ($kunjungan) {
            Obat::where('id', $kunjungan->obat_id)->increment('jumlah_stok', $kunjungan->jumlah_obat);

            $kunjungan->delete();
        });

        return redirect()->route('kunjungan.index')->with('success', 'Data kunjungan berhasil dihapus');
    }

    public function exportPdf()
    {
        $kunjungans = Kunjungan::with(['siswas', 'obats'])->get();
        $pdf = Pdf::loadView('pdf.kunjungan', compact('kunjungans'));

        return $pdf->stream('laporan-data-kunjungan.pdf');
    }
}