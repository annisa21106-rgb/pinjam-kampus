<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PinjamKampus' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background:#F8FAFC;color:#0F172A;">
<div class="d-flex min-vh-100">
    <aside class="bg-white border-end p-3 d-flex flex-column justify-content-between" style="width:240px;">
        <div>
            <div class="fw-bold fs-5 mb-3" style="color:#1E3A8A;">PinjamKampus</div>
            <nav class="nav flex-column gap-1">
                @if (auth()->user()->role === 'admin')
                    <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('admin.items.index') }}">Kelola Item</a>
                    <a class="nav-link" href="{{ route('admin.verifikasi.index') }}">Verifikasi</a>
                    <a class="nav-link" href="{{ route('admin.laporan.index') }}">Laporan Bulanan</a>
                @else
                    <a class="nav-link" href="{{ route('user.dashboard') }}">Dashboard</a>
                    <a class="nav-link" href="{{ route('katalog.index') }}">Katalog</a>
                    <a class="nav-link" href="{{ route('peminjaman.index') }}">Pengajuan Saya</a>
                @endif
            </nav>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-sm btn-outline-secondary w-100">Keluar</button>
        </form>
    </aside>

    <main class="flex-grow-1 p-4">
        <div class="d-flex align-items-center gap-2 mb-4">
            @php
                $fallback = auth()->user()->role === 'admin'
                    ? route('admin.dashboard')
                    : route('user.dashboard');
            @endphp
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : $fallback }}" class="btn btn-sm btn-outline-secondary">
                Kembali
            </a>
            <h1 class="h4 mb-0 fw-bold">{{ $title ?? 'PinjamKampus' }}</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</div>
</body>
</html>
