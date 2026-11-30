<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Kunjungan - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />

        <div class="content tambah-kunjungan-content">
            <h1>Tambah Data Kunjungan</h1>
    
            <a href="{{ route('kunjungan.index') }}" class="btn-return">< Kembali</a>

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif
    
            <form action="{{ route('kunjungan.store') }}" method="POST">
                @csrf
                <div class="input-box">
                    <label for="siswa_id">Siswa yang Berkunjung</label>
                    <select name="siswa_id" id="siswa_id" required>
                        <option value="" disabled {{ old('siswa_id') == '' ? 'selected' : '' }}>Pilih Siswa</option>
                        @foreach ($siswas as $siswa)
                            <option value="{{ $siswa->id }}" {{ old('siswa_id') == $siswa->id ? 'selected' : '' }}>
                                {{ $siswa->nama }} ({{ $siswa->kelas }} - {{ $siswa->jurusan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-box">
                    <label for="keluhan">Keluhan Siswa</label>
                    <textarea name="keluhan" id="keluhan" rows="3" placeholder="Masukkan Keluhan Siswa" required>{{ old('keluhan') }}</textarea>
                </div>

                <div class="input-box">
                    <label for="obat_id">Obat yang Diberikan</label>
                    <select name="obat_id" id="obat_id" required>
                        <option value="" disabled {{ old('obat_id') == '' ? 'selected' : '' }}>Pilih Obat</option>
                        @foreach ($obats as $obat)
                            <option value="{{ $obat->id }}" {{ old('obat_id') == $obat->id ? 'selected' : '' }}>
                                {{ $obat->nama_obat }} (Stok: {{ $obat->jumlah_stok }} {{ $obat->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-box">
                    <label for="jumlah_obat">Jumlah Obat yang Diberikan</label>
                    <input type="number" name="jumlah_obat" id="jumlah_obat" placeholder="Masukkan Jumlah Obat" min="1" value="{{ old('jumlah_obat') }}" required>
                </div>

                <div class="input-box">
                    <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
                    <input type="text" name="tanggal_kunjungan" id="tanggal_kunjungan" placeholder="dd-mm-yyyy" maxlength="10" value="{{ old('tanggal_kunjungan', date('d-m-Y')) }}" required>
                </div>
    
                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('tanggal_kunjungan').addEventListener('input', function (e) {
            let v = e.target.value.replace(/\D/g, '').slice(0, 8);
            if (v.length >= 5) {
                e.target.value = `${v.slice(0, 2)}-${v.slice(2, 4)}-${v.slice(4)}`;
            } else if (v.length >= 3) {
                e.target.value = `${v.slice(0, 2)}-${v.slice(2)}`;
            } else {
                e.target.value = v;
            }
        });
    </script>
</body>
</html>