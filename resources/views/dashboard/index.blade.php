@extends('layouts.dashboard')

@section('title', 'Dashboard')

@section('content')
<style>
    .stats-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.15) !important;
    }
    
    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--gradient-start), var(--gradient-end));
    }
    
    .stats-card.blue {
        --gradient-start: #4facfe;
        --gradient-end: #00f2fe;
        background: linear-gradient(135deg, #e0f2fe 0%, #ffffff 100%);
    }
    
    .stats-card.green {
        --gradient-start: #43e97b;
        --gradient-end: #38f9d7;
        background: linear-gradient(135deg, #d1fae5 0%, #ffffff 100%);
    }
    
    .stats-card.orange {
        --gradient-start: #fa709a;
        --gradient-end: #fee140;
        background: linear-gradient(135deg, #fed7aa 0%, #ffffff 100%);
    }
    
    .stats-card.red {
        --gradient-start: #f093fb;
        --gradient-end: #f5576c;
        background: linear-gradient(135deg, #fecdd3 0%, #ffffff 100%);
    }
    
    .stats-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin: 0 auto 15px;
        background: linear-gradient(135deg, var(--gradient-start), var(--gradient-end));
        color: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .stats-card h6 {
        color: #64748b;
        font-size: 14px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 10px;
    }
    
    .stats-card h3 {
        color: #1e293b;
        font-size: 32px;
        font-weight: 700;
        margin: 0;
    }
    
    .chart-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }
    
    .chart-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    
    .chart-card h6 {
        color: #1e293b;
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }
    
    .page-title {
        color: #1e293b;
        font-weight: 700;
        font-size: 28px;
        margin-bottom: 25px;
        position: relative;
        padding-left: 15px;
    }
    
    .page-title::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 4px;
        height: 30px;
        background: linear-gradient(180deg, #4facfe 0%, #00f2fe 100%);
        border-radius: 2px;
    }
</style>

<h4 class="page-title">Dashboard</h4>

{{-- KARTU STATISTIK --}}
<div class="row mb-4">

    <div class="col-md-3">
        <div class="card stats-card blue shadow-sm">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-book"></i>
                </div>
                <h6>Total Buku</h6>
                <h3>{{ $totalBuku }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card green shadow-sm">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h6>Total Anggota</h6>
                <h3>{{ $totalAnggota }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card orange shadow-sm">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-hand-holding"></i>
                </div>
                <h6>Peminjaman</h6>
                <h3>{{ $totalPeminjaman }}</h3>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stats-card red shadow-sm">
            <div class="card-body text-center">
                <div class="stats-icon">
                    <i class="fas fa-undo"></i>
                </div>
                <h6>Pengembalian</h6>
                <h3>{{ $totalPengembalian }}</h3>
            </div>
        </div>
    </div>

</div>

{{-- GRAFIK --}}
<div class="row">

    <div class="col-md-6">
        <div class="card chart-card">
            <div class="card-body">
                <h6 class="text-center">Grafik Data Master</h6>
                <canvas id="chartMaster"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card chart-card">
            <div class="card-body">
                <h6 class="text-center">Grafik Transaksi</h6>
                <canvas id="chartTransaksi"></canvas>
            </div>
        </div>
    </div>

</div>

{{-- FONT AWESOME (untuk ikon) --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

{{-- CHART JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const chartMaster = new Chart(document.getElementById('chartMaster'), {
    type: 'bar',
    data: {
        labels: ['Buku', 'Anggota'],
        datasets: [{
            label: 'Jumlah',
            data: [{{ $totalBuku }}, {{ $totalAnggota }}],
            backgroundColor: ['#0d6efd','#198754']
        }]
    }
});

const chartTransaksi = new Chart(document.getElementById('chartTransaksi'), {
    type: 'pie',
    data: {
        labels: ['Peminjaman', 'Pengembalian'],
        datasets: [{
            data: [{{ $totalPeminjaman }}, {{ $totalPengembalian }}],
            backgroundColor: ['#ffc107','#dc3545']
        }]
    }
});
</script>
@endsection