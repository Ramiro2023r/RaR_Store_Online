@extends('layouts.admin')

@section('title', "Pedido #$order->id")

@section('topbar-actions')
    <a href="{{ route('admin.pedidos.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
@endsection

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Productos</h5>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cant.</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->details as $d)
                            <tr>
                                <td>{{ $d->product->name ?? '—' }}</td>
                                <td>S/ {{ number_format($d->price, 2) }}</td>
                                <td>{{ $d->quantity }}</td>
                                <td>S/ {{ number_format($d->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light">
                        <tr><td colspan="3" class="text-end">Subtotal</td><td>S/ {{ number_format($order->subtotal, 2) }}</td></tr>
                        <tr><td colspan="3" class="text-end">IGV (18%)</td><td>S/ {{ number_format($order->igv, 2) }}</td></tr>
                        @if($order->coupon_discount > 0)
                            <tr><td colspan="3" class="text-end text-success">Descuento</td><td>- S/ {{ number_format($order->coupon_discount, 2) }}</td></tr>
                        @endif
                        <tr><td colspan="3" class="text-end fw-bold">Total</td><td class="fw-bold">S/ {{ number_format($order->total, 2) }}</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Cambiar estado</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.pedidos.status', $order) }}" class="row g-2">
                    @csrf
                    <div class="col-auto">
                        <select name="status" class="form-select">
                            <option value="pendiente" {{ $order->status === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                            <option value="confirmado" {{ $order->status === 'confirmado' ? 'selected' : '' }}>Confirmado</option>
                            <option value="preparando" {{ $order->status === 'preparando' ? 'selected' : '' }}>Preparando</option>
                            <option value="enviado" {{ $order->status === 'enviado' ? 'selected' : '' }}>Enviado</option>
                            <option value="entregado" {{ $order->status === 'entregado' ? 'selected' : '' }}>Entregado</option>
                            <option value="cancelado" {{ $order->status === 'cancelado' ? 'selected' : '' }}>Cancelado</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Datos del cliente</h5>
            </div>
            <div class="card-body small">
                <p class="mb-1"><strong>Nombre:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Teléfono:</strong>
                    <a href="https://wa.me/{{ $order->phone }}" target="_blank">{{ $order->phone }}</a>
                </p>
                @if($order->email)
                    <p class="mb-1"><strong>Email:</strong> {{ $order->email }}</p>
                @endif
                <p class="mb-1"><strong>Dirección:</strong> {{ $order->address }}</p>
                @if($order->notes)
                    <p class="mb-1"><strong>Notas:</strong> {{ $order->notes }}</p>
                @endif
                <p class="mb-0"><strong>Entrega:</strong> {{ $order->delivery_type === 'delivery' ? 'Delivery' : 'Recojo en tienda' }}</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Pago</h5>
            </div>
            <div class="card-body small">
                @if($order->payment)
                    <p class="mb-1"><strong>Método:</strong> {{ ucfirst($order->payment->method) }}</p>
                    <p class="mb-1">
                        <strong>Estado:</strong>
                        <span class="badge bg-{{ $order->payment->verified ? 'success' : 'warning' }}">
                            {{ $order->payment->verified ? 'Verificado' : 'Pendiente' }}
                        </span>
                    </p>
                    @if($order->payment->receipt_image)
                        <a href="{{ asset('storage/' . $order->payment->receipt_image) }}" target="_blank"
                           class="btn btn-sm btn-outline-primary mt-2">
                            <i class="bi bi-eye"></i> Ver comprobante
                        </a>
                    @endif
                    @if(!$order->payment->verified)
                        <form method="POST" action="{{ route('admin.pedidos.pago.verificar', $order) }}" class="mt-2">
                            @csrf
                            <button class="btn btn-sm btn-success">
                                <i class="bi bi-check-circle"></i> Verificar pago
                            </button>
                        </form>
                    @endif
                @else
                    <p class="text-muted mb-0">Sin comprobante de pago</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
