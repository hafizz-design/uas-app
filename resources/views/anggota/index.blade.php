@extends('layouts.dashboard')

@section('title','Data Anggota')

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
        color: #10b981;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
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
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
        background-color: #f0fdf4;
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
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 13px;
        display: inline-block;
        min-width: 35px;
        text-align: center;
    }
    
    .badge-member-id {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
        padding: 6px 12px;
        border-radius: 8px;
        font-weight: 600;
        font-size: 12px;
        font-family: 'Courier New', monospace;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    
    .badge-member-id i {
        font-size: 14px;
    }
    
    .member-name {
        font-weight: 600;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .member-name i {
        color: #10b981;
        font-size: 18px;
    }
    
    .address-info {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        max-width: 300px;
    }
    
    .address-info i {
        color: #94a3b8;
        margin-top: 2px;
        flex-shrink: 0;
    }
    
    .phone-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 500;
    }
    
    .phone-info i {
        color: #10b981;
        font-size: 16px;
    }
    
    .btn-edit {
        background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        font-size: 13px;
        box-shadow: 0 2px 8px rgba(251, 191, 36, 0.3);
    }
    
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(251, 191, 36, 0.4);
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
        color: #10b981;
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
        
        .address-info {
            max-width: 200px;
        }
    }
</style>

<div class="page-header">
    <h4 class="page-title">
        <i class="fas fa-users"></i>
        Data Anggota Perpustakaan
    </h4>
    <a href="{{ route('anggota.create') }}" class="btn btn-add">
        <i class="fas fa-user-plus"></i>
        Tambah Anggota
    </a>
</div>

<div class="table-container">
    <table class="table table-custom">
        <thead>
            <tr>
                <th>No</th>
                <th>No Anggota</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggota as $no => $a)
            <tr>
                <td>
                    <span class="badge-number">{{ $no + 1 }}</span>
                </td>
                <td>
                    <span class="badge-member-id">
                        <i class="fas fa-id-card"></i>
                        {{ $a->no_anggota }}
                    </span>
                </td>
                <td>
                    <div class="member-name">
                        <i class="fas fa-user-circle"></i>
                        {{ $a->nama_anggota }}
                    </div>
                </td>
                <td>
                    <div class="address-info">
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ $a->alamat }}</span>
                    </div>
                </td>
                <td>
                    <div class="phone-info">
                        <i class="fas fa-phone-alt"></i>
                        {{ $a->no_hp }}
                    </div>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('anggota.edit', $a->id) }}" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <form action="{{ route('anggota.destroy', $a->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete"
                                onclick="return confirm('Yakin hapus data anggota ini?')">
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
                        <i class="fas fa-user-friends"></i>
                        <h5>Belum Ada Data Anggota</h5>
                        <p>Silakan tambahkan anggota baru dengan klik tombol "Tambah Anggota"</p>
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