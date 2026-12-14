<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Northernmost Disaster</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: #07080b url('/images/BG.jpg') center/cover fixed no-repeat;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #f1f5f9;
        }
        .font-futuristic { font-family: 'Orbitron', sans-serif; letter-spacing: 0.05em; }
        .text-ember { background: linear-gradient(135deg, #ff6b1a, #ffb347); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card-futuristic {
            background: linear-gradient(160deg, rgba(19, 22, 29, 0.92), rgba(10, 12, 16, 0.96));
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 107, 26, 0.35);
            border-radius: 16px;
            box-shadow: 0 0 36px rgba(255, 107, 26, 0.16);
        }
        .form-control { background-color: #12151c !important; border-color: #334155 !important; color: #f8fafc !important; }
        .form-control:focus { border-color: #ff9f43 !important; box-shadow: 0 0 0 0.2rem rgba(255, 107, 26, 0.25) !important; }
        .btn-ember { background: linear-gradient(135deg, #ff6b1a, #ff9f43); color: #090a0d; border: none; font-weight: 700; box-shadow: 0 0 18px rgba(255, 107, 26, 0.4); }
        .btn-ember:hover { color: #090a0d; box-shadow: 0 0 26px rgba(255, 159, 67, 0.65); }
    </style>
</head>
<body class="d-flex align-items-center vh-100">
<div class="container" style="max-width: 420px;">
    <div class="card-futuristic p-4">
        <div class="text-center mb-3">
            <span class="font-futuristic text-ember fw-bold small d-block">NORTHERNMOST DISASTER</span>
            <h4 class="fw-bold mt-1" style="font-family: 'Space Grotesk', sans-serif;">Daftar Akun Pelapor</h4>
        </div>
        @if($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="/register">
            @csrf
            <div class="mb-2">
                <label class="form-label small text-secondary">Nama Lengkap</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label small text-secondary">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label small text-secondary">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label small text-secondary">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-ember w-100 py-2 rounded-pill">Daftar Sekarang</button>
        </form>
        <p class="mt-3 text-center small text-secondary mb-1">Sudah punya akun? <a href="/login" class="text-warning text-decoration-none fw-semibold">Login</a></p>
        <p class="text-center small mb-0"><a href="/" class="text-secondary text-decoration-none">← Kembali ke Beranda</a></p>
    </div>
</div>
</body>
</html>