<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Usahain</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            border: none;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            color: #f8fafc;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.3), 0 10px 10px -5px rgba(0,0,0,0.2);
        }
        .brand-text {
            font-family: 'Outfit', sans-serif;
            font-size: 2.2rem;
            font-weight: 800;
            background: linear-gradient(to right, #38bdf8, #0ea5e9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .form-control {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-radius: 10px;
            padding: 12px 16px;
        }
        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25);
        }
        .btn-login {
            background: linear-gradient(to right, #0ea5e9, #0284c7);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: #ffffff;
            transition: transform 0.15s ease;
        }
        .btn-login:hover {
            background: linear-gradient(to right, #38bdf8, #0ea5e9);
            transform: translateY(-1px);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .login-subtitle {
            color: #94a3b8;
            font-size: 0.95rem;
        }
        .register-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 500;
        }
        .register-link:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h1 class="brand-text">Usahain</h1>
        <p class="login-subtitle">Operating System untuk UMKM Indonesia</p>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success bg-success border-0 text-white alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger bg-danger border-0 text-white alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="/login" method="POST">
        <?= csrf_field() ?>
        
        <div class="mb-3">
            <label for="login" class="form-label">Username atau Email</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 border-light text-secondary"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control border-start-0" id="login" name="login" placeholder="Masukkan username/email" required value="<?= old('login') ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Kata Sandi</label>
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 border-light text-secondary"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control border-start-0" id="password" name="password" placeholder="Masukkan kata sandi" required>
            </div>
        </div>

        <button type="submit" class="btn btn-login w-100 mb-3">Masuk Sekarang</button>
        
        <div class="text-center mt-3">
            <span class="text-secondary">Belum mendaftarkan bisnis Anda?</span>
            <a href="/register" class="register-link ms-1">Daftar Gratis</a>
        </div>
    </form>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
