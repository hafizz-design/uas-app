@extends('layouts.dashboard')

@section('title','Edit Pengembalian')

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
        background-color: #f8fafc;
    }
    
    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 4px rgba(139, 92, 246, 0.1);
        outline: none;
        background-color: white;
    }
    
    .form-control-custom:hover, .form-select-custom:hover {
        border-color: #cbd5e1;
        background-color: white;
    }
    
    .form-select-custom {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%238b5cf6' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 16px 12px;
        padding-right: 40px;
        cursor: pointer;
    }
    
    .btn-update {
        background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.4);
    }
    
    .btn-update:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.5);
        background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%);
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
    
    .badge-edit {
        background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
        color: #1e40af;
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
    
    .alert-custom {
        border: none;
        border-radius: 12px;
        padding: 16px 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideDown 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .alert-late {
        background: linear-gradient(135deg, #fecdd3 0%, #fda4af 100%);
        color: #9f1239;
        border-left: 4px solid #dc2626;
    }
    
    .alert-late i {
        font-size: 24px;
        animation: pulse 2s infinite;
    }
    
    .alert-ontime {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
        border-left: 4px solid #10b981;
    }
    
    .alert-ontime i {
        font-size: 24px;
    }
    
    .late-days {
        font-size: 20px;
        font-weight: 800;
        color: #dc2626;
    }
    
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.6;
        }
    }
</style>

<form action="{{ route('pengembalian.update', $pengembalian->id) }}" method="POST" class="card form-card p-4">
    @csrf
    @method('PUT')
    
    <div class="form-header">
        <h4>
            <i class="fas fa-edit"></i>
            Edit Data Pengembalian
            <span class="badge-edit">
                <i class="fas fa-clock"></i>
                Mode Edit
            </span>
        </h4>
        <p>Perbarui informasi pengembalian buku perpustakaan</p>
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
                Peminjaman
            </label>
            <select name="peminjaman_id" id="peminjaman" class="form-select form-select-custom" required>
                @foreach($peminjaman as $p)
                    <option value="{{ $p->id }}"
                        data-kembali="{{ $p->tanggal_kembali }}"
                        {{ $pengembalian->peminjaman_id == $p->id ? 'selected' : '' }}>
                        👤 {{ $p->anggota->nama_anggota }} | 📚 {{ $p->buku->judul_buku }} | 📅 Batas: {{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d/m/Y') }}
                    </option>
                @endforeach
            </select>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Data peminjaman yang akan diupdate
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
                Tanggal Dikembalikan
            </label>
            <input type="date" name="tanggal_kembali" id="tanggal_kembali" 
                   class="form-control form-control-custom"
                   value="{{ $pengembalian->tanggal_kembali }}" required>
            <div class="input-hint">
                <i class="fas fa-info-circle"></i>
                Tanggal buku dikembalikan oleh anggota
            </div>
        </div>
    </div>

    {{-- INFO TERLAMBAT --}}
    <div class="d-none" id="infoTerlambat"></div>

    {{-- Tombol Aksi --}}
    <div class="d-flex gap-3 mt-4">
        <button type="submit" class="btn btn-update">
            <i class="fas fa-sync-alt me-2"></i>
            Update Data
        </button>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-back">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
    </div>
</form>

{{-- Font Awesome --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- ================= JAVASCRIPT ================= --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const peminjaman = document.getElementById('peminjaman');
    const tglKembali = document.getElementById('tanggal_kembali');
    const info = document.getElementById('infoTerlambat');

    function hitungTerlambat() {

        const selected = peminjaman.options[peminjaman.selectedIndex];
        const tglSeharusnya = selected?.getAttribute('data-kembali');

        if (!tglSeharusnya || !tglKembali.value) {
            info.classList.add('d-none');
            return;
        }

        const a = new Date(tglSeharusnya);
        const b = new Date(tglKembali.value);

        const diff = Math.floor((b - a) / (1000 * 60 * 60 * 24));

        info.classList.remove('d-none');

        if (diff > 0) {
            info.className = 'alert alert-custom alert-late mb-4';
            info.innerHTML = `
                <i class="fas fa-exclamation-triangle"></i>
                <div style="flex: 1;">
                    <div style="font-size: 16px; margin-bottom: 4px;">
                        <i class="fas fa-clock"></i> Keterlambatan Terdeteksi
                    </div>
                    <div style="font-size: 14px; font-weight: 500;">
                        Terlambat <span class="late-days">${diff}</span> hari dari batas waktu pengembalian
                    </div>
                </div>
            `;
        } else {
            info.className = 'alert alert-custom alert-ontime mb-4';
            info.innerHTML = `
                <i class="fas fa-check-circle"></i>
                <div style="flex: 1;">
                    <div style="font-size: 16px; margin-bottom: 4px;">
                        <i class="fas fa-thumbs-up"></i> Pengembalian Tepat Waktu
                    </div>
                    <div style="font-size: 14px; font-weight: 500;">
                        Buku dikembalikan sesuai atau sebelum batas waktu
                    </div>
                </div>
            `;
        }
    }

    peminjaman.addEventListener('change', hitungTerlambat);
    tglKembali.addEventListener('change', hitungTerlambat);

    // 🔥 WAJIB: HITUNG SAAT HALAMAN DIBUKA
    hitungTerlambat();

});
</script>

@endsection