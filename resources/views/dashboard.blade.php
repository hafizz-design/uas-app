<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<body>

<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand">Sistem Perpustakaan</span>

    <form action="/logout" method="POST">
        @csrf
        <button class="btn btn-danger btn-sm">Logout</button>
    </form>
</nav>

<div class="container mt-4">
    <h4>Selamat Datang, {{ auth()->user()->name }}</h4>
    <p>Anda berhasil login ke sistem perpustakaan.</p>
</div>

</body>
</html>
