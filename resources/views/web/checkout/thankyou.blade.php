@extends('layouts.app')

@section('title', 'Pedido Confirmado')

@section('content')
<div class="container py-5 text-center">
    <i class="bi bi-check-circle-fill text-success display-1"></i>
    <h1 class="fw-bold mt-3"> ¡Pedido confirmado!</h1>
    <p class="text-muted">Gracias por tu compra. Te contactaremos pronto para coordinar la entrega.</p>

    @if(isset($order))
        <div class="card border-0 shadow-sm mx-auto mt-4" style="max-width:500px">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Resumen del pedido</h5>
                <table class="table table-sm mb-0 text-start">
                    <tr><td class="text-muted">Pedido</td><td class="fw-semibold">#{{ $order->id }}</td></tr>
                    <tr><td class="text-muted">Total</td><td class="fw-semibold">S/ {{ number_format($order->total, 2) }}</td></tr>
                    <tr><td class="text-muted">Estado</td><td><span class="badge bg-warning">{{ ucfirst($order->status) }}</span></td></tr>
                    <tr><td class="text-muted">Entrega</td><td>{{ $order->delivery_type === 'delivery' ? 'Delivery' : 'Recojo en tienda' }}</td></tr>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <p class="mb-2"> ¿Pagaste con Yape o Plin?</p>
            <a href="{{ route('checkout.payment', $order) }}" class="btn btn-primary">
                Subir comprobante de pago
            </a>
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary">Seguir comprando</a>
        <a href="{{ route('contact.index') }}" class="btn btn-outline-secondary ms-2">Contacto</a>
    </div>
</div>
@endsection
