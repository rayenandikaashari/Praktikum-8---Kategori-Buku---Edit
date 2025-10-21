@extends('halaman.app')

@section('content')
<h1>Edit Buku</h1>

<form action="{{ url('/updatebuku/'.$buku->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul:</label><br>
    <input type="text" name="judul" value="{{ $buku->judul }}"><br><br>

    <label>Pengarang:</label><br>
    <input type="text" name="pengarang" value="{{ $buku->pengarang }}"><br><br>

    <label>Penerbit:</label><br>
    <input type="text" name="penerbit" value="{{ $buku->penerbit }}"><br><br>

    <label>Kategori:</label><br>
    <select name="kategori_buku_id">
        <option value="">-- Pilih Kategori --</option>
        @foreach($kategori as $k)
            <option value="{{ $k->id }}" {{ $buku->kategori_buku_id == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select><br><br>

    <button type="submit">Simpan Perubahan</button>
</form>
@endsection
