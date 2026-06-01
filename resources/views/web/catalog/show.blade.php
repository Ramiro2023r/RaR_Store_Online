@extends('layouts.app')

@section('title', $product->name . ' - ' . config('app.name'))
@section('meta_description', \Illuminate\Support\Str::limit($product->description, 155))
@section('og_title', $product->name)
@section('og_description', \Illuminate\Support\Str::limit($product->description, 155))
@if($product->images->first())
    @section('og_image', asset('storage/' . $product->images->first()->image))
@endif

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}">Catálogo</a></li>
            @if($product->category)
                <li class="breadcrumb-item">
                    <a href="{{ route('catalog.index', ['categoria' => $product->category->slug]) }}">
                        {{ $product->category->name }}
                    </a>
                </li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="position-relative zoom-container">
                <img id="mainImage"
                    src="{{ $product->images->first() ? asset('storage/' . $product->images->first()->image) : 'https://via.placeholder.com/600x600/f0f0f0/ccc?text=Sin+imagen' }}"
                    class="img-fluid rounded w-100" alt="{{ $product->name }}"
                    style="max-height:500px;object-fit:cover;cursor:zoom-in"
                    data-bs-toggle="modal" data-bs-target="#imageModal">

                @if($product->offer_price)
                    <span class="badge-offer" style="font-size:.85rem;padding:.35rem .8rem">OFERTA</span>
                @endif
            </div>

            @if($product->images->count() > 1)
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    @foreach($product->images as $image)
                        <img src="{{ asset('storage/' . $image->image) }}"
                            class="img-thumbnail thumb-img"
                            style="width:70px;height:70px;object-fit:cover;cursor:pointer"
                            onclick="changeImage('{{ asset('storage/' . $image->image) }}')">
                    @endforeach
                </div>
            @endif
        </div>

        <div class="col-lg-6">
            <h1 class="fw-bold h2 mb-2">{{ $product->name }}</h1>

            @if($product->category)
                <a href="{{ route('catalog.index', ['categoria' => $product->category->slug]) }}"
                   class="badge bg-primary bg-opacity-10 text-primary text-decoration-none mb-3 d-inline-block">
                    {{ $product->category->name }}
                </a>
            @endif

            <div class="mb-3">
                @if($product->offer_price)
                    <span class="price-old fs-4">S/ {{ number_format($product->price, 2) }}</span>
                    <span class="price-offer fs-2 ms-2">S/ {{ number_format($product->offer_price, 2) }}</span>
                @else
                    <span class="price-normal fs-2">S/ {{ number_format($product->price, 2) }}</span>
                @endif
            </div>

            <div class="mb-3">
                @if($product->stock > 0)
                    <span class="badge bg-success">
                        <i class="bi bi-check-circle me-1"></i> En stock ({{ $product->stock }} und.)
                    </span>
                @else
                    <span class="badge bg-danger">
                        <i class="bi bi-x-circle me-1"></i> Sin stock
                    </span>
                @endif
            </div>

            @if($product->description)
                <div class="mb-4">
                    <h6 class="fw-semibold">Descripción</h6>
                    <p class="text-muted">{{ $product->description }}</p>
                </div>
            @endif

            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="mb-3">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="input-group mb-2" style="max-width:140px">
                        <button type="button" class="btn btn-outline-secondary qty-min">-</button>
                        <input type="number" name="quantity" class="form-control text-center qty-val"
                            value="1" min="1" max="{{ $product->stock }}">
                        <button type="button" class="btn btn-outline-secondary qty-plus">+</button>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
                    </button>
                </form>
            @endif

            <div class="d-grid gap-2">
                    <a href="https://wa.me/{{ config('negocio.whatsapp') }}?text=Hola!%20Estoy%20interesado%20en:%0AProducto:%20{{ urlencode($product->name) }}%0APrecio:%20S/{{ number_format($product->offer_price ?? $product->price, 2) }}%0A{{ url()->current() }}"
                       class="btn btn-success btn-lg" target="_blank" rel="noopener"
                       onclick="trackWhatsapp({{ $product->id }})">
                       <i class="bi bi-whatsapp me-2"></i> Consultar por WhatsApp
                    </a>

                <button class="btn btn-outline-secondary" onclick="copyLink()">
                    <i class="bi bi-link-45deg me-1"></i> Copiar enlace
                </button>
            </div>
        </div>
    </div>

    @if($related->count() > 0)
        <section class="mt-5 pt-4 border-top">
            <h3 class="section-title">Productos Relacionados</h3>
            <div class="row g-3">
                @foreach($related as $rel)
                    <div class="col-6 col-md-3">
                        <div class="card card-product h-100 border-0">
                            <div class="position-relative">
                                <img src="{{ $rel->images->first() ? asset('storage/' . $rel->images->first()->image) : 'https://via.placeholder.com/300x300/f0f0f0/ccc?text=Sin+imagen' }}"
                                    class="card-img-top" alt="{{ $rel->name }}" style="height:180px">
                                @if($rel->offer_price)
                                    <span class="badge-offer">OFERTA</span>
                                @endif
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title small">{{ $rel->name }}</h6>
                                <div class="mt-auto">
                                    @if($rel->offer_price)
                                        <span class="price-old small">S/ {{ number_format($rel->price, 2) }}</span>
                                        <span class="price-offer ms-1">S/ {{ number_format($rel->offer_price, 2) }}</span>
                                    @else
                                        <span class="price-normal small">S/ {{ number_format($rel->price, 2) }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('catalog.show', $rel->slug) }}"
                                   class="btn btn-outline-primary btn-sm mt-2 w-100">Ver</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>

<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body p-0 text-center">
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3"
                    data-bs-dismiss="modal"></button>
                <img id="modalImage"
                    src="{{ $product->images->first() ? asset('storage/' . $product->images->first()->image) : 'https://via.placeholder.com/800x800' }}"
                    class="img-fluid rounded" style="max-height:80vh">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function changeImage(src) {
        document.getElementById('mainImage').src = src;
        document.getElementById('modalImage').src = src;
    }

    function copyLink() {
        navigator.clipboard.writeText(window.location.href).then(() => {
            alert('Enlace copiado al portapapeles');
        });
    }

    function trackWhatsapp(productId) {
        fetch('{{ route("api.whatsapp.click", ["producto" => "PLACEHOLDER"]) }}'.replace('PLACEHOLDER', productId), {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'}
        });
    }

    document.querySelectorAll('.qty-min').forEach(b => {
        b.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-val');
            let v = parseInt(input.value);
            if (v > 1) input.value = v - 1;
        });
    });
    document.querySelectorAll('.qty-plus').forEach(b => {
        b.addEventListener('click', function() {
            const input = this.parentElement.querySelector('.qty-val');
            let v = parseInt(input.value);
            let max = parseInt(input.getAttribute('max'));
            if (v < max) input.value = v + 1;
        });
    });
</script>
<style>
    .thumb-img {
        transition: opacity .2s, transform .2s;
    }
    .thumb-img:hover {
        opacity: .8;
        transform: scale(1.05);
    }
</style>
@endpush
