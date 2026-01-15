<?php

namespace App\Http\Controllers;

use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        $anggota = Anggota::all();
        return view('anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('anggota.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_anggota'   => 'required|unique:tb_anggota',
            'nama_anggota' => 'required',
            'alamat'       => 'required',
            'no_hp'        => 'required'
        ]);

        Anggota::create([
            'no_anggota'   => $request->no_anggota,
            'nama_anggota' => $request->nama_anggota,
            'alamat'       => $request->alamat,
            'no_hp'        => $request->no_hp
        ]);

        return redirect()->route('anggota.index')
            ->with('success','Data anggota berhasil ditambahkan');
    }

    public function edit($id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'no_anggota'   => 'required|unique:tb_anggota,no_anggota,' . $anggota->id,
            'nama_anggota' => 'required',
            'alamat'       => 'required',
            'no_hp'        => 'required'
        ]);

        $anggota->update([
            'no_anggota'   => $request->no_anggota,
            'nama_anggota' => $request->nama_anggota,
            'alamat'       => $request->alamat,
            'no_hp'        => $request->no_hp
        ]);

        return redirect()->route('anggota.index')
            ->with('success','Data anggota berhasil diupdate');
    }

    public function destroy($id)
    {
        Anggota::destroy($id);

        return redirect()->route('anggota.index')
            ->with('success','Data anggota berhasil dihapus');
    }
}
