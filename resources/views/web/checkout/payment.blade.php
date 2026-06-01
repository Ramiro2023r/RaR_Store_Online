@extends('layouts.app')

@section('title', 'Subir Comprobante')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Subir comprobante</h4>
                    <p class="text-muted mb-4">Pedido #{{ $order->id }} — Total: S/ {{ number_format($order->total, 2) }}</p>

                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    @if($order->payment)
                        <div class="alert alert-info">
                            Ya subiste un comprobante. Está pendiente de verificación.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('checkout.payment.store', $order) }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Método de pago</label>
                            <select name="method" class="form-select" required>
                                <option value="yape">Yape</option>
                                <option value="plin">Plin</option>
                                <option value="transferencia">Transferencia bancaria</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Captura del comprobante</label>
                            <input type="file" name="receipt_image" class="form-control" accept="image/*" required>
                            <div class="form-text">Sube una foto o captura del comprobante.</div>
                            @error('receipt_image') <div class="text-danger small">{{ $message }}</div> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Enviar comprobante</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
