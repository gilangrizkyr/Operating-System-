<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran Bisnis - Usahain</title>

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
            padding: 40px 20px;
        }
        .register-card {
            border: none;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            color: #f8fafc;
            padding: 40px;
            width: 100%;
            max-width: 600px;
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
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-radius: 10px;
            padding: 12px 16px;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.08);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25);
        }
        .form-select option {
            background-color: #1e293b;
            color: #ffffff;
        }
        .btn-register {
            background: linear-gradient(to right, #0ea5e9, #0284c7);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: 600;
            color: #ffffff;
            transition: transform 0.15s ease;
        }
        .btn-register:hover {
            background: linear-gradient(to right, #38bdf8, #0ea5e9);
            transform: translateY(-1px);
        }
        .btn-register:active {
            transform: translateY(0);
        }
        .subtitle {
            color: #94a3b8;
            font-size: 0.95rem;
        }
        .login-link {
            color: #38bdf8;
            text-decoration: none;
            font-weight: 500;
        }
        .login-link:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="register-card">
    <div class="text-center mb-4">
        <h1 class="brand-text">Daftar Usahain</h1>
        <p class="subtitle">Registrasikan bisnis UMKM Anda untuk memulai digitalisasi bisnis pintar</p>
    </div>

    <!-- Validation Errors -->
    <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger bg-danger border-0 text-white alert-dismissible fade show" role="alert">
            <ul class="mb-0">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach; ?>
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form action="/register" method="POST">
        <?= csrf_field() ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="business_name" class="form-label">Nama Bisnis / Toko</label>
                <input type="text" class="form-control" id="business_name" name="business_name" placeholder="Contoh: Kopi Hits" required value="<?= old('business_name') ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="business_type" class="form-label">Tipe Industri</label>
                <select class="form-select" id="business_type" name="business_type" required>
                    <option value="" disabled selected>Pilih tipe bisnis</option>
                    <option value="coffee_shop" <?= old('business_type') === 'coffee_shop' ? 'selected' : '' ?>>Coffee Shop / Kafe</option>
                    <option value="restaurant" <?= old('business_type') === 'restaurant' ? 'selected' : '' ?>>Restoran / F&B</option>
                    <option value="retail" <?= old('business_type') === 'retail' ? 'selected' : '' ?>>Toko Kelontong / Retail</option>
                    <option value="laundry" <?= old('business_type') === 'laundry' ? 'selected' : '' ?>>Laundry</option>
                    <option value="bengkel" <?= old('business_type') === 'bengkel' ? 'selected' : '' ?>>Bengkel Kendaraan</option>
                    <option value="salon" <?= old('business_type') === 'salon' ? 'selected' : '' ?>>Salon Kecantikan</option>
                    <option value="barbershop" <?= old('business_type') === 'barbershop' ? 'selected' : '' ?>>Barbershop</option>
                    <option value="clinic" <?= old('business_type') === 'clinic' ? 'selected' : '' ?>>Klinik</option>
                    <option value="other" <?= old('business_type') === 'other' ? 'selected' : '' ?>>Lainnya</option>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="owner_name" class="form-label">Nama Lengkap Owner</label>
                <input type="text" class="form-control" id="owner_name" name="owner_name" placeholder="Nama lengkap Anda" required value="<?= old('owner_name') ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="owner_phone" class="form-label">Nomor WhatsApp Bisnis</label>
                <input type="text" class="form-control" id="owner_phone" name="owner_phone" placeholder="Contoh: 0812345678" required value="<?= old('owner_phone') ?>">
            </div>
        </div>

        <div class="hr-border border-top border-light opacity-10 my-3"></div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="username" class="form-label">Username Akun Owner</label>
                <input type="text" class="form-control" id="username" name="username" placeholder="Contoh: ownerkopi" required value="<?= old('username') ?>">
            </div>

            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="Contoh: owner@kopi.com" required value="<?= old('email') ?>">
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Kata Sandi (Min. 6 Karakter)</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Buat kata sandi akun Anda" required>
        </div>

        <button type="submit" class="btn btn-register w-100 mb-3">Daftarkan Sekarang</button>
        
        <div class="text-center mt-3">
            <span class="text-secondary">Sudah terdaftar?</span>
            <a href="/login" class="login-link ms-1">Masuk Aplikasi</a>
        </div>
    </form>
</div>

<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
