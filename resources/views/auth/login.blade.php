<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PinjamKampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100" style="background:#F8FAFC;">
<div class="card p-4 shadow-sm border-0" style="width:380px;">
    <h1 class="h4 fw-bold mb-1" style="color:#1E3A8A;">PinjamKampus</h1>
    <p class="small text-secondary mb-3">Masuk menggunakan email kampus (otomatis ke Dashboard User/Admin).</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label small">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label small">Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label small" for="remember">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary w-100" style="background:#1E3A8A;border-color:#1E3A8A;">Masuk</button>
    </form>
</div>
</body>
</html>
