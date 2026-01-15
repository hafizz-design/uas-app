@extends('layouts.dashboard')

@section('title','Edit Buku')

@section('content')

<style>
    .form-header {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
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
        color: #f5576c;
        font-size: 16px;
    }
    
    .form-control-custom {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f8fafc;
    }
    
    .form-control-custom:focus {
        border-color: #f5576c;
        box-shadow: 0 0 0 4px rgba(245, 87, 108, 0.1);
        outline: none;
        background-color: white;
    }
    
    .form-control-custom:hover {
        border-color: #cbd5e1;
        background-color: white;
    }
    
    .btn-update {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 87, 108, 0.4);
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 87, 108, 0.5);
        background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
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
    
    .form-section {
        background: #fef2f2;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        border-left: 4px solid #f5576c;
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
        color: #f5576c;
    }
    
    .badge-edit {
        background: linear-gradient(135deg, #ffeaa7 0%, #fdcb6e 100%);
        color: #2d3436;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: auto;
    }
</style>

<form action="{{ route('buku.update',$buku->id) }}" method="POST" class="card form-card p-4">
    @csrf
    @method('PUT')
    
    <div class="form-header">
        <h4>
            <i class="fas fa-edit"></i>
            Edit Buku
            <span class="badge-edit">
                <i class="fas fa-clock"></i>
                Mode Edit
            </span>
        </h4>
        <p>Perbarui informasi buku yang sudah tersimpan di perpustakaan</p>
    </div>

    {{-- Informasi Identitas Buku --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-id-card"></i>
            Informasi Identitas
        </div>
        
        <div class="form-row-grid">
            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-barcode"></i>
                    Kode Buku
                </label>
                <input type="text" name="kode_buku" class="form-control form-control-custom" 
                    value="{{ $buku->kode_buku }}" placeholder="Contoh: BK001" required>
            </div>

            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-book"></i>
                    Judul Buku
                </label>
                <input type="text" name="judul_buku" class="form-control form-control-custom" 
                    value="{{ $buku->judul_buku }}" placeholder="Masukkan judul buku" required>
            </div>
        </div>
    </div>

    {{-- Informasi Penerbitan --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-info-circle"></i>
            Informasi Penerbitan
        </div>
        
        <div class="form-row-grid">
            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-user-edit"></i>
                    Pengarang
                </label>
                <input type="text" name="pengarang" class="form-control form-control-custom" 
                    value="{{ $buku->pengarang }}" placeholder="Nama pengarang" required>
            </div>

            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-building"></i>
                    Penerbit
                </label>
                <input type="text" name="penerbit" class="form-control form-control-custom" 
                    value="{{ $buku->penerbit }}" placeholder="Nama penerbit" required>
            </div>
        </div>

        <div class="form-row-grid">
            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-calendar-alt"></i>
                    Tahun Terbit
                </label>
                <input type="number" name="tahun_terbit" class="form-control form-control-custom" 
                    value="{{ $buku->tahun_terbit }}" placeholder="2024" min="1900" max="2100" required>
            </div>

            <div class="mb-3">
                <label class="form-label-custom">
                    <i class="fas fa-boxes"></i>
                    Stok
                </label>
                <input type="number" name="stok" class="form-control form-control-custom" 
                    value="{{ $buku->stok }}" placeholder="Jumlah stok tersedia" min="0" required>
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-update">
            <i class="fas fa-sync-alt me-2"></i>
            Update Data
        </button>
        <a href="{{ route('buku.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

</form>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection