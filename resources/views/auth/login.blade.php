<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — PinjamKampus</title>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background:#F1F5F9; }
        .login-wrap { min-height: 100vh; display:flex; align-items:center; justify-content:center; padding: 24px; }
        .login-card { width:100%; max-width: 1080px; border-radius: 20px; overflow:hidden; box-shadow: 0 20px 50px rgba(15,23,42,.12); background:#fff; }
        .login-left { background:#1E3A8A; color:#fff; padding: 44px 44px 40px; display:flex; flex-direction:column; justify-content:space-between; min-height: 640px; }
        .brand-badge { width:40px; height:40px; border-radius:12px; background:rgba(255,255,255,.14); display:flex; align-items:center; justify-content:center; font-size:1.1rem; }
        .pill-top { display:inline-block; background:rgba(255,255,255,.14); color:#DBEAFE; font-size:11px; font-weight:600; letter-spacing:.4px; padding:6px 12px; border-radius:999px; }
        .hero-title { font-size: 40px; font-weight: 800; line-height:1.12; letter-spacing:-0.5px; margin: 18px 0 14px; }
        .hero-desc { color: rgba(255,255,255,.75); font-size: 14px; line-height:1.6; max-width: 340px; }
        .illus-box { background: rgba(255,255,255,.08); border-radius: 16px; height: 230px; display:flex; align-items:center; justify-content:center; margin: 28px 0; }
        .sdg-row { display:flex; gap:10px; }
        .sdg-badge { background: rgba(255,255,255,.1); border-radius:10px; padding:10px 12px; font-size:11px; color:#E0E7FF; display:flex; align-items:center; gap:8px; line-height:1.3; }
        .login-right { padding: 56px 64px; display:flex; flex-direction:column; justify-content:center; }
        .badge-akses { display:inline-block; background:#EFF6FF; color:#1E3A8A; font-size:11px; font-weight:700; letter-spacing:.4px; padding:6px 12px; border-radius:999px; margin-bottom:12px; }
        .login-title { font-size: 30px; font-weight: 800; letter-spacing:-0.4px; color:#0F172A; margin-bottom:6px; }
        .login-sub { color:#64748B; font-size:13.5px; margin-bottom:28px; }
        .form-label { font-size:13px; font-weight:600; color:#0F172A; }
        .input-group-text { background:#fff; border-right:0; color:#64748B; }
        .form-control { border-left:0; padding: 11px 12px; font-size:14px; }
        .form-control:focus { box-shadow:none; border-color:#1E3A8A; }
        .btn-masuk { background:#1E3A8A; border-color:#1E3A8A; font-weight:600; padding: 11px; border-radius:10px; font-size:14px; }
        .btn-masuk:hover { background:#172F6E; border-color:#172F6E; }
        .demo-box { background:#F1F5F9; border-radius:12px; padding: 14px 16px; margin-top: 18px; font-size:12.5px; }
        .demo-box strong { display:block; font-size:13px; margin-bottom:4px; color:#0F172A; }
        .demo-box span { color:#64748B; line-height:1.5; }
        .daftar-link { color:#1E3A8A; font-weight:600; text-decoration:none; }
        .modal-content { border-radius: 18px !important; }
        .modal .form-control { border: 1px solid #E2E8F0; border-radius: 10px; }
        @media (max-width: 991px) { .login-left { display:none; } .login-right { padding: 36px 28px; } }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="row g-0">

            <!-- KIRI -->
            <div class="col-lg-5 login-left">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-4">
                        <div class="brand-badge"><i class="bi bi-box-seam"></i></div>
                        <span class="fw-bold" style="font-size:18px;">PinjamKampus</span>
                    </div>

                    <span class="pill-top">PORTAL PEMINJAMAN KAMPUS</span>

                    <h1 class="hero-title">Pinjam bersama.<br>Belajar lebih jauh.</h1>
                    <p class="hero-desc">Akses peralatan untuk belajar, berkarya, dan berbagi. Satu portal untuk peminjaman aset kampus.</p>

                    <div class="illus-box">
                        <i class="bi bi-box2-heart" style="font-size: 5.5rem; opacity:.9;"></i>
                    </div>
                </div>

                <div class="sdg-row">
                    <div class="sdg-badge"><i class="bi bi-book"></i><span>SDG 4 ·<br>Pendidikan Berkualitas</span></div>
                    <div class="sdg-badge"><i class="bi bi-recycle"></i><span>SDG 12 · Konsumsi<br>Bertanggung Jawab</span></div>
                </div>
            </div>

            <!-- KANAN -->
            <div class="col-lg-7 login-right">
                <div>
                    <span class="badge-akses">AKSES KAMPUS</span>
                    <h2 class="login-title">Masuk ke akun</h2>
                    <p class="login-sub">Gunakan email kampus untuk melanjutkan.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.submit') }}" autocomplete="off">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@kampus.ac.id" autocomplete="off" required autofocus>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" autocomplete="new-password" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-masuk w-100 text-white">
                            <i class="bi bi-arrow-right me-1"></i> Masuk
                        </button>
                    </form>

                    <div class="demo-box">
                        <strong>Coba dengan akun demo</strong>
                        <span>Klik kolom Email untuk memilih alamat. Akses ditentukan otomatis saat masuk.</span>
                    </div>

                    <p class="text-center mt-3 mb-0" style="font-size:13px; color:#64748B;">
                        Belum memiliki akun?
                        <a href="#" class="daftar-link" data-bs-toggle="modal" data-bs-target="#registerModal">Daftar</a>
                    </p>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- MODAL DAFTAR AKUN -->
<div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0" style="box-shadow:0 20px 60px rgba(15,23,42,.2);">
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <span class="badge rounded-pill" style="background:#EFF6FF;color:#1E3A8A;font-size:11px;font-weight:700;padding:6px 12px;">
                        PINJAMKAMPUS
                    </span>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <h4 class="fw-bold mt-2 mb-1" style="font-size:22px;">Daftar akun</h4>
                <p class="text-secondary small mb-4">Gunakan akun kampus untuk mulai meminjam peralatan.</p>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
                @endif

                <form action="{{ route('register.store') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama lengkap" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Email kampus</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@kampus.ac.id" autocomplete="off" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" autocomplete="new-password" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4" style="background:#1E3A8A;border-color:#1E3A8A;">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS CDN -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
