@extends('layouts.dashboard')

@section('title','Tambah Peminjaman')

@section('content')

<style>
    .form-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        padding: 25px;
        border-radius: 15px 15px 0 0;
        margin: -1.5rem -1.5rem 2rem -1.5rem;
    }
    
    .form-header h4 {
        margin: 0;
        font-weight: 700;
        font-size: 24px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .form-header p {
        margin: 8px 0 0 0;
        opacity: 0.95;
        font-size: 14px;
    }
    
    .form-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        overflow: hidden;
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
        color: #f59e0b;
        font-size: 16px;
    }
    
    .form-control-custom, .form-select-custom {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: white;
    }
    
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        outline: none;
    }
    
    .form-control-custom:hover, .form-select-custom:hover {
        border-color: #cbd5e1;
    }
    
    .form-select-custom {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23f59e0b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px 12px;
        padding-right: 40px;
        cursor: pointer;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.5);
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
    }
    
    .btn-back {
        background: #f1f5f9;
        border: 2px solid #e2e8f0;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        color: #475569;
        transition: all 0.3s ease;
    }
    
    .btn-back:hover {
        background: #e2e8f0;
        border-color: #cbd5e1;
        color: #1e293b;
        transform: translateY(-2px);
    }
    
    .form-section {
        background: #fffbeb;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        border-left: 4px solid #f59e0b;
    }
    
    .section-title {
        font-weight: 700;
        color: #1e293b;
        font-size: 16px;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .section-title i {
        color: #f59e0b;
    }
    
    .input-hint {
        font-size: 12px;
        color: #64748b;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .input-hint i {
        color: #94a3b8;
        font-size: 11px;
    }
    
    .stock-indicator {
        display: inline-block;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        margin-left: 8px;
    }
    
    .stock-high {
        background: #d1fae5;
        color: #065f46;
    }
    
    .stock-medium {
        background: #fed7aa;
        color: #92400e;
    }
    
    .stock-low {
        background: #fecdd3;
        color: #9f1239;
    }
    
    .form-row-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    @media (max-width: 768px) {
        .form-row-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<form action="{{ route('peminjaman.store') }}" method="POST" class="card form-card p-4">
    @csrf
    
    <div class="form-header">
        <h4>
            <i class="fas fa-hand-holding"></i>
            Tambah Peminjaman Baru
        </h4>
        <p>Lengkapi informasi peminjaman buku untuk anggota perpustakaan</p>
    </div>

    {{-- Informasi Peminjam --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-user-check"></i>
            Informasi Peminjam
        </div>
        
        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-user-circle"></i>
                Anggota
            </label>
            <select name="anggota_id" class="form-select form-select-custom" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggota as $a)
                    <option value="{{ $a->id }}">
                        {{ $a->nama_anggota }} ({{ $a->no_anggota }})
                    </option>
                @endforeach
            </select>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Pilih anggota yang akan meminjam buku
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-book"></i>
                Buku
            </label>
            <select name="buku_id" class="form-select form-select-custom" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($buku as $b)
                    <option value="{{ $b->id }}">
                        {{ $b->judul_buku }}
                        <span class="stock-indicator {{ $b->stok > 10 ? 'stock-high' : ($b->stok > 5 ? 'stock-medium' : 'stock-low') }}">
                            Stok: {{ $b->stok }}
                        </span>
                    </option>
                @endforeach
            </select>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Pilih buku yang akan dipinjam (perhatikan ketersediaan stok)
            </div>
        </div>
    </div>

    {{-- Informasi Tanggal --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-calendar-alt"></i>
            Jadwal Peminjaman
        </div>
        
        <div class="form-row-grid">
            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-calendar-day"></i>
                    Tanggal Pinjam
                </label>
                <input type="date" name="tanggal_pinjam" class="form-control form-control-custom" 
                    value="{{ date('Y-m-d') }}" required>
                <div class="input-hint">
                    <i class="fas fa-info-circle"></i>
                    Tanggal mulai peminjaman
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-calendar-check"></i>
                    Tanggal Kembali
                </label>
                <input type="date" name="tanggal_kembali" class="form-control form-control-custom" 
                    value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                <div class="input-hint">
                    <i class="fas fa-info-circle"></i>
                    Batas waktu pengembalian buku
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-save">
            <i class="fas fa-save me-2"></i>
            Simpan Peminjaman
        </button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

</form>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection