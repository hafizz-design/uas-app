<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Anggota;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $peminjaman = Peminjaman::with(['anggota','buku'])->get();
        return view('peminjaman.index', compact('peminjaman'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $anggota = Anggota::all();
        $buku = Buku::where('stok','>',0)->get();

        return view('peminjaman.create', compact('anggota','buku'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'anggota_id' => 'required',
            'buku_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return back()->with('error','Stok buku habis');
        }

        Peminjaman::create([
            'anggota_id' => $request->anggota_id,
            'buku_id' => $request->buku_id,
            'tanggal_pinjam' => $request->tanggal_pinjam,
            'tanggal_kembali' => $request->tanggal_kembali,
            'status' => 'dipinjam'
        ]);

        $buku->decrement('stok');

        return redirect()->route('peminjaman.index')
            ->with('success','Peminjaman berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $anggota = Anggota::all();
        $buku = Buku::all();

        return view('peminjaman.edit', compact('peminjaman','anggota','buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'anggota_id' => 'required',
            'buku_id' => 'required',
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'required|date|after_or_equal:tanggal_pinjam',
            'status' => 'required'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);

        // Jika buku diganti
        if ($request->buku_id != $peminjaman->buku_id) {
            // kembalikan stok buku lama
            $peminjaman->buku->increment('stok');

            $bukuBaru = Buku::findOrFail($request->buku_id);
            if ($bukuBaru->stok < 1) {
                return back()->with('error','Stok buku baru habis');
            }
            $bukuBaru->decrement('stok');
        }

        // Jika status berubah ke dikembalikan
        if ($peminjaman->status == 'dipinjam' && $request->status == 'dikembalikan') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->update($request->all());

        return redirect()->route('peminjaman.index')
            ->with('success','Data peminjaman berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Jika masih dipinjam, kembalikan stok
        if ($peminjaman->status == 'dipinjam') {
            $peminjaman->buku->increment('stok');
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success','Data peminjaman berhasil dihapus');
    }
}
