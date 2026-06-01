@extends('layouts.app')

@section('title', config('app.name'))
@section('meta_description', config('negocio.seo.descripcion'))

@section('content')
@if($banners->count() > 0)
    <div id="bannerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($banners as $i => $banner)
                <button type="button" data-bs-target="#bannerCarousel"
                    data-bs-slide-to="{{ $i }}" {{ $i === 0 ? 'class=active' : '' }}></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($banners as $i => $banner)
                <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                    @if($banner->link)
                        <a href="{{ $banner->link }}">
                            <img src="{{ asset('storage/' . $banner->image) }}"
                                class="d-block w-100" alt="{{ $banner->title }}">
                        </a>
                    @else
                        <img src="{{ asset('storage/' . $banner->image) }}"
                            class="d-block w-100" alt="{{ $banner->title }}">
                    @endif
                </div>
            @endforeach
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#bannerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#bannerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
@else
    <div class="hero-section text-white text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">{{ config('app.name') }}</h1>
            <p class="lead mb-4 opacity-90">{{ config('negocio.seo.descripcion') }}</p>
            <a href="{{ route('catalog.index') }}" class="btn btn-light btn-lg px-5 fw-semibold">
                Ver Catálogo
            </a>
        </div>
    </div>
@endif

@if($categories->count() > 0)
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Categorías</h2>
            <div class="row g-3">
                @foreach($categories as $cat)
                    <div class="col-6 col-md-4 col-lg">
                        <a href="{{ route('catalog.index', ['categoria' => $cat->slug]) }}"
                           class="category-card">
                            <i class="bi bi-grid"></i>
                            <h6 class="mb-1">{{ $cat->name }}</h6>
                            <span class="count">{{ $cat->products_count }} productos</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if($featured->count() > 0)
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="section-title">Productos Destacados</h2>
            <div class="row g-4">
                @foreach($featured as $product)
                    <div class="col-6 col-md-4 col-lg-3">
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
                                    Ver producto
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

@if($testimonials->count() > 0)
    <section class="py-5">
        <div class="container">
            <h2 class="section-title">Lo que dicen nuestros clientes</h2>
            <div class="row g-4">
                @foreach($testimonials as $t)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100 text-center p-4">
                            <div class="mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star{{ $i <= $t->rating ? '-fill text-warning' : '' }}"></i>
                                @endfor
                            </div>
                            <p class="text-muted fst-italic mb-3">"{{ $t->comment }}"</p>
                            <div class="fw-semibold">{{ $t->name }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
