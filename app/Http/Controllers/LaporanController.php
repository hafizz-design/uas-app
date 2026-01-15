<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $peminjaman = Peminjaman::with('anggota','buku')
            ->when($request->mulai && $request->sampai, function ($q) use ($request) {
                $q->whereBetween('tanggal_pinjam', [
                    $request->mulai,
                    $request->sampai
                ]);
            })
            ->get();

        return view('laporan.index', compact('peminjaman'));
    }
}
