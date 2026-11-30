<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Siswa - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />
    
        <div class="content siswa-content">
            <h1>Daftar Siswa</h1>
    
            <div class="search-area">
                <div class="action-buttons">
                    <a href="{{ route('siswa.create') }}" class="btn-add" title="Tambah Siswa">+ Tambah Siswa</a>
                    <a href="{{ route('siswa.exportPdf') }}" target="blank" class="btn-pdf" title="Export PDF">Export PDF</a>
                </div>

                <form action="{{ route('siswa.index') }}" method="GET" class="filter-form">
                    <input type="text" name="search" placeholder="Cari nama, jurusan, no HP..." value="{{ request('search') }}">

                    <select name="kelas">
                        <option value="">Semua Kelas</option>
                        <option value="X" {{ request('kelas') == 'X' ? 'selected' : '' }}>X</option>
                        <option value="XI" {{ request('kelas') == 'XI' ? 'selected' : '' }}>XI</option>
                        <option value="XII" {{ request('kelas') == 'XII' ? 'selected' : '' }}>XII</option>
                    </select>

                    <select name="jenis_kelamin">
                        <option value="">Semua Gender</option>
                        <option value="L" {{ request('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ request('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>

                    <button type="submit" class="btn-filter">Cari</button>

                    @if (request()->anyFilled(['search', 'kelas', 'jenis_kelamin']))
                        <a href="{{ route('siswa.index') }}" class="btn-reset">Reset</a>
                    @endif
                </form>
            </div>

            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif
    
            <table class="data-table siswa-table">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>Jenis Kelamin</th>
                    <th>No HP</th>
                    <th>Aksi</th>
                </tr>
    
                @forelse ($siswas as $siswa)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $siswa->nama }}</td>
                        <td>{{ $siswa->kelas }}</td>
                        <td>{{ $siswa->jurusan }}</td>
                        <td>{{ $siswa->jenis_kelamin }}</td>
                        <td>{{ $siswa->no_hp }}</td>
                        <td class="table-actions">
                            <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn-action">
                                <img src="{{ asset('images/icons/edit.svg') }}" alt="">
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" onsubmit="return confirm('Kamu yakin ingin menghapus data ini?')">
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
                        <td colspan="7" style="text-align: center;">Tidak ada data siswa.</td>
                    </tr>
                @endforelse
            </table>
        </div>
    </div>
</body>
</html>