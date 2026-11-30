<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ObatController extends Controller
{
    public function index(Request $request)
    {
        $kategoris = Obat::select('kategori')->distinct()->pluck('kategori');

        $obats = Obat::when($request->filled('search'), 
            function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
                });
            }
        )->when($request->filled('kategori'), 
            function ($query) use ($request) {
                $query->where('kategori', $request->kategori);
            }
        )->when($request->filled('stok'), 
            function ($query) use ($request) {
                if ($request->stok === 'menipis') {
                    $query->where('jumlah_stok', '<=', 10);
                } elseif ($request->stok === 'habis') {
                    $query->where('jumlah_stok', 0);
                } elseif ($request->stok === 'tersedia') {
                    $query->where('jumlah_stok', '>', 0);
                }
            }
        )->get();

        return view('obat', compact('obats', 'kategoris'));
    }

    public function create()
    {
        return view('obat_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat'          => 'required|string|max:100',
            'kategori'           => 'required|string|max:50',
            'jumlah_stok'        => 'required|integer',
            'satuan'             => 'required|string|max:20',
            'tanggal_kadaluarsa' => 'nullable|date_format:d-m-Y',
            'gambar_obat'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->filled('tanggal_kadaluarsa')) {
            $data['tanggal_kadaluarsa'] = Carbon::createFromFormat('d-m-Y', $request->tanggal_kadaluarsa)->format('Y-m-d');
        }

        if ($request->hasFile('gambar_obat')) {
            $data['gambar_obat'] = $request->file('gambar_obat')->store('obat', 'public');
        }

        Obat::create($data);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil ditambah');
    }

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);

        return view('obat_edit', compact('obat'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_obat'          => 'required|string|max:100',
            'kategori'           => 'required|string|max:50',
            'jumlah_stok'        => 'required|integer',
            'satuan'             => 'required|string|max:20',
            'tanggal_kadaluarsa' => 'nullable|date_format:d-m-Y',
            'gambar_obat'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $obat = Obat::findOrFail($id);
        $data = $request->except(['_token', '_method']);

        if ($request->filled('tanggal_kadaluarsa')) {
            $data['tanggal_kadaluarsa'] = Carbon::createFromFormat('d-m-Y', $request->tanggal_kadaluarsa)->format('Y-m-d');
        }

        if ($request->hasFile('gambar_obat')) {
            if ($obat->gambar_obat && Storage::disk('public')->exists($obat->gambar_obat)) {
                Storage::disk('public')->delete($obat->gambar_obat);
            }
            $data['gambar_obat'] = $request->file('gambar_obat')->store('obat', 'public');
        }

        Obat::where('id', $id)->update($data);

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil diubah');
    }

    public function destroy($id)
    {
        $obat = Obat::findOrFail($id);

        if ($obat->gambar_obat && Storage::disk('public')->exists($obat->gambar_obat)) {
            Storage::disk('public')->delete($obat->gambar_obat);
        }

        $obat->delete();

        return redirect()->route('obat.index')->with('success', 'Data obat berhasil dihapus');
    }

    public function exportPdf()
    {
        $obats = Obat::all();
        $pdf = Pdf::loadView('pdf.obat', compact('obats'));

        return $pdf->stream('laporan-data-obat.pdf');
    }
}