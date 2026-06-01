@extends('layouts.admin')

@section('title', 'Pedidos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Pedidos</h4>
</div>

<form class="row g-2 mb-3" method="GET">
    <div class="col-auto">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">Todos los estados</option>
            @foreach($statuses as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Buscar cliente o #"
            value="{{ request('search') }}" style="width:200px">
    </div>
    <div class="col-auto">
        <button class="btn btn-sm btn-outline-primary">Filtrar</button>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Teléfono</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Pago</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                        <tr>
                            <td>{{ $o->id }}</td>
                            <td>{{ $o->customer_name }}</td>
                            <td>{{ $o->phone }}</td>
                            <td>S/ {{ number_format($o->total, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $o->status === 'pendiente' ? 'warning' : ($o->status === 'cancelado' ? 'danger' : ($o->status === 'entregado' ? 'success' : 'info')) }}">
                                    {{ ucfirst($o->status) }}
                                </span>
                            </td>
                            <td>
                                @if($o->payment)
                                    <span class="badge bg-{{ $o->payment->verified ? 'success' : 'secondary' }}">
                                        {{ $o->payment->verified ? 'Verificado' : 'Pendiente' }}
                                    </span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="small">{{ $o->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.pedidos.show', $o) }}"
                                   class="btn btn-sm btn-outline-primary">Ver</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted py-3">No hay pedidos</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {{ $orders->links() }}
</div>
@endsection
