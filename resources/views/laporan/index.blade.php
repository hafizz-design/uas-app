@extends('layouts.dashboard')

@section('title','Laporan Peminjaman')

@section('content')

<style>
    .page-header {
        margin-bottom: 30px;
    }
    
    .page-title {
        color: #1e293b;
        font-weight: 700;
        font-size: 28px;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .page-title i {
        color: #06b6d4;
    }
    
    .filter-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 25px;
        margin-bottom: 25px;
        border: none;
    }
    
    .filter-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f1f5f9;
    }
    
    .filter-header i {
        color: #06b6d4;
        font-size: 20px;
    }
    
    .filter-header h6 {
        margin: 0;
        font-weight: 600;
        color: #334155;
        font-size: 16px;
    }
    
    .form-label-custom {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
        font-size: 14px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .form-label-custom i {
        color: #06b6d4;
        font-size: 14px;
    }
    
    .form-control-custom {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .form-control-custom:focus {
        border-color: #06b6d4;
        box-shadow: 0 0 0 4px rgba(6, 182, 212, 0.1);
        outline: none;
    }
    
    .form-control-custom:hover {
        border-color: #cbd5e1;
    }
    
    .btn-filter {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(6, 182, 212, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
    }
    
    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(6, 182, 212, 0.5);
        background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%);
        color: white;
    }
    
    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
    }
    
    .table-custom {
        margin: 0;
        border: none;
    }
    
    .table-custom thead {
        background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);
    }
    
    .table-custom thead th {
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
        padding: 18px 16px;
        border: none;
        white-space: nowrap;
    }
    
    .table-custom tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f5f9;
    }
    
    .table-custom tbody tr:hover {
        background-color: #f0fdfa;
        transform: scale(1.01);
        box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .table-custom tbody td {
        padding: 16px;
        vertical-align: middle;
        color: #475569;
        font-size: 14px;
        border: none;
    }
    
    .badge-number {
        background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        color: #075985;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }
    
    .member-name {
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .member-name i {
        color: #06b6d4;
        font-size: 16px;
    }
    
    .book-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .book-info i {
        color: #94a3b8;
        font-size: 14px;
    }
    
    .date-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
    
    .date-info i {
        color: #94a3b8;
    }
    
    .status-badge {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-transform: capitalize;
    }
    
    .status-dipinjam {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }
    
    .status-dikembalikan {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }
    
    .status-terlambat {
        background: linear-gradient(135deg, #fecdd3 0%, #fda4af 100%);
        color: #9f1239;
    }
    
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94a3b8;
    }
    
    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
        opacity: 0.5;
        color: #06b6d4;
    }
    
    .empty-state h5 {
        color: #64748b;
        font-weight: 600;
        margin-bottom: 8px;
    }
    
    .empty-state p {
        color: #94a3b8;
        font-size: 14px;
    }
    
    @media (max-width: 768px) {
        .table-container {
            overflow-x: auto;
        }
    }
</style>

<div class="page-header">
    <h4 class="page-title">
        <i class="fas fa-file-alt"></i>
        Laporan Peminjaman Buku
    </h4>
</div>

{{-- Filter Card --}}
<div class="filter-card">
    <div class="filter-header">
        <i class="fas fa-filter"></i>
        <h6>Filter Laporan</h6>
    </div>
    
    <form method="GET" class="row g-3">
        <div class="col-md-5">
            <label class="form-label-custom">
                <i class="fas fa-calendar-alt"></i>
                Tanggal Mulai
            </label>
            <input type="date" name="mulai" class="form-control form-control-custom"
                   value="{{ request('mulai') }}">
        </div>

        <div class="col-md-5">
            <label class="form-label-custom">
                <i class="fas fa-calendar-check"></i>
                Tanggal Sampai
            </label>
            <input type="date" name="sampai" class="form-control form-control-custom"
                   value="{{ request('sampai') }}">
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-filter">
                <i class="fas fa-search"></i>
                Tampilkan
            </button>
        </div>
    </form>
</div>

{{-- Table --}}
<div class="table-container">
    <table class="table table-custom">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $p)
            <tr>
                <td>
                    <span class="badge-number">{{ $loop->iteration }}</span>
                </td>
                <td>
                    <div class="member-name">
                        <i class="fas fa-user-circle"></i>
                        {{ $p->anggota->nama_anggota }}
                    </div>
                </td>
                <td>
                    <div class="book-info">
                        <i class="fas fa-book"></i>
                        {{ $p->buku->judul_buku }}
                    </div>
                </td>
                <td>
                    <div class="date-info">
                        <i class="fas fa-calendar-day"></i>
                        {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}
                    </div>
                </td>
                <td>
                    <div class="date-info">
                        <i class="fas fa-calendar-day"></i>
                        {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                    </div>
                </td>
                <td>
                    @php
                        $statusClass = 'status-dikembalikan';
                        $statusIcon = 'fa-check-circle';
                        
                        if($p->status == 'dipinjam') {
                            $isLate = \Carbon\Carbon::parse($p->tanggal_kembali)->isPast();
                            if($isLate) {
                                $statusClass = 'status-terlambat';
                                $statusIcon = 'fa-exclamation-circle';
                            } else {
                                $statusClass = 'status-dipinjam';
                                $statusIcon = 'fa-clock';
                            }
                        }
                    @endphp
                    
                    <span class="status-badge {{ $statusClass }}">
                        <i class="fas {{ $statusIcon }}"></i>
                        {{ $p->status == 'dipinjam' && \Carbon\Carbon::parse($p->tanggal_kembali)->isPast() ? 'Terlambat' : ucfirst($p->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>Tidak Ada Data Peminjaman</h5>
                        <p>Belum ada data peminjaman untuk periode yang dipilih</p>
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection