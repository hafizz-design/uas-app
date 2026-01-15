<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login | Sistem Perpustakaan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            position: relative;
            overflow: hidden;
        }

        .container {
            position: relative;
            z-index: 10;
        }

        /* Login Card */
        .login-card {
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(102, 126, 234, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
        }

        /* Left Side */
        .login-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-left .icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .login-left h2 {
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            letter-spacing: 0.5px;
            line-height: 1.2;
        }

        .login-left p {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            line-height: 1.6;
            opacity: 0.95;
            position: relative;
            z-index: 1;
        }

        .login-left small {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            z-index: 1;
        }

        /* Right Side */
        .login-right {
            background: rgba(255, 255, 255, 0.98);
            padding: 3rem 2.5rem;
            position: relative;
        }

        .login-right::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea 0%, #764ba2 50%, #f093fb 100%);
        }

        .login-right h4 {
            font-weight: 800;
            font-size: 2rem;
            margin-bottom: 2rem;
            color: #1e293b;
            text-align: center;
            position: relative;
        }

        .login-right h4::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #667eea, #764ba2);
            margin: 0.75rem auto 0;
            border-radius: 2px;
        }

        /* Form Elements */
        .form-label {
            color: #334155;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 0.6rem;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.85rem 1.2rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f8fafc;
            font-weight: 500;
        }

        .form-control:focus {
            border-color: #667eea;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #94a3b8;
            font-weight: 400;
        }

        /* Login Button */
        .btn-login {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 12px;
            padding: 0.9rem 1.5rem;
            font-weight: 700;
            font-size: 1rem;
            letter-spacing: 0.3px;
            color: white;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.35);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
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

        .btn-login:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-login:hover {
            box-shadow: 0 12px 30px rgba(102, 126, 234, 0.45);
            transform: translateY(-2px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        /* Alert */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 0.875rem 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            border-left: 4px solid;
            font-size: 0.9rem;
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
            border-left-color: #ef4444;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #059669;
            border-left-color: #10b981;
        }

        /* Footer Text */
        .text-muted {
            color: #94a3b8 !important;
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-card {
                margin: 1rem;
                border-radius: 20px;
            }

            .login-left {
                padding: 2.5rem 2rem;
            }

            .login-left h2 {
                font-size: 2rem;
            }

            .login-left .icon {
                font-size: 3rem;
            }

            .login-right {
                padding: 2.5rem 2rem;
            }

            .login-right h4 {
                font-size: 1.75rem;
            }

            .form-control {
                padding: 0.8rem 1rem;
            }
        }

        @media (max-width: 576px) {
            .login-left {
                padding: 2rem 1.5rem;
            }

            .login-right {
                padding: 2rem 1.5rem;
            }

            .login-right h4 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-9">
            <div class="card login-card shadow-lg">
                <div class="row g-0">

                    <!-- LEFT -->
                    <div class="col-md-5 d-none d-md-flex login-left">
                        <div>
                            <div class="icon">📚</div>
                            <h2>Perpustakaan</h2>
                            <p>
                                Sistem Informasi Manajemen Perpustakaan Digital
                            </p>
                            <small>Login khusus Admin / Petugas</small>
                        </div>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-md-7 login-right">
                        <h4>Login</h4>

                        <?php if(session('error')): ?>
                            <div class="alert alert-danger">
                                <?= session('error') ?>
                            </div>
                        <?php endif; ?>

                        <?php if(session('success')): ?>
                            <div class="alert alert-success">
                                <?= session('success') ?>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="/login">
                            <?php echo csrf_field(); ?>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input
                                    type="email"
                                    name="email"
                                    class="form-control"
                                    placeholder="admin@perpus.com"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="••••••••"
                                    required>
                            </div>

                            <button type="submit" class="btn btn-login w-100">
                                Login
                            </button>
                        </form>

                        <div class="text-center mt-4 text-muted">
                            <small>
                                © <?php echo date('Y'); ?> Sistem Perpustakaan
                            </small>
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>