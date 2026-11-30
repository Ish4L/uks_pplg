<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Obat - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />

        <div class="content tambah-obat-content">
            <h1>Tambah Data Obat</h1>
    
            <a href="{{ route('obat.index') }}" class="btn-return">< Kembali</a>

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif
    
            <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="input-box">
                    <label for="nama_obat">Nama Obat</label>
                    <input type="text" name="nama_obat" id="nama_obat" placeholder="Masukkan Nama Obat" value="{{ old('nama_obat') }}" required>
                </div>
    
                <div class="input-box">
                    <label for="kategori">Kategori</label>
                    <input type="text" name="kategori" id="kategori" placeholder="Masukkan Kategori" value="{{ old('kategori') }}" required>
                </div>
                
                <div class="input-box">
                    <label for="jumlah_stok">Jumlah Stok</label>
                    <input type="number" name="jumlah_stok" id="jumlah_stok" placeholder="Masukkan Jumlah Stok" min="0" value="{{ old('jumlah_stok') }}" required>
                </div>
    
                <div class="input-box">
                    <label for="satuan">Satuan</label>
                    <input type="text" name="satuan" id="satuan" placeholder="Contoh: Strip, Botol, Tablet" value="{{ old('satuan') }}" required>
                </div>
    
                <div class="input-box">
                    <label for="tanggal_kadaluarsa">Tanggal Kadaluarsa</label>
                    <input type="text" name="tanggal_kadaluarsa" id="tanggal_kadaluarsa" placeholder="dd-mm-yyyy" maxlength="10" value="{{ old('tanggal_kadaluarsa') }}">
                </div>

                <div class="input-box">
                    <label for="gambar_obat">Gambar Obat</label>
                    <input type="file" name="gambar_obat" id="gambar_obat" accept="image/jpeg,image/png,image/jpg,image/webp">
                </div>
    
                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>