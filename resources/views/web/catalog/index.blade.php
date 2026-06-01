@extends('layouts.app')

@section('title', $currentCategory ? $currentCategory->name . ' - Catálogo' : 'Catálogo')
@section('meta_description', 'Explora nuestro catálogo de productos' . ($currentCategory ? ' en ' . $currentCategory->name : ''))

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item active" aria-current="page">
                {{ $currentCategory ? $currentCategory->name : 'Catálogo' }}
            </li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-3 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-semibold">
                    <i class="bi bi-tags me-1"></i> Categorías
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('catalog.index') }}"
                       class="list-group-item list-group-item-action d-flex justify-content-between align-items-center
                              {{ !$currentCategory ? 'active' : '' }}">
                        Todos los productos
                        <span class="badge bg-secondary rounded-pill">{{ App\Models\Product::active()->count() }}</span>
                    </a>
                    @foreach($categories as $cat)
                        <a href="{{ route('catalog.index', ['categoria' => $cat->slug]) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center
                                  {{ $currentCategory && $currentCategory->id === $cat->id ? 'active' : '' }}">
                            {{ $cat->name }}
                            <span class="badge bg-secondary rounded-pill">{{ $cat->products_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="d-lg-none mt-3">
                <select class="form-select" onchange="if(this.value) window.location=this.value">
                    <option value="{{ route('catalog.index') }}" {{ !$currentCategory ? 'selected' : '' }}>
                        Todos los productos
                    </option>
                    @foreach($categories as $cat)
                        <option value="{{ route('catalog.index', ['categoria' => $cat->slug]) }}"
                            {{ $currentCategory && $currentCategory->id === $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }} ({{ $cat->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <p class="text-muted mb-0 small">
                    {{ $products->total() }} producto{{ $products->total() !== 1 ? 's' : '' }} encontrado{{ $products->total() !== 1 ? 's' : '' }}
                    @if(request('buscar'))
                        para "{{ request('buscar') }}"
                    @endif
                </p>
            </div>

            @if($products->count() > 0)
                <div class="row g-3">
                    @foreach($products as $product)
                        <div class="col-6 col-md-4">
                            <div class="card card-product h-100 border-0">
                                <div class="position-relative">
                                    <img src="{{ $product->images->first() ? asset('storage/' . $product->images->first()->image) : 'https://via.placeholder.com/300x300/f0f0f0/ccc?text=Sin+imagen' }}"
                                        class="card-img-top" alt="{{ $product->name }}">
                                    @if($product->offer_price)
                                        <span class="badge-offer">OFERTA</span>
                                    @endif
                                    @if($product->featured)
                                        <span class="badge-featured">DESTACADO</span>
                                    @endif
                                    @if($product->stock === 0)
                                        <div class="position-absolute bottom-0 start-0 end-0 bg-danger bg-opacity-75 text-white text-center py-1 small fw-semibold">
                                            Sin stock
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h6 class="card-title">{{ $product->name }}</h6>
                                    <div class="mt-auto">
                                        @if($product->offer_price)
                                            <span class="price-old">S/ {{ number_format($product->price, 2) }}</span>
                                            <span class="price-offer ms-1">S/ {{ number_format($product->offer_price, 2) }}</span>
                                        @else
                                            <span class="price-normal">S/ {{ number_format($product->price, 2) }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('catalog.show', $product->slug) }}"
                                       class="btn btn-outline-primary btn-sm mt-2 w-100">
                                        Ver más
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $products->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-search display-4 text-muted"></i>
                    <h5 class="mt-3">No se encontraron productos</h5>
                    <p class="text-muted">
                        @if(request('buscar'))
                            No hay resultados para "{{ request('buscar') }}"
                        @else
                            No hay productos disponibles en esta categoría.
                        @endif
                    </p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-primary">
                        Ver todos los productos
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
