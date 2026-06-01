@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', $post->excerpt ?: Str::limit(strip_tags($post->content), 155))
@section('og_image', $post->image ? asset('storage/' . $post->image) : '')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{ route('blog.index') }}">Blog</a></li>
            <li class="breadcrumb-item active">{{ $post->title }}</li>
        </ol>
    </nav>

    <article>
        @if($post->image)
            <img src="{{ asset('storage/' . $post->image) }}"
                class="img-fluid rounded w-100 mb-4" alt="{{ $post->title }}"
                style="max-height:400px;object-fit:cover">
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="fw-bold mb-2">{{ $post->title }}</h1>

                <div class="text-muted small mb-4">
                    <i class="bi bi-calendar me-1"></i> {{ $post->published_at->format('d M, Y') }}
                    <span class="mx-2">|</span>
                    <i class="bi bi-person me-1"></i> {{ $post->author->name }}
                </div>

                <div class="content fs-6 lh-lg">
                    {!! nl2br(e($post->content)) !!}
                </div>
            </div>
        </div>
    </article>

    @if($recent->count() > 0)
        <section class="mt-5 pt-4 border-top">
            <h3 class="fw-bold mb-4">Artículos Recientes</h3>
            <div class="row g-3">
                @foreach($recent as $r)
                    <div class="col-md-4">
                        <div class="card border-0 shadow-sm h-100">
                            @if($r->image)
                                <img src="{{ asset('storage/' . $r->image) }}" class="card-img-top"
                                    alt="{{ $r->title }}" style="height:150px;object-fit:cover">
                            @endif
                            <div class="card-body">
                                <h6 class="card-title">{{ $r->title }}</h6>
                                <a href="{{ route('blog.show', $r->slug) }}"
                                   class="btn btn-sm btn-outline-primary">Leer</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
