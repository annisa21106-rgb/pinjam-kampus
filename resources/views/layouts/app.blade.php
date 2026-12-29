<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PinjamKampus' }} — Portal Peminjaman</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
            color: #0F172A;
        }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #FFFFFF;
            border-right: 1px solid #E2E8F0;
            position: sticky;
            top: 0;
            height: 100vh;
        }
        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #1E3A8A;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sidebar-label {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.06em;
            color: #64748B;
            text-transform: uppercase;
            padding: 0 12px;
            margin-bottom: 8px;
        }
        .nav-link-pk {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 12px;
            border-radius: 10px;
            color: #475569;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.15s;
        }
        .nav-link-pk:hover {
            background: #F1F5F9;
            color: #0F172A;
        }
        .nav-link-pk.active {
            background: #EFF6FF;
            color: #1E3A8A;
            font-weight: 600;
        }
        .topbar {
            background: #FFFFFF;
            border-bottom: 1px solid #E2E8F0;
            padding: 14px 28px;
        }
        .card-pk {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .btn-navy {
            background: #1E3A8A;
            border-color: #1E3A8A;
            color: #FFFFFF;
            border-radius: 10px;
            font-weight: 500;
        }
        .btn-navy:hover {
            background: #172E6E;
            border-color: #172E6E;
            color: #FFFFFF;
        }
        .sdg-box {
            background: #F1F5F9;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 12px;
            font-size: 11px;
            color: #475569;
        }
        .badge-soft-success { background: #ECFDF5; color: #059669; }
        .badge-soft-warning { background: #FFFBEB; color: #D97706; }
        .badge-soft-danger  { background: #FEF2F2; color: #DC2626; }
        .badge-soft-info    { background: #EFF6FF; color: #1E3A8A; }
    </style>
</head>
<body>
<div class="d-flex">
    {{-- Sidebar --}}
    <aside class="sidebar d-flex flex-column justify-content-between p-3">
        <div>
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none text-dark px-2 mb-4 mt-1">
                <span class="brand-icon"><i class="bi bi-box-seam"></i></span>
                <span class="fw-bold fs-6">PinjamKampus</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <div class="sidebar-label">Rekap</div>
                <nav class="d-flex flex-column gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link-pk {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.items.index') }}" class="nav-link-pk {{ request()->routeIs('admin.items.*') ? 'active' : '' }}">
                        <i class="bi bi-box"></i> Kelola Item
                    </a>
                    <a href="{{ route('admin.verifikasi.index') }}" class="nav-link-pk {{ request()->routeIs('admin.verifikasi.*') ? 'active' : '' }}">
                        <i class="bi bi-patch-check"></i> Verifikasi
                    </a>
                    <a href="{{ route('admin.laporan.index') }}" class="nav-link-pk {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                        <i class="bi bi-bar-chart"></i> Laporan Bulanan
                    </a>
                </nav>
            @else
                <div class="sidebar-label">Ruang Peminjam</div>
                <nav class="d-flex flex-column gap-1">
                    <a href="{{ route('user.dashboard') }}" class="nav-link-pk {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-house-door"></i> Dashboard
                    </a>
                    <a href="{{ route('katalog.index') }}" class="nav-link-pk {{ request()->routeIs('katalog.*') ? 'active' : '' }}">
                        <i class="bi bi-box"></i> Katalog
                    </a>
                    <a href="{{ route('peminjaman.index') }}" class="nav-link-pk {{ request()->routeIs('peminjaman.index') || request()->routeIs('peminjaman.create') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i> Pengajuan Saya
                    </a>
                    <a href="{{ route('peminjaman.index') }}" class="nav-link-pk {{ request()->routeIs('peminjaman.show') ? 'active' : '' }}">
                        <i class="bi bi-arrow-return-left"></i> Pengembalian
                    </a>
                </nav>
            @endif
        </div>

        <div class="d-flex flex-column gap-2">
            <div class="sdg-box">
                <div class="fw-semibold text-primary mb-1" style="font-size:10px;">
                    <i class="bi bi-leaf"></i> KAMPUS BERBAGI
                </div>
                <div>SDG 4 · Pendidikan Berkualitas</div>
                <div>SDG 12 · Konsumsi Bertanggung Jawab</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link-pk w-100 border-0 bg-transparent text-danger">
                    <i class="bi bi-box-arrow-left"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <div class="flex-grow-1 d-flex flex-column min-vh-100">
        <header class="topbar d-flex justify-content-between align-items-center">
            <div class="small text-secondary">
                PinjamKampus <span class="mx-1">/</span> <strong class="text-dark">{{ $title ?? 'Dashboard' }}</strong>
            </div>
            <div class="d-flex align-items-center gap-2 small fw-medium">
                <i class="bi bi-person-badge text-secondary"></i>
                <span>{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success border-0 rounded-3 shadow-sm mb-3">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-3">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
