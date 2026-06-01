@extends('layouts.admin')

@section('title', 'Cupones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Cupones de descuento</h4>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg"></i> Nuevo cupón
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Código</th>
                        <th>Tipo</th>
                        <th>Valor</th>
                        <th>Estado</th>
                        <th>Creado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $c)
                        <tr>
                            <td>{{ $c->id }}</td>
                            <td><code class="fw-bold">{{ $c->code }}</code></td>
                            <td>{{ $c->type === 'porcentaje' ? 'Porcentaje' : 'Monto fijo' }}</td>
                            <td>
                                @if($c->type === 'porcentaje')
                                    {{ number_format($c->value, 0) }}%
                                @else
                                    S/ {{ number_format($c->value, 2) }}
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $c->active ? 'success' : 'secondary' }}">
                                    {{ $c->active ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="small">{{ $c->created_at->format('d/m/Y') }}</td>
                            <td>
                                <a href="{{ route('admin.coupons.edit', $c) }}"
                                   class="btn btn-sm btn-outline-primary">Editar</a>
                                <form action="{{ route('admin.coupons.destroy', $c) }}" method="POST"
                                      class="d-inline" onsubmit="return confirm('¿Eliminar cupón {{ $c->code }}?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">No hay cupones</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $coupons->links() }}</div>
@endsection
