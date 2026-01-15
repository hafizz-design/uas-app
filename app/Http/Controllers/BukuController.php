<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index()
    {
        $buku = Buku::all();
        return view('buku.index', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'kode_buku'    => 'required|unique:tb_buku',
        'judul_buku'   => 'required',
        'pengarang'    => 'required',
        'penerbit'     => 'required',
        'tahun_terbit' => 'required',
        'stok'         => 'required|numeric'
    ]);

    Buku::create([
        'kode_buku'    => $request->kode_buku,
        'judul_buku'   => $request->judul_buku,
        'pengarang'    => $request->pengarang,
        'penerbit'     => $request->penerbit,
        'tahun_terbit' => $request->tahun_terbit,
        'stok'         => $request->stok,
    ]);

    return redirect()->route('buku.index')
        ->with('success','Data buku berhasil ditambahkan');
}


    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $buku->update($request->all());

        return redirect()->route('buku.index')->with('success','Data buku berhasil diupdate');
    }

    public function destroy($id)
    {
        Buku::destroy($id);
        return redirect()->route('buku.index')->with('success','Data buku berhasil dihapus');
    }
}
