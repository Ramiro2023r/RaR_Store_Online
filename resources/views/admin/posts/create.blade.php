@extends('layouts.admin')

@section('title', 'Nuevo Artículo')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Nuevo Artículo</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label class="form-label">Título <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror"
                    name="title" value="{{ old('title') }}" required>
                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Extracto</label>
                <textarea class="form-control @error('excerpt') is-invalid @enderror"
                    name="excerpt" rows="2">{{ old('excerpt') }}</textarea>
                @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Contenido <span class="text-danger">*</span></label>
                <textarea class="form-control @error('content') is-invalid @enderror"
                    name="content" rows="12" required>{{ old('content') }}</textarea>
                @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Imagen de portada</label>
                <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp">
            </div>

            <div class="mb-3">
                <label class="form-label">Estado</label>
                <select class="form-select" name="status">
                    <option value="borrador">Borrador</option>
                    <option value="publicado">Publicado</option>
                </select>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Guardar
                </button>
                <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
