<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Peminjaman;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
{
    $totalBuku = \App\Models\Buku::count();
    $totalAnggota = \App\Models\Anggota::count();
    $totalPeminjaman = \App\Models\Peminjaman::count();
    $totalPengembalian = \App\Models\Pengembalian::count();

    return view('dashboard.index', compact(
        'totalBuku',
        'totalAnggota',
        'totalPeminjaman',
        'totalPengembalian'
    ));
}

}
