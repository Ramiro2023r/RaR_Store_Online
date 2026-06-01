@extends('layouts.admin')

@section('title', 'Configuración')

@section('content')
<h4 class="mb-3">Configuración</h4>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-semibold mb-3">Impuesto General a las Ventas (IGV)</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="form-check form-switch mb-3">
                        <input type="hidden" name="igv_enabled" value="0">
                        <input type="checkbox" name="igv_enabled" class="form-check-input" value="1"
                            id="igv_enabled" {{ \App\Models\Setting::getValue('igv_enabled') === 'true' ? 'checked' : '' }}>
                        <label class="form-check-label" for="igv_enabled">Activar IGV</label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tasa IGV (%)</label>
                    <div class="input-group">
                        <input type="number" step="0.01" name="igv_rate" class="form-control @error('igv_rate') is-invalid @enderror"
                            value="{{ old('igv_rate', \App\Models\Setting::getValue('igv_rate', '18')) }}">
                        <span class="input-group-text">%</span>
                        @error('igv_rate') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white">
            <button class="btn btn-primary">Guardar configuración</button>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">
        <h5 class="fw-semibold mb-2">Variables de entorno</h5>
        <p class="text-muted small mb-0">
            Estas opciones se pueden sobrescribir en el archivo <code>.env</code>:
            <code>IGV_ENABLED=true</code>, <code>IGV_RATE=18</code>
        </p>
    </div>
</div>
@endsection
