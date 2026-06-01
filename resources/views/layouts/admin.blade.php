<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin') - {{ config('app.name') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            min-width: 250px;
            background: #1a1a2e;
            display: flex;
            flex-direction: column;
            transition: margin-left .3s;
        }
        .sidebar .brand {
            padding: 1rem 1.25rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar .brand a {
            color: #fff;
            text-decoration: none;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,.65);
            padding: .65rem 1.25rem;
            font-size: .9rem;
            border-left: 3px solid transparent;
            transition: all .2s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(255,255,255,.08);
            border-left-color: #4f8cff;
        }
        .sidebar .nav-link i {
            width: 1.5rem;
            text-align: center;
        }
        .sidebar .user-section {
            margin-top: auto;
            padding: 1rem 1.25rem;
            border-top: 1px solid rgba(255,255,255,.1);
            color: rgba(255,255,255,.7);
            font-size: .85rem;
        }
        .sidebar .user-section .btn-logout {
            color: rgba(255,255,255,.5);
            text-decoration: none;
            font-size: .8rem;
        }
        .sidebar .user-section .btn-logout:hover {
            color: #fff;
        }
        .content-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .topbar {
            background: #fff;
            padding: .75rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .topbar .page-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
        }
        .topbar .topbar-actions {
            display: flex;
            align-items: center;
            gap: .75rem;
        }
        .content-body {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
        }
        .sidebar-toggle {
            background: none;
            border: none;
            font-size: 1.3rem;
            cursor: pointer;
            color: #333;
            padding: 0;
            margin-right: .75rem;
        }
        .sidebar-toggle:hover {
            color: #4f8cff;
        }
        @media (max-width: 767.98px) {
            .sidebar {
                margin-left: -250px;
                position: fixed;
                z-index: 1040;
                height: 100%;
            }
            .sidebar.show {
                margin-left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,.4);
                z-index: 1039;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>

    @stack('styles')
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<div class="wrapper">
    <nav class="sidebar" id="sidebar">
        <div class="brand">
            <a href="{{ route('admin.dashboard') }}">
                <i class="bi bi-shop me-2"></i>{{ config('app.name') }}
            </a>
        </div>

        <ul class="nav flex-column mt-2">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.productos.*') ? 'active' : '' }}"
                   href="{{ route('admin.productos.index') }}">
                    <i class="bi bi-box-seam"></i> Productos
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.categorias.*') ? 'active' : '' }}"
                   href="{{ route('admin.categorias.index') }}">
                    <i class="bi bi-tags"></i> Categorías
                </a>
            </li>
            @if(Auth::user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pedidos.*') ? 'active' : '' }}"
                       href="{{ route('admin.pedidos.index') }}">
                        <i class="bi bi-truck"></i> Pedidos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}"
                       href="{{ route('admin.banners.index') }}">
                        <i class="bi bi-images"></i> Banners
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}"
                       href="{{ route('admin.posts.index') }}">
                        <i class="bi bi-journal-text"></i> Blog
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}"
                       href="{{ route('admin.testimonials.index') }}">
                        <i class="bi bi-chat-quote"></i> Testimonios
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.coupons.*') ? 'active' : '' }}"
                       href="{{ route('admin.coupons.index') }}">
                        <i class="bi bi-ticket-perforated"></i> Cupones
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}"
                       href="{{ route('admin.settings.index') }}">
                        <i class="bi bi-gear"></i> Configuración
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.usuarios.*') ? 'active' : '' }}"
                       href="{{ route('admin.usuarios.index') }}">
                        <i class="bi bi-people"></i> Usuarios
                    </a>
                </li>
            @endif
        </ul>

        <div class="user-section">
            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-5 me-2"></i>
                <span>{{ Auth::user()->name ?? 'Usuario' }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ url('/') }}" class="btn-logout" target="_blank">
                    <i class="bi bi-box-arrow-up-right"></i> Ver tienda
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn-logout border-0 bg-transparent">
                        <i class="bi bi-box-arrow-right"></i> Salir
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="content-area">
        <div class="topbar">
            <div class="d-flex align-items-center">
                <button class="sidebar-toggle d-md-none" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h1 class="page-title">@yield('title', 'Dashboard')</h1>
            </div>
            <div class="topbar-actions">
                @yield('topbar-actions')
            </div>
        </div>

        <div class="content-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="bi bi-exclamation-triangle me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('sidebarOverlay').classList.toggle('show');
    }

    document.addEventListener('click', function(e) {
        const sidebar = document.getElementById('sidebar');
        const toggle = document.querySelector('.sidebar-toggle');
        if (window.innerWidth < 768 && !sidebar.contains(e.target) && !toggle?.contains(e.target)) {
            sidebar.classList.remove('show');
            document.getElementById('sidebarOverlay').classList.remove('show');
        }
    });
</script>

@stack('scripts')
</body>
</html>
