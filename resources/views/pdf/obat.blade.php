<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>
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
    <h2>LAPORAN DATA OBAT UKS</h2>
    <p class="subtitle">Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="28%">Nama Obat</th>
                <th width="22%">Kategori</th>
                <th width="12%">Stok</th>
                <th width="14%">Satuan</th>
                <th width="18%">Tanggal Kadaluarsa</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($obats as $obat)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $obat->nama_obat }}</td>
                    <td class="center">{{ $obat->kategori }}</td>
                    <td class="center">{{ $obat->jumlah_stok }}</td>
                    <td class="center">{{ $obat->satuan }}</td>
                    <td class="center">{{ $obat->tanggal_kadaluarsa ? $obat->tanggal_kadaluarsa->format('d-m-Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Data obat belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>