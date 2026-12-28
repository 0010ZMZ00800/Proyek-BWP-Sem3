<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Rental PS</title>
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    {{-- ===== Navbar atas ===== --}}
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item mr-3">
                {{ auth()->user()->name }}
                <span class="badge badge-secondary">{{ auth()->user()->role }}</span>
            </li>
            <li class="nav-item">
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-sm btn-outline-secondary"><i class="fas fa-sign-out-alt"></i> Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    {{-- ===== Sidebar kiri ===== --}}
    <aside class="main-sidebar sidebar-dark-primary elevation-1">
        <a href="/" class="brand-link">
            <i class="fas fa-gamepad brand-image mt-1 ml-3"></i>
            <span class="brand-text">Rental PS</span>
        </a>
        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="/" class="nav-link {{ request()->is('/') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/sewa/create" class="nav-link {{ request()->is('sewa/create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-play-circle"></i><p>Mulai Sewa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/sewa" class="nav-link {{ request()->is('sewa*') && !request()->is('sewa/create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-receipt"></i><p>Daftar Sewa</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="/pelanggan" class="nav-link {{ request()->is('pelanggan*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i><p>Pelanggan</p>
                        </a>
                    </li>

                    {{-- Menu ini hanya muncul untuk admin --}}
                    @if (auth()->user()->role == 'admin')
                        <li class="nav-header">KHUSUS ADMIN</li>
                        <li class="nav-item">
                            <a href="/tipe-konsol" class="nav-link {{ request()->is('tipe-konsol*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-tags"></i><p>Tipe Konsol</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/konsol" class="nav-link {{ request()->is('konsol*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-gamepad"></i><p>Konsol</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/game" class="nav-link {{ request()->is('game*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-compact-disc"></i><p>Game</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/user" class="nav-link {{ request()->is('user*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-user-cog"></i><p>User</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/laporan" class="nav-link {{ request()->is('laporan*') ? 'active' : '' }}">
                                <i class="nav-icon fas fa-chart-line"></i><p>Laporan</p>
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
    </aside>

    {{-- ===== Isi halaman ===== --}}
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <h1 class="m-0">@yield('title')</h1>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid pb-3">

                {{-- SESSION FLASH: pesan dari ->with("success", "...") --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </section>
    </div>
</div>

<script src="{{ asset('adminlte/js/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/js/adminlte.min.js') }}"></script>
@yield('script')
</body>
</html>
