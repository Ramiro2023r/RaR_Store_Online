@extends('layouts.admin')

@section('title', "Cupón: $coupon->code")

@section('topbar-actions')
    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i> Volver
    </a>
@endsection

@section('content')
<div class="card border-0 shadow-sm" style="max-width:500px">
    <div class="card-body">
        <table class="table table-sm mb-0">
            <tr><td class="text-muted">Código</td><td><code class="fw-bold">{{ $coupon->code }}</code></td></tr>
            <tr><td class="text-muted">Tipo</td><td>{{ $coupon->type === 'porcentaje' ? 'Porcentaje' : 'Monto fijo' }}</td></tr>
            <tr>
                <td class="text-muted">Valor</td>
                <td>
                    @if($coupon->type === 'porcentaje')
                        {{ number_format($coupon->value, 0) }}%
                    @else
                        S/ {{ number_format($coupon->value, 2) }}
                    @endif
                </td>
            </tr>
            <tr>
                <td class="text-muted">Estado</td>
                <td>
                    <span class="badge bg-{{ $coupon->active ? 'success' : 'secondary' }}">
                        {{ $coupon->active ? 'Activo' : 'Inactivo' }}
                    </span>
                </td>
            </tr>
            <tr><td class="text-muted">Creado</td><td>{{ $coupon->created_at->format('d/m/Y H:i') }}</td></tr>
            <tr><td class="text-muted">Actualizado</td><td>{{ $coupon->updated_at->format('d/m/Y H:i') }}</td></tr>
        </table>
    </div>
    <div class="card-footer bg-white d-flex gap-2">
        <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-primary btn-sm">Editar</a>
        <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
              onsubmit="return confirm('¿Eliminar cupón {{ $coupon->code }}?')">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm">Eliminar</button>
        </form>
    </div>
</div>
@endsection
