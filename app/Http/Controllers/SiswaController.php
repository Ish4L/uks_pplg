<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::when($request->filled('search'), 
            function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('jurusan', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
                });
            }
        )->when($request->filled('kelas'), 
            function ($query) use ($request) {
                $query->where('kelas', $request->kelas);
            }
        )->when($request->filled('jenis_kelamin'), 
            function ($query) use ($request) {
                $query->where('jenis_kelamin', $request->jenis_kelamin);
            }
        )->get();

        return view('siswa', compact('siswas'));
    }

    public function create()
    {
        return view('siswa_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'          => 'required|string',
            'kelas'         => 'required|string',
            'jurusan'       => 'required|string',
            'jenis_kelamin' => 'required|string',
            'no_hp'         => 'required|string',
        ]);

        Siswa::create($request->all());
        
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambah');
    }

    public function show(Siswa $siswa)
    {
        //
    }

    public function edit($id)
    {
        $siswa = Siswa::findOrFail($id);

        return view('siswa_edit', compact('siswa'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama'          => 'required|string',
            'kelas'         => 'required|string',
            'jurusan'       => 'required|string',
            'jenis_kelamin' => 'required|string',
            'no_hp'         => 'required|string',
        ]);

        Siswa::where('id', $id)->update($request->except(['_token', '_method']));
        
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diubah');
    }

    public function destroy($id)
    {
        Siswa::findOrFail($id)->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }

    public function exportPdf()
    {
        $siswas = Siswa::all();
        $pdf = Pdf::loadView('pdf.siswa', compact('siswas'));

        return $pdf->stream('laporan-data-siswa.pdf');
    }
}
