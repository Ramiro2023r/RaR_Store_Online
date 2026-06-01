@extends('layouts.app')

@section('title', 'Carrito de Compras')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Carrito de Compras</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if(empty($cart))
        <div class="text-center py-5">
            <i class="bi bi-cart-x display-1 text-muted"></i>
            <h4 class="mt-3">Tu carrito está vacío</h4>
            <p class="text-muted">Agrega productos desde nuestro catálogo</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-primary">Ir al Catálogo</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach($cart as $id => $item)
                    @if(!isset($item['product'])) @continue @endif
                    @php $p = $item['product']; @endphp
                    <div class="card mb-3 border-0 shadow-sm cart-item" data-product-id="{{ $p->id }}">
                        <div class="card-body d-flex gap-3 align-items-center">
                            <img src="{{ $p->images->first() ? asset('storage/' . $p->images->first()->image) : 'https://via.placeholder.com/80x80/f0f0f0/ccc?text=N/A' }}"
                                width="80" height="80" class="rounded" style="object-fit:cover">
                            <div class="flex-grow-1">
                                <h6 class="mb-1">{{ $p->name }}</h6>
                                <div class="text-muted small">S/ {{ number_format($item['price'], 2) }} c/u</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-outline-secondary btn-sm qty-minus">-</button>
                                <input type="number" class="form-control form-control-sm text-center qty-input"
                                    value="{{ $item['quantity'] }}" min="1" max="{{ $p->stock }}"
                                    style="width:60px" readonly>
                                <button class="btn btn-outline-secondary btn-sm qty-plus">+</button>
                            </div>
                            <div class="text-end" style="min-width:80px">
                                <div class="fw-semibold">S/ {{ number_format($item['subtotal'], 2) }}</div>
                            </div>
                            <form action="{{ route('cart.remove', $p->id) }}" method="POST" class="m-0">
                                @csrf @method('DELETE')
                                <button class="btn btn-link text-danger p-0" title="Eliminar">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Resumen</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span class="fw-semibold">S/ {{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 text-muted small">
                            <span>IGV ({{ \App\Models\Setting::getValue('igv_rate', '18') }}%)</span>
                            <span>S/ {{ number_format($total * (\App\Models\Setting::getValue('igv_enabled') === 'true' ? ((float) \App\Models\Setting::getValue('igv_rate', '18')) / 100 : 0), 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold fs-5 text-primary">S/ {{ number_format($total * 1.18, 2) }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100">
                            Proceder al pago
                        </a>
                        <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                            Seguir comprando
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.qty-minus').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('.qty-input');
        let val = parseInt(input.value);
        if (val > 1) {
            input.value = val - 1;
            updateQty(this.closest('.cart-item'));
        }
    });
});
document.querySelectorAll('.qty-plus').forEach(btn => {
    btn.addEventListener('click', function() {
        const input = this.parentElement.querySelector('.qty-input');
        let val = parseInt(input.value);
        const max = parseInt(input.getAttribute('max'));
        if (val < max) {
            input.value = val + 1;
            updateQty(this.closest('.cart-item'));
        }
    });
});
function updateQty(item) {
    const id = item.dataset.productId;
    const qty = item.querySelector('.qty-input').value;
    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}'},
        body: JSON.stringify({product_id: id, quantity: qty})
    }).then(r => r.json()).then(() => location.reload());
}
</script>
@endpush
