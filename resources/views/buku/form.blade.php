<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</title>
</head>
<body>
    <h1>{{ $buku->exists ? 'Edit Buku' : 'Tambah Buku' }}</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ $buku->exists ? route('buku.update', $buku) : route('buku.store') }}">
        @csrf
        @if ($buku->exists)
            @method('PUT')
        @endif

        <p>
            <label for="kode">Kode</label><br>
            <input type="text" name="kode" id="kode" value="{{ old('kode', $buku->kode) }}">
        </p>

        <p>
            <label for="judul">Judul</label><br>
            <input type="text" name="judul" id="judul" value="{{ old('judul', $buku->judul) }}">
        </p>

        <p>
            <label for="kategori_id">Kategori</label><br>
            <select name="kategori_id" id="kategori_id">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $buku->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('buku.index') }}">Batal</a>
    </form>
</body>
</html>
