<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Kunjungan</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #111; }
        h2 { text-align: center; margin-bottom: 4px; }
        p.subtitle { text-align: center; margin-top: 0; margin-bottom: 20px; color: #555; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #444; padding: 8px 10px; }
        th { background-color: #58f97c; text-align: center; }
        td.center { text-align: center; }
    </style>
</head>
<body>
    <h2>LAPORAN DATA KUNJUNGAN UKS</h2>
    <p class="subtitle">Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="22%">Nama Siswa</th>
                <th width="26%">Keluhan</th>
                <th width="18%">Obat</th>
                <th width="13%">Jumlah Obat</th>
                <th width="15%">Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungans as $kunjungan)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $kunjungan->siswas->nama }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td class="center">{{ $kunjungan->obats->nama_obat }}</td>
                    <td class="center">{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obats->satuan }}</td>
                    <td class="center">{{ $kunjungan->tanggal_kunjungan->format('d-m-Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Data kunjungan belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>