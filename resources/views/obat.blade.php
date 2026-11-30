<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Obat - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />
    
        <div class="content obat-content">
            <h1>Daftar Obat</h1>
    
            <div class="search-area">
                <div class="action-buttons">
                    <a href="{{ route('obat.create') }}" class="btn-add" title="Tambah Obat">+ Tambah Obat</a>
                    <a href="{{ route('obat.exportPdf') }}" target="blank" class="btn-pdf" title="Export PDF">Export PDF</a>
                </div>

                <form action="{{ route('obat.index') }}" method="GET" class="filter-form">
                    <input type="text" name="search" placeholder="Cari nama obat, kategori..." value="{{ request('search') }}">

                    <select name="kategori">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori }}" {{ request('kategori') == $kategori ? 'selected' : '' }}>
                                {{ $kategori }}
                            </option>
                        @endforeach
                    </select>

                    <select name="stok">
                        <option value="">Semua Stok</option>
                        <option value="tersedia" {{ request('stok') == 'tersedia' ? 'selected' : '' }}>Tersedia (&gt; 0)</option>
                        <option value="menipis" {{ request('stok') == 'menipis' ? 'selected' : '' }}>Stok Menipis (&le; 10)</option>
                        <option value="habis" {{ request('stok') == 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                    </select>

                    <button type="submit" class="btn-filter">Cari</button>

                    @if (request()->anyFilled(['search', 'kategori', 'stok']))
                        <a href="{{ route('obat.index') }}" class="btn-reset">Reset</a>
                    @endif
                </form>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif
    
            <table class="data-table obat-table">
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Nama Obat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Satuan</th>
                    <th>Tanggal Kadaluarsa</th>
                    <th>Aksi</th>
                </tr>
    
                @forelse ($obats as $obat)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if ($obat->gambar_obat)
                                <img src="{{ asset('storage/' . $obat->gambar_obat) }}" alt="{{ $obat->nama_obat }}">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $obat->nama_obat }}</td>
                        <td>{{ $obat->kategori }}</td>
                        <td>{{ $obat->jumlah_stok }}</td>
                        <td>{{ $obat->satuan }}</td>
                        <td>{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d-m-Y') : '-' }}</td>
                        <td class="table-actions">
                            <a href="{{ route('obat.edit', $obat->id) }}" class="btn-action">
                                <img src="{{ asset('images/icons/edit.svg') }}" alt="">
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('obat.destroy', $obat->id) }}" method="POST" onsubmit="return confirm('Kamu yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action">
                                    <img src="{{ asset('images/icons/delete.svg') }}" alt="">
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center;">Data obat belum tersedia.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
</body>
</html>