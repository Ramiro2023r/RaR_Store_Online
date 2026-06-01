<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <meta name="description" content="@yield('meta_description', config('negocio.seo.descripcion'))">
    <meta name="keywords" content="@yield('meta_keywords', config('negocio.seo.keywords'))">

    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', config('negocio.seo.descripcion'))">
    <meta property="og:image" content="@yield('og_image', asset('storage/' . config('negocio.seo.logo')))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/web.css') }}">

    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ url('/') }}">
                <i class="bi bi-shop me-1"></i> {{ config('app.name') }}
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                           href="{{ route('home') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('catalog.*') ? 'active' : '' }}"
                           href="{{ route('catalog.index') }}">Catálogo</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blog.*') ? 'active' : '' }}"
                           href="{{ route('blog.index') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }}"
                           href="{{ route('contact.index') }}">Contacto</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="btn btn-sm position-relative me-2" title="Carrito">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-primary d-none" style="font-size:.65rem">
                            0
                        </span>
                    </a>
                    <form class="d-flex position-relative" role="search" method="GET" action="{{ route('catalog.index') }}">
                    <input class="form-control form-control-sm rounded-pill ps-3 pe-5"
                        type="search" name="buscar" id="searchInput"
                        placeholder="Buscar productos..." autocomplete="off"
                        value="{{ request('buscar') }}">
                    <button class="btn btn-sm position-absolute end-0 top-50 translate-middle-y border-0 bg-transparent text-muted me-1" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                    <div id="searchResults" class="dropdown-menu w-100 mt-1 p-0 shadow-sm d-none"></div>
                </form>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-dark text-light pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-shop text-primary me-1"></i> {{ config('app.name') }}
                    </h5>
                    <p class="text-muted small">{{ config('negocio.seo.descripcion') }}</p>
                    <div class="d-flex gap-3 fs-5">
                        <a href="{{ config('negocio.redes.facebook') }}" class="text-light" target="_blank" title="Facebook">
                            <i class="bi bi-facebook"></i>
                        </a>
                        <a href="{{ config('negocio.redes.instagram') }}" class="text-light" target="_blank" title="Instagram">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="{{ config('negocio.redes.tiktok') }}" class="text-light" target="_blank" title="TikTok">
                            <i class="bi bi-tiktok"></i>
                        </a>
                        <a href="{{ config('negocio.redes.youtube') }}" class="text-light" target="_blank" title="YouTube">
                            <i class="bi bi-youtube"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h6 class="fw-bold mb-3">Enlaces</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-light text-decoration-none">Inicio</a></li>
                        <li class="mb-2"><a href="{{ route('catalog.index') }}" class="text-light text-decoration-none">Catálogo</a></li>
                        <li class="mb-2"><a href="{{ route('blog.index') }}" class="text-light text-decoration-none">Blog</a></li>
                        <li class="mb-2"><a href="{{ route('contact.index') }}" class="text-light text-decoration-none">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Contacto</h6>
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <i class="bi bi-whatsapp text-success me-1"></i>
                            <a href="https://wa.me/{{ config('negocio.whatsapp') }}" class="text-light text-decoration-none" target="_blank">
                                {{ config('negocio.whatsapp') }}
                            </a>
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-envelope me-1"></i>
                            {{ config('negocio.email') }}
                        </li>
                        <li class="mb-2">
                            <i class="bi bi-geo-alt me-1"></i>
                            {{ config('negocio.direccion') }}
                        </li>
                        <li>
                            <i class="bi bi-clock me-1"></i>
                            {{ config('negocio.horario') }}
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="fw-bold mb-3">Horario</h6>
                    <p class="small text-muted mb-0">{{ config('negocio.horario') }}</p>
                    <p class="small text-muted mt-2 mb-0">Domingo: Cerrado</p>
                </div>
            </div>
            <hr class="my-4 border-secondary">
            <div class="text-center text-muted small">
                &copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    <a href="https://wa.me/{{ config('negocio.whatsapp') }}?text=Hola!%20Estoy%20interesado%20en%20sus%20productos"
       class="whatsapp-float" target="_blank" rel="noopener"
       aria-label="Contactar por WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <script>
    function updateCartCount() {
        fetch('/api/carrito/contar')
            .then(r => r.json())
            .then(data => {
                const badge = document.getElementById('cartCount');
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.classList.remove('d-none');
                } else {
                    badge.classList.add('d-none');
                }
            });
    }
    updateCartCount();

    <script>
    let searchTimeout;

    document.getElementById('searchInput')?.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const q = this.value.trim();

        if (q.length < 2) {
            document.getElementById('searchResults').classList.add('d-none');
            return;
        }

        searchTimeout = setTimeout(() => {
            fetch(`/api/buscar?q=${encodeURIComponent(q)}`)
                .then(r => r.json())
                .then(data => {
                    const container = document.getElementById('searchResults');
                    container.innerHTML = '';

                    if (data.length === 0) {
                        container.innerHTML = '<div class="dropdown-item text-muted small">Sin resultados</div>';
                    } else {
                        data.forEach(p => {
                            const item = document.createElement('a');
                            item.href = `/producto/${p.slug}`;
                            item.className = 'dropdown-item d-flex align-items-center gap-2 py-2';
                            item.innerHTML = `
                                ${p.image ? `<img src="${p.image}" width="35" height="35" style="object-fit:cover;border-radius:4px">` : '<div class="bg-light" style="width:35px;height:35px;border-radius:4px"></div>'}
                                <div class="small">
                                    <div class="fw-semibold">${p.name}</div>
                                    <div class="text-muted">S/ ${p.price.toFixed(2)}</div>
                                </div>
                            `;
                            container.appendChild(item);
                        });
                    }
                    container.classList.remove('d-none');
                });
        }, 300);
    });

    document.addEventListener('click', function(e) {
        const container = document.getElementById('searchResults');
        if (!e.target.closest('.d-flex.position-relative')) {
            container.classList.add('d-none');
        }
    });
    </script>

    @stack('scripts')
</body>
</html>
