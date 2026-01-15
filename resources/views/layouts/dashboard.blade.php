<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    

    <style>
        /* RESET & BASE */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 50%, #ec4899 100%);
            background-attachment: fixed;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* Add subtle book pattern overlay */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: 
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255,255,255,.03) 35px, rgba(255,255,255,.03) 70px);
            pointer-events: none;
            z-index: 1;
        }

        /* D-FLEX WRAPPER */
        .d-flex {
            position: relative;
            z-index: 2;
        }

        /* SIDEBAR */
        .sidebar {
            min-height: 100vh;
            width: 260px;
            background: rgba(30, 41, 59, 0.95) !important;
            backdrop-filter: blur(20px);
            border-right: 2px solid rgba(139, 92, 246, 0.3);
            box-shadow: 4px 0 30px rgba(124, 58, 237, 0.2);
            transition: all 0.3s ease;
            position: relative;
            z-index: 1000;
        }

        .sidebar::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(180deg, 
                rgba(30, 58, 138, 0.4) 0%, 
                rgba(124, 58, 237, 0.4) 50%,
                rgba(236, 72, 153, 0.4) 100%);
            z-index: -1;
        }

        /* Decorative book spine effect */
        .sidebar::after {
            content: '';
            position: absolute;
            top: 20%;
            right: 0;
            width: 3px;
            height: 60%;
            background: linear-gradient(180deg, #fbbf24, #f59e0b, #f97316);
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }

        /* SIDEBAR HEADING */
        .sidebar h5 {
            font-size: 1.5rem;
            font-weight: 700;
            padding: 1.5rem 1.5rem !important;
            color: #ffffff !important;
            text-shadow: 0 2px 15px rgba(124, 58, 237, 0.5);
            border-bottom: 2px solid rgba(139, 92, 246, 0.3) !important;
            background: rgba(30, 58, 138, 0.3);
            position: relative;
            overflow: hidden;
        }

        /* Library icon animation */
        .sidebar h5::before {
            content: '📚 ';
            font-size: 1.8rem;
            display: inline-block;
            animation: bookFloat 3s ease-in-out infinite;
            filter: drop-shadow(0 0 8px rgba(251, 191, 36, 0.6));
            margin-right: 0.5rem;
        }

        @keyframes bookFloat {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            25% { transform: translateY(-5px) rotate(-3deg); }
            50% { transform: translateY(-8px) rotate(0deg); }
            75% { transform: translateY(-5px) rotate(3deg); }
        }

        /* Add decorative element */
        .sidebar h5::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: linear-gradient(90deg, 
                transparent 0%, 
                #fbbf24 25%, 
                #f59e0b 50%, 
                #fbbf24 75%, 
                transparent 100%);
            animation: shimmerLine 3s ease-in-out infinite;
        }

        @keyframes shimmerLine {
            0%, 100% { opacity: 0.5; }
            50% { opacity: 1; }
        }

        /* SIDEBAR MENU LINKS */
        .sidebar a {
            color: #e2e8f0 !important;
            text-decoration: none !important;
            padding: 14px 20px !important;
            display: block !important;
            border-radius: 12px;
            margin: 0.5rem 0.75rem;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
            overflow: hidden;
        }

        /* Gradient border effect */
        .sidebar a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(180deg, #fbbf24 0%, #f59e0b 50%, #f97316 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
            box-shadow: 0 0 10px rgba(251, 191, 36, 0.5);
        }

        .sidebar a:hover {
            background: rgba(139, 92, 246, 0.2) !important;
            color: #fff !important;
            transform: translateX(8px);
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
        }

        .sidebar a:hover::before {
            transform: scaleY(1);
        }

        .sidebar a.active {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.3) 0%, rgba(236, 72, 153, 0.3) 100%) !important;
            font-weight: 600;
            color: #fff !important;
            box-shadow: 0 4px 25px rgba(124, 58, 237, 0.4);
            border: 1px solid rgba(139, 92, 246, 0.4);
        }

        .sidebar a.active::before {
            transform: scaleY(1);
        }

        /* MAIN CONTENT WRAPPER */
        .flex-grow-1 {
            width: 100%;
            background-color: transparent;
            padding: 0;
            min-height: 100vh;
        }

        /* NAVBAR */
        .navbar {
            background: rgba(255, 255, 255, 0.97) !important;
            backdrop-filter: blur(15px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            border-bottom: 2px solid rgba(139, 92, 246, 0.2);
            padding: 1rem 1.5rem !important;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .navbar span {
            font-size: 1rem;
            color: #1e293b;
            font-weight: 500;
        }

        .navbar strong {
            color: #7c3aed;
            font-weight: 700;
        }

        .navbar .btn-danger {
            background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
            border: none;
            border-radius: 10px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
        }

        .navbar .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
        }

        /* MAIN CONTENT */
        main {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(15px);
            border-radius: 25px;
            box-shadow: 
                0 10px 40px rgba(31, 38, 135, 0.2),
                inset 0 0 0 1px rgba(255, 255, 255, 0.6);
            margin: 1.5rem;
            padding: 2.5rem !important;
            border: 2px solid rgba(139, 92, 246, 0.2);
            animation: fadeInUp 0.6s ease-out;
            position: relative;
            min-height: calc(100vh - 140px);
        }

        /* Decorative corner elements */
        main::before,
        main::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 30px;
            border: 3px solid #fbbf24;
        }

        main::before {
            top: 15px;
            left: 15px;
            border-right: none;
            border-bottom: none;
        }

        main::after {
            bottom: 15px;
            right: 15px;
            border-left: none;
            border-top: none;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* CARDS */
        .card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
            position: relative;
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #1e3a8a, #7c3aed, #ec4899, #fbbf24);
            background-size: 200% 100%;
            animation: gradientSlide 3s ease infinite;
        }

        @keyframes gradientSlide {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 35px rgba(124, 58, 237, 0.25);
        }

        .card-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 100%);
            color: white;
            border-radius: 18px 18px 0 0 !important;
            border: none;
            font-weight: 600;
            padding: 1.2rem 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: cardShine 8s ease-in-out infinite;
        }

        @keyframes cardShine {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(-30%, -30%); }
        }

        .card-body {
            padding: 1.8rem;
        }

        /* BUTTONS */
        .btn-primary {
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 100%);
            border: none;
            border-radius: 12px;
            padding: 0.7rem 1.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(30, 58, 138, 0.4);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-primary:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(30, 58, 138, 0.6);
        }

        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #10b981 100%);
            border: none;
            border-radius: 12px;
            padding: 0.7rem 1.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        }

        .btn-success:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.5);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%);
            border: none;
            border-radius: 12px;
            padding: 0.7rem 1.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
            color: #1e293b;
        }

        .btn-warning:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
            color: #1e293b;
        }

        .btn-info {
            background: linear-gradient(135deg, #0ea5e9 0%, #06b6d4 100%);
            border: none;
            border-radius: 12px;
            padding: 0.7rem 1.8rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(14, 165, 233, 0.3);
        }

        .btn-info:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(14, 165, 233, 0.5);
        }

        .btn-sm {
            padding: 0.5rem 1.2rem !important;
            font-size: 0.9rem;
        }

        /* TABLES */
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.05);
        }

        .table thead {
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 100%);
            color: white;
        }

        .table thead th {
            border: none;
            font-weight: 600;
            padding: 1.2rem;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        }

        .table tbody tr:hover {
            background: linear-gradient(90deg, rgba(139, 92, 246, 0.05) 0%, rgba(236, 72, 153, 0.05) 100%);
            transform: scale(1.01);
            box-shadow: 0 2px 10px rgba(124, 58, 237, 0.1);
        }

        .table tbody td {
            padding: 1.2rem;
            vertical-align: middle;
        }

        .table tbody tr:last-child {
            border-bottom: none;
        }

        /* FORMS */
        .form-control, .form-select {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 0.8rem 1.2rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 4px rgba(124, 58, 237, 0.1);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.6rem;
            font-size: 0.95rem;
        }

        /* BADGES */
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge.bg-primary {
            background: linear-gradient(135deg, #1e3a8a, #7c3aed) !important;
        }

        .badge.bg-success {
            background: linear-gradient(135deg, #059669, #10b981) !important;
        }

        .badge.bg-warning {
            background: linear-gradient(135deg, #f59e0b, #fbbf24) !important;
            color: #1e293b !important;
        }

        .badge.bg-danger {
            background: linear-gradient(135deg, #dc2626, #ef4444) !important;
        }

        .badge.bg-info {
            background: linear-gradient(135deg, #0ea5e9, #06b6d4) !important;
        }

        /* ALERTS */
        .alert {
            border: none;
            border-radius: 15px;
            padding: 1.2rem 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border-left: 4px solid;
        }

        .alert-primary {
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.1), rgba(124, 58, 237, 0.1));
            border-left-color: #7c3aed;
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(5, 150, 105, 0.1), rgba(16, 185, 129, 0.1));
            border-left-color: #10b981;
        }

        .alert-warning {
            background: linear-gradient(135deg, rgba(245, 158, 11, 0.1), rgba(251, 191, 36, 0.1));
            border-left-color: #f59e0b;
        }

        .alert-danger {
            background: linear-gradient(135deg, rgba(220, 38, 38, 0.1), rgba(239, 68, 68, 0.1));
            border-left-color: #ef4444;
        }

        .alert-info {
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.1), rgba(6, 182, 212, 0.1));
            border-left-color: #0ea5e9;
        }

        /* PAGINATION */
        .pagination .page-link {
            border-radius: 10px;
            margin: 0 4px;
            border: 2px solid #e2e8f0;
            color: #7c3aed;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            font-weight: 500;
        }

        .pagination .page-link:hover {
            background: linear-gradient(135deg, #7c3aed 0%, #ec4899 100%);
            color: white;
            border-color: transparent;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 100%);
            border-color: transparent;
            box-shadow: 0 4px 15px rgba(124, 58, 237, 0.3);
        }

        /* SCROLLBAR */
        .sidebar::-webkit-scrollbar {
            width: 8px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(30, 41, 59, 0.5);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #7c3aed, #ec4899);
            border-radius: 10px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #6d28d9, #db2777);
        }

        /* Main content scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, #7c3aed, #ec4899);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, #6d28d9, #db2777);
        }

        /* MODAL ENHANCEMENTS */
        .modal-content {
            border-radius: 20px;
            border: none;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #7c3aed 100%);
            color: white;
            border-radius: 20px 20px 0 0;
            border: none;
            padding: 1.5rem;
        }

        .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            border-top: 2px solid rgba(139, 92, 246, 0.1);
            padding: 1.5rem;
        }

        /* DROPDOWN MENU */
        .dropdown-menu {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            padding: 0.5rem;
        }

        .dropdown-item {
            border-radius: 10px;
            padding: 0.7rem 1rem;
            transition: all 0.3s ease;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.1), rgba(236, 72, 153, 0.1));
            color: #7c3aed;
            transform: translateX(5px);
        }

        /* BREADCRUMB */
        .breadcrumb {
            background: transparent;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .breadcrumb-item + .breadcrumb-item::before {
            content: '›';
            color: #7c3aed;
            font-weight: bold;
        }

        .breadcrumb-item.active {
            color: #7c3aed;
            font-weight: 600;
        }

        /* Page title enhancement */
        h1, h2, h3, h4, h5, h6 {
            color: #1e293b;
            font-weight: 700;
        }

        /* Text selection */
        ::selection {
            background: rgba(124, 58, 237, 0.3);
            color: #1e293b;
        }

        ::-moz-selection {
            background: rgba(124, 58, 237, 0.3);
            color: #1e293b;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .sidebar {
                width: 250px;
                margin-left: -250px;
                position: fixed;
                height: 100vh;
                overflow-y: auto;
                z-index: 2000;
            }
            
            .sidebar.show {
                margin-left: 0;
            }
            
            main {
                margin: 1rem;
                padding: 1.8rem !important;
                border-radius: 20px;
            }
            
            .sidebar h5 {
                font-size: 1.3rem;
                padding: 1.2rem !important;
            }

            .navbar {
                padding: 0.75rem 1rem !important;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 220px;
                margin-left: -220px;
            }
            
            main {
                margin: 0.75rem;
                padding: 1.2rem !important;
                border-radius: 18px;
            }
            
            .sidebar a {
                padding: 12px 15px !important;
                font-size: 0.9rem;
            }
            
            .card-body {
                padding: 1.2rem;
            }

            .navbar span {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <!-- SIDEBAR -->
    <div class="sidebar">
        <h5 class="text-center border-bottom">Perpustakaan</h5>
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">📚 Buku</a>
        <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">👥 Anggota</a>
        <a href="{{ route('peminjaman.index') }}" class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">📖 Peminjaman</a>
        <a href="{{ route('pengembalian.index') }}" class="{{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">🔁 Pengembalian</a>
        <a href="{{ route('laporan') }}" class="{{ request()->routeIs('laporan') ? 'active' : '' }}">📋 Laporan</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-grow-1">
        <!-- NAVBAR -->
        <nav class="navbar navbar-light bg-white shadow-sm px-4 d-flex justify-content-between align-items-center">
            <span>Selamat Datang, <strong>{{ auth()->user()->name }}</strong></span>
            <form action="/logout" method="POST">
                @csrf
                <button class="btn btn-danger btn-sm">Logout</button>
            </form>
        </nav>

        <!-- MAIN CONTENT AREA -->
        <main class="p-4">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>