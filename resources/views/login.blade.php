<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
        }
        .card {
            border-radius: 16px;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh">
    <div class="card shadow-lg p-4" style="width: 380px;">
        <h4 class="text-center fw-bold mb-4">Login Sistem</h4>

        <!-- LOGIN DUMMY -->
        <form action="/dashboard" method="get">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" class="form-control" placeholder="Masukkan username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" class="form-control" placeholder="Masukkan password" required>
            </div>

            <button class="btn btn-primary w-100 mt-2">
                Login
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="/" class="text-decoration-none small">← Kembali ke Beranda</a>
        </div>
    </div>
</div>

</body>
</html>
