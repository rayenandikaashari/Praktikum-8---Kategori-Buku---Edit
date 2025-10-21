<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\KategoriBuku;

class bukuController extends Controller
{
    public function index()
    {
        $data = Buku::with('kategoriBuku')->get();
        return view('halaman.buku', compact('data'));
    }

    public function create()
    {
        $kategori = KategoriBuku::all();
        return view('halaman.tambahbuku', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validasi = $request->validate([
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'kategori_buku_id' => 'nullable|exists:kategori_buku,id',
        ]);

        Buku::create($validasi);
        return redirect('/buku')->with('success', 'Data buku berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategori = KategoriBuku::all();
        return view('halaman.editbuku', compact('buku', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $validasi = $request->validate([
            'judul' => 'required',
            'pengarang' => 'required',
            'penerbit' => 'required',
            'kategori_buku_id' => 'nullable|exists:kategori_buku,id',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($validasi);

        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect('/buku')->with('success', 'Data buku berhasil dihapus!');
    }
}
