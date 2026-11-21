<!DOCTYPE html>
<html lang="id" data-bs-theme="light" data-lte-color-mode="off">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Sistem Informasi Klinik</title>

    {{-- Font & ikon --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    {{-- CSS AdminLTE (sudah termasuk Bootstrap) --}}
    <link rel="stylesheet" href="{{ asset('adminLte/css/adminlte.min.css') }}">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    {{-- ===== HEADER (bar atas) ===== --}}
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">

                {{-- Tampil kalau SUDAH login --}}
                @auth
                    <li class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                            <img src="{{ asset('adminLte/assets/img/user2-160x160.jpg') }}"
                                 class="rounded-circle shadow me-2"
                                 style="width: 2rem; height: 2rem"
                                 alt="Foto profil">
                            <span class="d-none d-md-inline">{{ Auth::user()->name }}</span>
                            {{-- BARU: role pengguna --}}
                            <span class="badge text-bg-secondary ms-2 d-none d-md-inline">
                                {{ Auth::user()->role_label }}
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <span class="dropdown-item-text">
                                    <strong>{{ Auth::user()->name }}</strong><br>
                                    <small class="text-muted">{{ Auth::user()->email }}</small><br>
                                    <small class="text-muted">Role: {{ Auth::user()->role_label }}</small>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth

                {{-- Tampil kalau BELUM login --}}
                @guest
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">Login</a>
                    </li>
                @endguest

            </ul>
        </div>
    </nav>

    {{-- ===== SIDEBAR (menu kiri) ===== --}}
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ url('/dashboard') }}" class="brand-link">
                <img src="{{ asset('adminLte/assets/img/AdminLTELogo.png') }}"
                     alt="Logo" class="brand-image opacity-75 shadow">
                <span class="brand-text fw-light">Sistem Informasi Klinik</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Main navigation">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" id="navigation">

                    @auth
                        {{-- Dashboard: semua role --}}
                        <li class="nav-item">
                            <a href="{{ url('/dashboard') }}"
                               class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>

                        {{-- Pasien: admin, petugas pendaftaran --}}
                        @if (Auth::user()->hasRole('admin', 'registration'))
                            <li class="nav-item">
                                <a href="{{ route('pasien.index') }}"
                                   class="nav-link {{ request()->is('pasien*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-people"></i>
                                    <p>Pasien</p>
                                </a>
                            </li>
                        @endif

                        {{-- Pendaftaran: admin, petugas pendaftaran, dokter --}}
                        @if (Auth::user()->hasRole('admin', 'registration', 'doctor'))
                            <li class="nav-item">
                                <a href="{{ route('pendaftaran.index') }}"
                                   class="nav-link {{ request()->is('pendaftaran*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-clipboard2-pulse"></i>
                                    <p>Pendaftaran</p>
                                </a>
                            </li>
                        @endif

                        {{-- Pemeriksaan: admin, dokter --}}
                        @if (Auth::user()->hasRole('admin', 'doctor'))
                            <li class="nav-item">
                                <a href="{{ route('pemeriksaan.index') }}"
                                   class="nav-link {{ request()->is('pemeriksaan*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-heart-pulse"></i>
                                    <p>Pemeriksaan</p>
                                </a>
                            </li>
                        @endif

                        {{-- Data master dan manajemen user: khusus admin --}}
                        @if (Auth::user()->hasRole('admin'))
                            <li class="nav-item">
                                <a href="{{ route('dokter.index') }}"
                                   class="nav-link {{ request()->is('dokter*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-person-badge"></i>
                                    <p>Dokter</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('poli.index') }}"
                                   class="nav-link {{ request()->is('poli*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-hospital"></i>
                                    <p>Poli</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('users.index') }}"
                                   class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                                    <i class="nav-icon bi bi-person-gear"></i>
                                    <p>Manajemen User</p>
                                </a>
                            </li>
                        @endif
                    @endauth

                </ul>
            </nav>
        </div>
    </aside>

    {{-- ===== ISI HALAMAN ===== --}}
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h1 class="mb-0 fs-3">@yield('title', 'Dashboard')</h1>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                @yield('content')
            </div>
        </div>
    </main>

    {{-- ===== FOOTER ===== --}}
    <footer class="app-footer">
        <strong>Copyright &copy; 2026 Sistem Informasi Klinik.</strong>
    </footer>
</div>

{{-- Script AdminLTE --}}
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
<script src="{{ asset('adminLte/js/adminlte.min.js') }}"></script>
</body>
</html>