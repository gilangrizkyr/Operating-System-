<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Akses Ditolak</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error-container {
            text-align: center;
            max-width: 500px;
            padding: 30px;
        }
        h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 6rem;
            font-weight: 800;
            color: #ef4444;
            margin-bottom: 0;
        }
        h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            color: #1e293b;
        }
        p {
            color: #64748b;
        }
    </style>
</head>
<body>
<div class="error-container">
    <h1>403</h1>
    <h2>Akses Ditolak!</h2>
    <p><?= esc($message ?? 'Anda tidak memiliki wewenang untuk mengakses halaman ini.') ?></p>
    <a href="/dashboard" class="btn btn-primary px-4 py-2 mt-3 rounded-pill">Kembali ke Dasbor</a>
</div>
</body>
</html>
