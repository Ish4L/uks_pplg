<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Siswa - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />

        <div class="content tambah-siswa-content">
            <h1>Tambah Data Siswa</h1>
    
            <a href="{{ route('siswa.index') }}" class="btn-return">< Kembali</a>

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif
    
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf
                <div class="input-box">
                    <label for="Nama Siswa">Nama Siswa</label>
                    <input type="text" name="nama" placeholder="Masukkan Nama Siswa" value="{{ old('nama') }}" required>
                </div>
    
                <div class="input-box">
                    <label for="Kelas">Kelas</label>
                    <select name="kelas" id="">
                        <option value="" disabled {{ old('kelas') == '' ? 'selected' : '' }}>Pilih Kelas</option>
                        <option value="X" {{ old('kelas') == 'X' ? 'selected' : '' }}>X</option>
                        <option value="XI" {{ old('kelas') == 'XI' ? 'selected' : '' }}>XI</option>
                        <option value="XII" {{ old('kelas') == 'XII' ? 'selected' : '' }}>XII</option>
                    </select>
                </div>
                
                <div class="input-box">
                    <label for="Jurusan">Jurusan</label>
                    <input type="text" name="jurusan" placeholder="Masukkan Jurusan" value="{{ old('jurusan') }}" required>
                </div>
    
                <div class="input-box">
                    <label for="Jenis Kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="">
                        <option value="" disabled {{ old('jenis_kelamin') == '' ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
    
                <div class="input-box">
                    <label for="Nomor HP">No. HP</label>
                    <input type="text" name="no_hp" placeholder="Masukkan Nomor Handphone" value="{{ old('no_hp') }}" required>
                </div>
    
                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>