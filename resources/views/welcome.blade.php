<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Informasi Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            min-height: 100vh;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.05)" d="M0,96L48,112C96,128,192,160,288,160C384,160,480,128,576,122.7C672,117,768,139,864,149.3C960,160,1056,160,1152,138.7C1248,117,1344,75,1392,53.3L1440,32L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>') no-repeat bottom;
            background-size: cover;
            pointer-events: none;
        }

        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.1) !important;
            padding: 1rem 0;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-size: 1.5rem;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .btn-light {
            background: rgba(255, 255, 255, 0.9);
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            color: #667eea;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .btn-light:hover {
            background: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
        }

        .hero {
            padding-top: 150px;
            position: relative;
            z-index: 1;
            animation: fadeIn 1s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h1 {
            font-size: 3.5rem;
            font-weight: 800;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.3);
            margin-bottom: 1.5rem;
            letter-spacing: -1px;
        }

        .lead {
            font-size: 1.3rem;
            font-weight: 300;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.2);
            max-width: 700px;
            margin: 0 auto 2rem;
            line-height: 1.8;
        }

        .btn-warning {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            border: none;
            padding: 1rem 3rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
            box-shadow: 0 8px 25px rgba(245, 87, 108, 0.4);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-warning::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .btn-warning:hover::before {
            left: 100%;
        }

        .btn-warning:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(245, 87, 108, 0.5);
            background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
        }

        .features-section {
            margin-top: 5rem;
        }

        .card-feature {
            border: none;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            padding: 2.5rem 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s ease;
            animation: slideUp 0.6s ease forwards;
            opacity: 0;
        }

        .card-feature:nth-child(1) {
            animation-delay: 0.2s;
        }

        .card-feature:nth-child(2) {
            animation-delay: 0.4s;
        }

        .card-feature:nth-child(3) {
            animation-delay: 0.6s;
        }

        .card-feature:nth-child(4) {
            animation-delay: 0.8s;
        }

        @keyframes slideUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
            from {
                opacity: 0;
                transform: translateY(30px);
            }
        }

        .card-feature:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 45px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.25);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #f093fb, #f5576c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            box-shadow: 0 5px 15px rgba(245, 87, 108, 0.4);
            transition: all 0.3s ease;
        }

        .card-feature:hover .feature-icon {
            transform: rotate(360deg) scale(1.1);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #fff;
        }

        .feature-text {
            font-size: 1rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.9);
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 2.5rem;
            }

            .lead {
                font-size: 1.1rem;
            }

            .hero {
                padding-top: 120px;
            }

            .btn-warning {
                padding: 0.8rem 2rem;
                font-size: 1rem;
            }
        }

        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">📚 Perpustakaan</a>
        <a href="/login" class="btn btn-light btn-sm">Login</a>
    </div>
</nav>

<div class="container hero text-center">
    <h1 class="fw-bold mb-3 floating">Sistem Informasi Perpustakaan</h1>
    <p class="lead mb-4">
        Aplikasi pengelolaan data buku, anggota, peminjaman dan pengembalian dengan sistem terintegrasi dan mudah digunakan
    </p>

    <a href="/login" class="btn btn-warning btn-lg px-4">
        Masuk ke Sistem
    </a>

    <div class="row features-section">
        <div class="col-md-6 col-lg-3">
            <div class="card-feature">
                <div class="feature-icon">📖</div>
                <h3 class="feature-title">Data Buku</h3>
                <p class="feature-text">Kelola koleksi buku perpustakaan dengan mudah dan terorganisir</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-feature">
                <div class="feature-icon">👥</div>
                <h3 class="feature-title">Data Anggota</h3>
                <p class="feature-text">Manajemen data anggota perpustakaan secara digital</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-feature">
                <div class="feature-icon">📋</div>
                <h3 class="feature-title">Peminjaman</h3>
                <p class="feature-text">Sistem peminjaman buku yang cepat dan akurat</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-feature">
                <div class="feature-icon">✅</div>
                <h3 class="feature-title">Pengembalian</h3>
                <p class="feature-text">Proses pengembalian buku yang efisien dan tercatat</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>