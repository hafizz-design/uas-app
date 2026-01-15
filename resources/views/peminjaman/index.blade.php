@extends('layouts.dashboard')

@section('title','Data Peminjaman')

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
        color: #f59e0b;
    }
    
    .btn-add {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        padding: 12px 24px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5);
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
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
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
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
        background-color: #fffbeb;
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
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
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
        color: #f59e0b;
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
    
    .date-info {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
    
    .date-info i {
        color: #94a3b8;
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
        color: #f59e0b;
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
    
    .late-indicator {
        position: absolute;
        top: -4px;
        right: -4px;
        width: 10px;
        height: 10px;
        background: #ef4444;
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
        <i class="fas fa-hand-holding"></i>
        Data Peminjaman Buku
    </h4>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-add">
        <i class="fas fa-plus-circle"></i>
        Tambah Peminjaman
    </a>
</div>

<div class="table-container">
    <table class="table table-custom">
        <thead>
            <tr>
                <th>No</th>
                <th>Anggota</th>
                <th>Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($peminjaman as $no => $p)
            <tr>
                <td>
                    <span class="badge-number">{{ $no+1 }}</span>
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
                    <div class="date-badge">
                        <i class="fas fa-calendar-day"></i>
                        {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}
                    </div>
                </td>
                <td>
                    <div class="date-badge">
                        <i class="fas fa-calendar-check"></i>
                        {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') }}
                    </div>
                </td>
                <td>
                    @php
                        $statusClass = 'status-dikembalikan';
                        $statusIcon = 'fa-check-circle';
                        $statusText = ucfirst($p->status);
                        
                        if($p->status == 'dipinjam') {
                            $isLate = \Carbon\Carbon::parse($p->tanggal_kembali)->isPast();
                            if($isLate) {
                                $statusClass = 'status-terlambat';
                                $statusIcon = 'fa-exclamation-circle';
                                $statusText = 'Terlambat';
                            } else {
                                $statusClass = 'status-dipinjam';
                                $statusIcon = 'fa-clock';
                            }
                        }
                    @endphp
                    
                    <span class="status-badge {{ $statusClass }}" style="position: relative;">
                        <i class="fas {{ $statusIcon }}"></i>
                        {{ $statusText }}
                        @if($p->status == 'dipinjam' && \Carbon\Carbon::parse($p->tanggal_kembali)->isPast())
                            <span class="late-indicator"></span>
                        @endif
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-edit">
                            <i class="fas fa-edit"></i> Edit
                        </a>

                        <form action="{{ route('peminjaman.destroy',$p->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete"
                                onclick="return confirm('Yakin hapus data peminjaman ini?')">
                                <i class="fas fa-trash-alt"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">
                    <div class="empty-state">
                        <i class="fas fa-clipboard-list"></i>
                        <h5>Belum Ada Data Peminjaman</h5>
                        <p>Silakan tambahkan peminjaman baru dengan klik tombol "Tambah Peminjaman"</p>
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

<script>
function hapusData(id) {
    Swal.fire({
        title: 'Yakin mau hapus?',
        text: 'Data ini tidak bisa dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}
</script>
