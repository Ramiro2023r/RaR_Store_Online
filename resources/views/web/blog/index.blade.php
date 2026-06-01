@extends('layouts.app')

@section('title', 'Blog')
@section('meta_description', 'Artículos y novedades de ' . config('app.name'))

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
            <li class="breadcrumb-item active">Blog</li>
        </ol>
    </nav>

    <h1 class="fw-bold mb-4">Blog</h1>

    @if($posts->count() > 0)
        <div class="row g-4">
            @foreach($posts as $post)
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm h-100">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}"
                                class="card-img-top" alt="{{ $post->title }}"
                                style="height:200px;object-fit:cover">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center"
                                style="height:200px">
                                <i class="bi bi-file-text text-muted fs-1"></i>
                            </div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <small class="text-muted">
                                {{ $post->published_at->format('d M, Y') }}
                            </small>
                            <h5 class="card-title mt-1">{{ $post->title }}</h5>
                            <p class="card-text small text-muted flex-grow-1">
                                {{ Str::limit($post->excerpt ?? strip_tags($post->content), 120) }}
                            </p>
                            <a href="{{ route('blog.show', $post->slug) }}"
                               class="btn btn-outline-primary btn-sm">
                                Leer más
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-journal-text display-4 text-muted"></i>
            <h5 class="mt-3">No hay artículos aún</h5>
            <p class="text-muted">Próximamente publicaremos contenido interesante.</p>
        </div>
    @endif
</div>
@endsection
