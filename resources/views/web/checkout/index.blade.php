@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Checkout</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Datos de contacto</h5>
                        <div class="mb-3">
                            <label class="form-label">Nombre completo *</label>
                            <input type="text" name="customer_name" class="form-control @error('customer_name') is-invalid @enderror"
                                value="{{ old('customer_name') }}" required>
                            @error('customer_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Teléfono *</label>
                                <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                    value="{{ old('phone') }}" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}">
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Dirección de entrega</h5>
                        <div class="mb-3">
                            <label class="form-label">Dirección *</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" rows="2" required>{{ old('address') }}</textarea>
                            @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Notas (opcional)</label>
                            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                        </div>
                        <div>
                            <label class="form-label">Tipo de entrega *</label>
                            <div class="d-flex gap-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="delivery_type" value="delivery"
                                        {{ old('delivery_type', 'delivery') === 'delivery' ? 'checked' : '' }} id="delDelivery">
                                    <label class="form-check-label" for="delDelivery">Delivery</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="delivery_type" value="pickup"
                                        {{ old('delivery_type') === 'pickup' ? 'checked' : '' }} id="delPickup">
                                    <label class="form-check-label" for="delPickup">Recojo en tienda</label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="bi bi-check-circle me-1"></i> Confirmar pedido
                </button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Resumen del pedido</h5>
                    @foreach($items as $item)
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="small">
                                <div>{{ $item['product']->name }}</div>
                                <div class="text-muted">x{{ $item['quantity'] }}</div>
                            </div>
                            <span class="fw-semibold small">S/ {{ number_format($item['subtotal'], 2) }}</span>
                        </div>
                    @endforeach
                    <hr>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Subtotal</span>
                        <span>S/ {{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>IGV (18%)</span>
                        <span>S/ {{ number_format($igv, 2) }}</span>
                    </div>
                    @if($coupon)
                        <div class="d-flex justify-content-between mb-1 text-success">
                            <span>Cupón: {{ $coupon->code }}</span>
                            <span>- S/ {{ number_format($couponDiscount, 2) }}</span>
                        </div>
                    @endif
                    <hr>
                    <div class="d-flex justify-content-between">
                        <strong>Total</strong>
                        <strong class="fs-5 text-primary">S/ {{ number_format($total, 2) }}</strong>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3"> ¿Tienes un cupón?</h5>
                    @if($coupon)
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="text-success"><i class="bi bi-check-circle"></i> Cupón "{{ $coupon->code }}" aplicado</span>
                            <a href="{{ route('checkout.coupon.remove') }}" class="btn btn-sm btn-outline-danger">Eliminar</a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('checkout.coupon.apply') }}" class="input-group">
                            @csrf
                            <input type="text" name="code" class="form-control" placeholder="Ingresa tu cupón" required>
                            <button class="btn btn-outline-primary" type="submit">Aplicar</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
