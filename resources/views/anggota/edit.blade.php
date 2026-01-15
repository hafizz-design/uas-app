@extends('layouts.dashboard')

@section('title','Edit Anggota')

@section('content')

<style>
    .form-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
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
        color: #10b981;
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
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
        outline: none;
        background-color: white;
    }
    
    .form-control-custom:hover {
        border-color: #cbd5e1;
        background-color: white;
    }
    
    textarea.form-control-custom {
        resize: vertical;
        min-height: 100px;
    }
    
    .btn-update {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
    }
    
    .btn-update:hover {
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
        background: #f0fdf4;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 24px;
        border-left: 4px solid #10b981;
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
        color: #10b981;
    }
    
    .badge-edit {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-left: auto;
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
</style>

<form action="{{ route('anggota.update',$anggota->id) }}" method="POST" class="card form-card p-4">
    @csrf
    @method('PUT')
    
    <div class="form-header">
        <h4>
            <i class="fas fa-user-edit"></i>
            Edit Data Anggota
            <span class="badge-edit">
                <i class="fas fa-clock"></i>
                Mode Edit
            </span>
        </h4>
        <p>Perbarui informasi anggota perpustakaan</p>
    </div>

    {{-- Informasi Identitas --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-id-card"></i>
            Informasi Identitas
        </div>
        
        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-barcode"></i>
                No Anggota
            </label>
            <input type="text" name="no_anggota" class="form-control form-control-custom" 
                value="{{ $anggota->no_anggota }}" placeholder="Contoh: A001" required>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Nomor identifikasi unik anggota
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-user-circle"></i>
                Nama Anggota
            </label>
            <input type="text" name="nama_anggota" class="form-control form-control-custom" 
                value="{{ $anggota->nama_anggota }}" placeholder="Masukkan nama lengkap" required>
        </div>
    </div>

    {{-- Informasi Kontak --}}
    <div class="form-section">
        <div class="section-title">
            <i class="fas fa-address-book"></i>
            Informasi Kontak
        </div>
        
        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-map-marker-alt"></i>
                Alamat
            </label>
            <textarea name="alamat" class="form-control form-control-custom" 
                placeholder="Masukkan alamat lengkap" required>{{ $anggota->alamat }}</textarea>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Alamat lengkap tempat tinggal anggota
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label-custom">
                <i class="fas fa-phone-alt"></i>
                No HP
            </label>
            <input type="text" name="no_hp" class="form-control form-control-custom" 
                value="{{ $anggota->no_hp }}" placeholder="Contoh: 081234567890" required>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Nomor yang dapat dihubungi
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-update">
            <i class="fas fa-sync-alt me-2"></i>
            Update Data
        </button>
        <a href="{{ route('anggota.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>

</form>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection