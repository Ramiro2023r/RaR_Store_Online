@extends('layouts.admin')

@section('title', 'Nuevo Banner')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Nuevo Banner</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.banners.store') }}"
            enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="title" class="form-label">Título <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('title') is-invalid @enderror"
                    id="title" name="title" value="{{ old('title') }}" required>
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Imagen <span class="text-danger">*</span></label>
                <input type="file" class="form-control @error('image') is-invalid @enderror"
                    id="image" name="image" accept="image/jpeg,image/png,image/webp" required
                    onchange="previewImage(event)">
                <small class="text-muted">Formatos: jpeg, png, webp. Máx 2MB. Recomendado: 1200x400px.</small>
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <div id="preview" class="mt-2 d-none">
                    <img class="img-fluid rounded" style="max-height:200px">
                </div>
            </div>

            <div class="mb-3">
                <label for="link" class="form-label">Link (opcional)</label>
                <input type="url" class="form-control @error('link') is-invalid @enderror"
                    id="link" name="link" value="{{ old('link') }}"
                    placeholder="https://ejemplo.com">
                @error('link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 form-check form-switch">
                <input type="checkbox" class="form-check-input" id="active"
                    name="active" value="1" checked>
                <label class="form-check-label" for="active">Activo</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Guardar
                </button>
                <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function previewImage(e) {
        const file = e.target.files[0];
        if (file) {
            const preview = document.getElementById('preview');
            preview.classList.remove('d-none');
            preview.querySelector('img').src = URL.createObjectURL(file);
        }
    }
</script>
@endpush
