@extends('layouts.app')

@section('title', 'Contacto')
@section('meta_description', 'Contáctanos para más información sobre nuestros productos y servicios.')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Contacto</li>
        </ol>
    </nav>

    <h1 class="fw-bold mb-4">Contáctanos</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-4">
                        <i class="bi bi-info-circle text-primary me-1"></i> Información de Contacto
                    </h5>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-whatsapp fs-5 text-success"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">WhatsApp</h6>
                            <a href="https://wa.me/{{ config('negocio.whatsapp') }}"
                               class="text-decoration-none" target="_blank">
                                {{ config('negocio.whatsapp') }}
                            </a>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-envelope fs-5 text-primary"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Email</h6>
                            <p class="mb-0 text-muted">{{ config('negocio.email') }}</p>
                        </div>
                    </div>

                    <div class="d-flex mb-3">
                        <div class="me-3">
                            <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-geo-alt fs-5 text-info"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Dirección</h6>
                            <p class="mb-0 text-muted">{{ config('negocio.direccion') }}</p>
                        </div>
                    </div>

                    <div class="d-flex">
                        <div class="me-3">
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-clock fs-5 text-warning"></i>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-1">Horario de Atención</h6>
                            <p class="mb-0 text-muted">{{ config('negocio.horario') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-semibold mb-4">
                        <i class="bi bi-chat-dots text-primary me-1"></i> Envíanos un mensaje
                    </h5>

                    <form method="POST" action="{{ route('contact.send') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre *</label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono *</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Correo electrónico *</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Mensaje *</label>
                                <textarea name="message" class="form-control @error('message') is-invalid @enderror"
                                    rows="5" required>{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary px-4">
                                    <i class="bi bi-send me-1"></i> Enviar mensaje
                                </button>
                                <a href="https://wa.me/{{ config('negocio.whatsapp') }}?text=Hola!%20Quiero%20más%20información%20sobre%20sus%20productos."
                                   class="btn btn-success px-4" target="_blank" rel="noopener">
                                    <i class="bi bi-whatsapp me-1"></i> WhatsApp
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h5 class="fw-semibold mb-3">
                    <i class="bi bi-globe2 text-primary me-1"></i> Síguenos en Redes
                </h5>
                <div class="d-flex gap-3">
                    <a href="{{ config('negocio.redes.facebook') }}" class="btn btn-outline-primary" target="_blank">
                        <i class="bi bi-facebook me-1"></i> Facebook
                    </a>
                    <a href="{{ config('negocio.redes.instagram') }}" class="btn btn-outline-danger" target="_blank">
                        <i class="bi bi-instagram me-1"></i> Instagram
                    </a>
                    <a href="{{ config('negocio.redes.tiktok') }}" class="btn btn-outline-dark" target="_blank">
                        <i class="bi bi-tiktok me-1"></i> TikTok
                    </a>
                    <a href="{{ config('negocio.redes.youtube') }}" class="btn btn-outline-danger" target="_blank">
                        <i class="bi bi-youtube me-1"></i> YouTube
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
