@extends('layouts.dashboard')

@section('title','Data Pengembalian')

@section('content')

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        gap: 15px;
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
        color: #8b5cf6;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.5);
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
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
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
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
        background-color: #faf5ff;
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
        background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
        color: #5b21b6;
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
        color: #8b5cf6;
        font-size: 18px;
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
    
    .date-badge {
        background: #f1f5f9;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .date-badge i {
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
    }
    
    .status-ontime {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }
    
    .status-late {
        background: linear-gradient(135deg, #fecdd3 0%, #fda4af 100%);
        color: #9f1239;
        position: relative;
    }
    
    .pulse-dot {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 8px;
        height: 8px;
        background: #dc2626;
        border-radius: 50%;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.5;
        }
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        margin-bottom: 4px;
    }
    
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: white;
    }
    
    .btn-delete {
        background: linear-gradient(135deg, #f87171 0%, #ef4444 100%);
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(248, 113, 113, 0.3);
    }
    
    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(248, 113, 113, 0.4);
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
    }
    
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
        flex-wrap: wrap;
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
        color: #8b5cf6;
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
    
    .late-days {
        font-weight: 700;
        color: #dc2626;
    }
    
    @media (max-width: 768px) {
        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .table-container {
            overflow-x: auto;
        }
        
        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="page-header">
    <h4 class="page-title">
        <i class="fas fa-undo"></i>
        Data Pengembalian Buku
    </h4>
    <a href="{{ route('pengembalian.create') }}" class="btn btn-add">
        <i class="fas fa-plus-circle"></i>
        Tambah Pengembalian
    </a>
</div>

<div class="table-container">
    <table class="table table-custom">
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pengembalian as $no => $p)
            <tr>
                <td>
                    <span class="badge-number">{{ $no+1 }}</span>
                </td>
                <td>
                    <div class="member-name">
                        <i class="fas fa-user-circle"></i>
                        {{ $p->peminjaman->anggota->nama_anggota }}
                    </div>
                </td>
                <td>
                    <div class="book-info">
                        <i class="fas fa-book"></i>
                        {{ $p->peminjaman->buku->judul_buku }}
                    </div>
                </td>
                <td>
                    <div class="date-badge">
                        <i class="fas fa-calendar-check"></i>
                        {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                    </div>
                </td>
                <td>
                    @if($p->terlambat > 0)
                        <span class="status-badge status-late">
                            <i class="fas fa-exclamation-triangle"></i>
                            Terlambat <span class="late-days">{{ $p->terlambat }}</span> hari
                            <span class="pulse-dot"></span>
                        </span>
                    @else
                        <span class="status-badge status-ontime">
                            <i class="fas fa-check-circle"></i>
                            Tepat Waktu
                        </span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('pengembalian.edit',$p->id) }}" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <form action="{{ route('pengembalian.destroy',$p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete"
                                onclick="return confirm('Yakin hapus data pengembalian ini?')">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h5>Belum Ada Data Pengembalian</h5>
                        <p>Silakan tambahkan pengembalian baru dengan klik tombol "Tambah Pengembalian"</p>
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