<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Dashboard - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />

        <div class="content dashboard-content">
            <h1>Dashboard UKS</h1>

            <div class="dashboard-cards">
                <div class="stat-card">
                    <span>Total Siswa</span>
                    <h2>{{ $totalSiswa }}</h2>
                </div>
                <div class="stat-card">
                    <span>Jenis Obat</span>
                    <h2>{{ $totalObat }}</h2>
                </div>
                <div class="stat-card">
                    <span>Kunjungan Hari Ini</span>
                    <h2>{{ $kunjunganHariIni }}</h2>
                </div>
                <div class="stat-card">
                    <span>Total Kunjungan</span>
                    <h2>{{ $totalKunjungan }}</h2>
                </div>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Kunjungan Terbaru</h2>
                    <a href="{{ route('kunjungan.index') }}" class="btn-link">Lihat Semua →</a>
                </div>

                <table class="data-table dashboard-kunjungan-table">
                    <tr>
                        <th>No</th>
                        <th>Nama Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        <th>Tanggal</th>
                    </tr>
                    @forelse ($kunjunganTerbaru as $kunjungan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kunjungan->siswas->nama }}</td>
                            <td>{{ $kunjungan->keluhan }}</td>
                            <td>{{ $kunjungan->obats->nama_obat }}</td>
                            <td>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obats->satuan }}</td>
                            <td>{{ $kunjungan->tanggal_kunjungan->format('d-m-Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align: center;">Belum ada data kunjungan.</td>
                        </tr>
                    @endforelse
                </table>
            </div>

            <div class="dashboard-section">
                <div class="section-header">
                    <h2>Stok Obat Menipis (≤ 10)</h2>
                    <a href="{{ route('obat.index') }}" class="btn-link">Kelola Obat →</a>
                </div>

                <table class="data-table dashboard-obat-table">
                    <tr>
                        <th>No</th>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Sisa Stok</th>
                    </tr>
                    @forelse ($obatMenipis as $obat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $obat->nama_obat }}</td>
                            <td>{{ $obat->kategori }}</td>
                            <td class="stok-warning">{{ $obat->jumlah_stok }} {{ $obat->satuan }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center;">Semua stok obat dalam kondisi aman.</td>
                        </tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
</body>
</html>