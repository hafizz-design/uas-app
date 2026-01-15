<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use App\Models\Buku;
use Carbon\Carbon;

class PengembalianController extends Controller
{
    public function index()
    {
        $pengembalian = Pengembalian::with('peminjaman.anggota','peminjaman.buku')->get();
        return view('pengembalian.index', compact('pengembalian'));
    }

    public function create()
    {
        $peminjaman = Peminjaman::where('status','dipinjam')
                        ->with('anggota','buku')
                        ->get();

        return view('pengembalian.create', compact('peminjaman'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'peminjaman_id' => 'required',
            'tanggal_kembali' => 'required|date'
        ]);

        $peminjaman = Peminjaman::findOrFail($r->peminjaman_id);

        $tanggalSeharusnya = Carbon::parse($peminjaman->tanggal_kembali);
        $tanggalDikembalikan = Carbon::parse($r->tanggal_kembali);

        $terlambat = 0;
        if ($tanggalDikembalikan->gt($tanggalSeharusnya)) {
            $terlambat = $tanggalDikembalikan->diffInDays($tanggalSeharusnya);
        }

        Pengembalian::create([
            'peminjaman_id' => $r->peminjaman_id,
            'tanggal_kembali' => $r->tanggal_kembali,
            'terlambat' => $terlambat
        ]);

        // update status peminjaman
        $peminjaman->update(['status' => 'dikembalikan']);

        // kembalikan stok buku
        $peminjaman->buku->increment('stok');

        return redirect()->route('pengembalian.index')
            ->with('success','Pengembalian berhasil dicatat');
    }

    public function edit($id)
    {
        $pengembalian = Pengembalian::findOrFail($id);
        $peminjaman = Peminjaman::with('anggota','buku')->get();

        return view('pengembalian.edit', compact('pengembalian','peminjaman'));
    }

    public function update(Request $r, $id)
    {
        $r->validate([
            'peminjaman_id' => 'required',
            'tanggal_kembali' => 'required|date'
        ]);

        $pengembalian = Pengembalian::findOrFail($id);
        $peminjaman = Peminjaman::findOrFail($r->peminjaman_id);

        $tanggalSeharusnya = Carbon::parse($peminjaman->tanggal_kembali);
        $tanggalDikembalikan = Carbon::parse($r->tanggal_kembali);

        $terlambat = 0;
        if ($tanggalDikembalikan->gt($tanggalSeharusnya)) {
            $terlambat = $tanggalDikembalikan->diffInDays($tanggalSeharusnya);
        }

        $pengembalian->update([
            'peminjaman_id' => $r->peminjaman_id,
            'tanggal_kembali' => $r->tanggal_kembali,
            'terlambat' => $terlambat
        ]);

        return redirect()->route('pengembalian.index')
            ->with('success','Pengembalian berhasil diperbarui');
    }

    public function destroy($id)
    {
        Pengembalian::findOrFail($id)->delete();

        return redirect()->route('pengembalian.index')
            ->with('success','Data pengembalian dihapus');
    }
}
