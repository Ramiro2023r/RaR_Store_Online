@extends('layouts.app')

@section('title', config('app.name'))

@section('content')
<div class="bg-dark text-white text-center py-5">
    <div class="container">
        <h1 class="display-4 fw-bold">{{ config('app.name') }}</h1>
        <p class="lead">Bienvenido a tu tienda de confianza</p>
        <a href="{{ url('/catalogo') }}" class="btn btn-primary btn-lg mt-3">Ver Catálogo</a>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-box-seam display-4 text-primary"></i>
                <h5 class="mt-3">Productos de Calidad</h5>
                <p class="text-muted">Los mejores productos para ti, seleccionados con cuidado.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-whatsapp display-4 text-success"></i>
                <h5 class="mt-3">Compra por WhatsApp</h5>
                <p class="text-muted">Contáctanos directamente y recibe tu pedido.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center p-4">
                <i class="bi bi-truck display-4 text-info"></i>
                <h5 class="mt-3">Envío Rápido</h5>
                <p class="text-muted">Recibe tus productos en la puerta de tu casa.</p>
            </div>
        </div>
    </div>
</div>
@endsection
