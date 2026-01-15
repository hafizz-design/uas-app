@extends('layouts.dashboard')

@section('title','Pengembalian Buku')

@section('content')

<style>
    .form-header {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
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
        color: #8b5cf6;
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
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        outline: none;
    }
    
    .form-control-custom:hover, .form-select-custom:hover {
        border-color: #cbd5e1;
    }
    
    .form-select-custom {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%238b5cf6' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px 12px;
        padding-right: 40px;
        cursor: pointer;
    }
    
    .btn-save {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }
    
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5);
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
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
        background: #faf5ff;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        border-left: 4px solid #8b5cf6;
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
        color: #8b5cf6;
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
    
    .loan-option {
        padding: 4px 0;
    }
    
    .loan-info {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }
    
    .loan-member {
        font-weight: 600;
        color: #1e293b;
    }
    
    .loan-book {
        font-size: 13px;
        color: #64748b;
    }
    
    .info-card {
        background: linear-gradient(135deg, #ede9fe 0%, #ddd6fe 100%);
        border-left: 4px solid #8b5cf6;
        padding: 16px;
        border-radius: 10px;
        margin-bottom: 24px;
    }
    
    .info-card h6 {
        color: #5b21b6;
        font-weight: 700;
        font-size: 14px;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .info-card p {
        color: #6d28d9;
        font-size: 13px;
        margin: 0;
        line-height: 1.6;
    }
</style>

<form action="{{ route('pengembalian.store') }}" method="POST" class="card form-card p-4">
    @csrf
    
    <div class="form-header">
        <h4>
            <i class="fas fa-undo-alt"></i>
            Pengembalian Buku
        </h4>
        <p>Proses pengembalian buku dari anggota perpustakaan</p>
    </div>

    {{-- Info Card --}}
    <div class="info-card">
        <h6>
            <i class="fas fa-info-circle"></i>
            Informasi Penting
        </h6>
        <p>
            <i class="fas fa-check-circle" style="color: #10b981;"></i> 
            Pastikan buku yang dikembalikan dalam kondisi baik
            <br>
            <i class="fas fa-check-circle" style="color: #10b981;"></i> 
            Sistem akan otomatis menghitung keterlambatan jika ada
            <br>
            <i class="fas fa-check-circle" style="color: #10b981;"></i> 
            Stok buku akan bertambah setelah pengembalian berhasil
        </p>
    </div>

    {{-- Data Peminjaman --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-clipboard-list"></i>
            Data Peminjaman
        </div>
        
        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-list-alt"></i>
                Pilih Peminjaman
            </label>
            <select name="peminjaman_id" class="form-select form-select-custom" required>
                <option value="">-- Pilih Peminjaman yang Akan Dikembalikan --</option>
                @foreach($peminjaman as $p)
                    <option value="{{ $p->id }}">
                        👤 {{ $p->anggota->nama_anggota }} | 📚 {{ $p->buku->judul_buku }} | 📅 Pinjam: {{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Pilih data peminjaman yang buku-nya akan dikembalikan
            </div>
        </div>
    </div>

    {{-- Tanggal Pengembalian --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-calendar-check"></i>
            Tanggal Pengembalian
        </div>
        
        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-calendar-alt"></i>
                Tanggal Kembali
            </label>
            <input type="date" name="tanggal_kembali" class="form-control form-control-custom"
                   value="{{ date('Y-m-d') }}" required>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Tanggal buku dikembalikan (default: hari ini)
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-save">
            <i class="fas fa-check-double me-2"></i>
            Proses Pengembalian
        </button>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

</form>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection