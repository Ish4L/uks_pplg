<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kunjungan - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />
    
        <div class="content kunjungan-content">
            <h1>Daftar Kunjungan</h1>
    
            <div class="search-area">
                <div class="action-buttons">
                    <a href="{{ route('kunjungan.create') }}" class="btn-add" title="Tambah Kunjungan">+ Tambah Kunjungan</a>
                    <a href="{{ route('kunjungan.exportPdf') }}" target="blank" class="btn-pdf" title="Export PDF">Export PDF</a>
                </div>

                <form action="{{ route('kunjungan.index') }}" method="GET" class="filter-form">
                    <input type="text" name="search" placeholder="Cari siswa, keluhan, obat..." value="{{ request('search') }}">

                    <select name="obat_id">
                        <option value="">Semua Obat</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" {{ request('obat_id') == $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }}
                            </option>
                        @endforeach
                    </select>

                    <input type="text" name="tanggal" id="filter_tanggal" placeholder="dd-mm-yyyy" maxlength="10" value="{{ request('tanggal') }}" class="input-date">

                    <button type="submit" class="btn-filter">Cari</button>

                    @if (request()->anyFilled(['search', 'obat_id', 'tanggal']))
                        <a href="{{ route('kunjungan.index') }}" class="btn-reset">Reset</a>
                    @endif
                </form>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif
    
            <table class="data-table kunjungan-table">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Keluhan</th>
                    <th>Obat</th>
                    <th>Jumlah Obat</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Aksi</th>
                </tr>
    
                @forelse ($kunjungans as $kunjungan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kunjungan->siswas->nama }}</td>
                        <td>{{ $kunjungan->keluhan }}</td>
                        <td>{{ $kunjungan->obats->nama_obat }}</td>
                        <td>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obats->satuan }}</td>
                        <td>{{ $kunjungan->tanggal_kunjungan->format('d-m-Y') }}</td>
                        <td class="table-actions">
                            <a href="{{ route('kunjungan.edit', $kunjungan->id) }}" class="btn-action">
                                <img src="{{ asset('images/icons/edit.svg') }}" alt="">
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('kunjungan.destroy', $kunjungan->id) }}" method="POST" onsubmit="return confirm('Kamu yakin ingin menghapus data ini?')">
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
                        <td colspan="7" style="text-align: center;">Data kunjungan belum tersedia.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
</body>
</html>