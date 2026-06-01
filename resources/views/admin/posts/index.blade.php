@extends('layouts.admin')

@section('title', 'Blog')

@section('topbar-actions')
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Nuevo Artículo
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Artículos</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Título</th>
                        <th>Autor</th>
                        <th>Estado</th>
                        <th>Publicado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td>{{ $post->title }}</td>
                            <td>{{ $post->author->name }}</td>
                            <td>
                                <span class="badge bg-{{ $post->status === 'publicado' ? 'success' : 'warning' }}">
                                    {{ $post->status }}
                                </span>
                            </td>
                            <td>
                                {{ $post->published_at ? $post->published_at->format('d/m/Y') : '—' }}
                            </td>
                            <td>
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    onclick="confirmDelete({{ $post->id }}, '{{ $post->title }}')">
                                    <i class="bi bi-trash"></i>
                                </button>
                                <form id="delete-form-{{ $post->id }}"
                                    action="{{ route('admin.posts.destroy', $post) }}"
                                    method="POST" class="d-none">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">No hay artículos</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $posts->links() }}
    </div>
</div>
@include('admin._delete_modal')
@endsection
