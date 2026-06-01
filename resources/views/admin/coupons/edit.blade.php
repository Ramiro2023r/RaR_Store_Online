@extends('layouts.admin')

@section('title', 'Editar Cupón')

@section('content')
<h4 class="mb-3">Editar cupón: <code>{{ $coupon->code }}</code></h4>

<form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">
    @csrf @method('PUT')
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Código *</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $coupon->code) }}" required>
                    @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tipo *</label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="porcentaje" {{ old('type', $coupon->type) === 'porcentaje' ? 'selected' : '' }}>Porcentaje (%)</option>
                        <option value="monto_fijo" {{ old('type', $coupon->type) === 'monto_fijo' ? 'selected' : '' }}>Monto fijo (S/)</option>
                    </select>
                    @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Valor *</label>
                    <input type="number" step="0.01" name="value"
                        class="form-control @error('value') is-invalid @enderror"
                        value="{{ old('value', $coupon->value) }}" required>
                    @error('value') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input type="checkbox" name="active" class="form-check-input" value="1"
                            id="active" {{ old('active', $coupon->active) ? 'checked' : '' }}>
                        <label class="form-check-label" for="active">Activo</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white d-flex gap-2">
            <button class="btn btn-primary">Actualizar</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Cancelar</a>
        </div>
    </div>
</form>
@endsection
