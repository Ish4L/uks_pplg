<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Siswa</title>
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
    <h2>LAPORAN DATA SISWA UKS</h2>
    <p class="subtitle">Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th width="6%">No</th>
                <th width="28%">Nama</th>
                <th width="12%">Kelas</th>
                <th width="18%">Jurusan</th>
                <th width="16%">Jenis Kelamin</th>
                <th width="20%">No HP</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswas as $siswa)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td class="center">{{ $siswa->kelas }}</td>
                    <td class="center">{{ $siswa->jurusan }}</td>
                    <td class="center">{{ $siswa->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td class="center">{{ $siswa->no_hp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Data siswa belum tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>