<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Siswa - UKS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="wrapper">
        <x-sidebar />

        <div class="content tambah-siswa-content">
            <h1>Edit Data Siswa</h1>
    
            <a href="{{ route('siswa.index') }}" class="btn-return">< Kembali</a>

            @if (session('error'))
                <div class="alert-error">
                    {{ session('error') }}
                </div>
            @endif
    
            <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="input-box">
                    <label for="Nama Siswa">Nama Siswa</label>
                    <input type="text" name="nama" placeholder="Masukkan Nama Siswa" value="{{ old('nama', $siswa->nama) }}" required>
                </div>
    
                <div class="input-box">
                    <label for="kelas">Kelas</label>
                    <select name="kelas" id="kelas">
                        <option value="" disabled {{ old('kelas', $siswa->kelas) == '' ? 'selected' : '' }}>Pilih Kelas</option>
                        <option value="X" {{ old('kelas', $siswa->kelas) == 'X' ? 'selected' : '' }}>X</option>
                        <option value="XI" {{ old('kelas', $siswa->kelas) == 'XI' ? 'selected' : '' }}>XI</option>
                        <option value="XII" {{ old('kelas', $siswa->kelas) == 'XII' ? 'selected' : '' }}>XII</option>
                    </select>
                </div>
                
                <div class="input-box">
                    <label for="Jurusan">Jurusan</label>
                    <input type="text" name="jurusan" placeholder="Masukkan Jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" required>
                </div>
    
                <div class="input-box">
                    <label for="Jenis Kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="">
                        <option value="" disabled {{ old('jenis_kelamin', $siswa->jenis_kelamin) == '' ? 'selected' : '' }}>Pilih Jenis Kelamin</option>
                        <option value="L" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $siswa->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
    
                <div class="input-box">
                    <label for="Nomor HP">No. HP</label>
                    <input type="text" name="no_hp" placeholder="Masukkan Nomor Handphone" value="{{ old('no_hp', $siswa->no_hp) }}" required>
                </div>
    
                <button type="submit">Simpan</button>
            </form>
        </div>
    </div>
</body>
</html>