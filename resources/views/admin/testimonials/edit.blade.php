@extends('layouts.admin')

@section('title', 'Editar Testimonio')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white"><h5 class="mb-0">Editar Testimonio</h5></div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">
            @csrf @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nombre <span class="text-danger">*</span></label>
                <input type="text" class="form-control @error('name') is-invalid @enderror"
                    name="name" value="{{ old('name', $testimonial->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Comentario <span class="text-danger">*</span></label>
                <textarea class="form-control @error('comment') is-invalid @enderror"
                    name="comment" rows="3" required>{{ old('comment', $testimonial->comment) }}</textarea>
                @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Rating</label>
                <select class="form-select" name="rating">
                    @foreach([5,4,3,2,1] as $r)
                        <option value="{{ $r }}" {{ $testimonial->rating == $r ? 'selected' : '' }}>
                            {{ $r }} estrella{{ $r !== 1 ? 's' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3 form-check form-switch">
                <input type="checkbox" class="form-check-input" name="active" value="1"
                    {{ $testimonial->active ? 'checked' : '' }}>
                <label class="form-check-label">Activo</label>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-lg"></i> Actualizar</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
