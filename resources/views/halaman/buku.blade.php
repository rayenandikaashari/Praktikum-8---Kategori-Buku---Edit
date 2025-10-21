@extends('halaman.app')

@section('content')
<h1>Daftar Buku</h1>

<div>
    <a href="/tambahbuku"><button>Tambah Buku</button></a>
</div>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Pengarang</th>
            <th>Penerbit</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $buku)
        <tr>
            <td>{{ $buku->judul }}</td>
            <td>{{ $buku->pengarang }}</td>
            <td>{{ $buku->penerbit }}</td>
            <td>{{ $buku->kategoriBuku->nama_kategori ?? '-' }}</td>
            <td>
            <a href="{{ url('/editbuku/'.$buku->id) }}">
                <button class="btn-edit">Edit</button>
            </a>
            <form action="{{ url('/hapus/'.$buku->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-hapus" onclick="return confirm('Yakin ingin menghapus buku ini?')">
                    Hapus
                </button>
            </form>
        </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
