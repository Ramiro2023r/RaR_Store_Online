@extends('layouts.admin')

@section('title', 'Editar Producto')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Editar Producto</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.productos.update', $producto) }}"
            enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Categoría <span class="text-danger">*</span></label>
                        <select class="form-select @error('category_id') is-invalid @enderror"
                            id="category_id" name="category_id" required>
                            <option value="">Seleccionar...</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ old('category_id', $producto->category_id) == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" name="name" value="{{ old('name', $producto->name) }}"
                            required oninput="generateSlug(this.value)">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-3">
                <label for="slug" class="form-label">Slug</label>
                <input type="text" class="form-control @error('slug') is-invalid @enderror"
                    id="slug" name="slug" value="{{ old('slug', $producto->slug) }}" readonly>
                @error('slug')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Descripción</label>
                <textarea class="form-control @error('description') is-invalid @enderror"
                    id="description" name="description" rows="4">{{ old('description', $producto->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="price" class="form-label">Precio <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">S/</span>
                            <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror"
                                id="price" name="price" value="{{ old('price', $producto->price) }}" required>
                        </div>
                        @error('price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="offer_price" class="form-label">Precio de Oferta</label>
                        <div class="input-group">
                            <span class="input-group-text">S/</span>
                            <input type="number" step="0.01"
                                class="form-control @error('offer_price') is-invalid @enderror"
                                id="offer_price" name="offer_price"
                                value="{{ old('offer_price', $producto->offer_price) }}">
                        </div>
                        @error('offer_price')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('stock') is-invalid @enderror"
                            id="stock" name="stock" value="{{ old('stock', $producto->stock) }}" min="0">
                        @error('stock')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="featured"
                            name="featured" value="1"
                            {{ old('featured', $producto->featured) ? 'checked' : '' }}>
                        <label class="form-check-label" for="featured">Producto Destacado</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-check form-switch">
                        <input type="checkbox" class="form-check-input" id="status"
                            name="status" value="1"
                            {{ old('status', $producto->status) ? 'checked' : '' }}>
                        <label class="form-check-label" for="status">Activo</label>
                    </div>
                </div>
            </div>

            @if($producto->images->count() > 0)
                <div class="mb-3">
                    <label class="form-label">Imágenes Actuales</label>
                    <div class="row g-2">
                        @foreach($producto->images as $image)
                            <div class="col-md-2" id="img-{{ $image->id }}">
                                <div class="position-relative">
                                    <img src="{{ asset('storage/' . $image->image) }}"
                                        class="img-thumbnail" style="height:100px;width:100%;object-fit:cover">
                                    <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0"
                                        onclick="deleteImage({{ $image->id }})">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <label class="form-label">Agregar Nuevas Imágenes</label>
                <input type="file" class="form-control @error('images.*') is-invalid @enderror"
                    id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp">
                <small class="text-muted">Máximo 5 imágenes en total. Formatos: jpeg, png, webp. Máx 2MB c/u.</small>
                <div id="imagePreview" class="row g-2 mt-2"></div>
                @error('images.*')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Actualizar
                </button>
                <a href="{{ route('admin.productos.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function generateSlug(text) {
        document.getElementById('slug').value =
            text.toLowerCase()
                .replace(/[^\w\s-]/g, '')
                .replace(/[\s_]+/g, '-')
                .replace(/^-+|-+$/g, '');
    }

    document.getElementById('images')?.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        Array.from(e.target.files).forEach(file => {
            const reader = new FileReader();
            reader.onload = function(ev) {
                const col = document.createElement('div');
                col.className = 'col-md-3';
                col.innerHTML = `<img src="${ev.target.result}" class="img-thumbnail" style="height:120px;object-fit:cover">`;
                preview.appendChild(col);
            };
            reader.readAsDataURL(file);
        });
    });

    function deleteImage(imageId) {
        if (!confirm('¿Eliminar esta imagen?')) return;
        fetch(`/admin/productos/imagen/${imageId}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } })
            .then(r => r.json())
            .then(data => {
                if (data.success) document.getElementById('img-' + imageId)?.remove();
            });
    }
</script>
@endpush
