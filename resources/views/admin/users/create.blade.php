@extends('layouts.admin')

@section('title', 'Nuevo Usuario')

@section('content')
<div class="mb-4">
    <h2>Nuevo Usuario</h2>
</div>
<p class="text-muted">Próximamente: formulario de creación.</p>
<a href="{{ route('admin.usuarios.index') }}" class="btn btn-secondary">Volver</a>
@endsection
