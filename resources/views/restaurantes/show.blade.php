@extends('layouts.app')
@section('title', $restaurante->nombre)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-shop"></i> {{ $restaurante->nombre }}</h2>
    <div>
        <a href="{{ route('restaurantes.edit', $restaurante) }}" class="btn btn-warning"><i class="bi bi-pencil"></i> Editar</a>
        <a href="{{ route('restaurantes.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="card mb-4"><div class="card-body">
    <dl class="row mb-0">
        <dt class="col-sm-3">Dirección</dt><dd class="col-sm-9">{{ $restaurante->direccion }}</dd>
        <dt class="col-sm-3">Teléfono</dt><dd class="col-sm-9">{{ $restaurante->telefono ?? '—' }}</dd>
        <dt class="col-sm-3">Descripción</dt><dd class="col-sm-9">{{ $restaurante->descripcion ?? '—' }}</dd>
        <dt class="col-sm-3">Estado</dt><dd class="col-sm-9">
            @if($restaurante->activo) <span class="badge bg-success">Activo</span>
            @else <span class="badge bg-secondary">Inactivo</span> @endif
        </dd>
        <dt class="col-sm-3">Creado</dt><dd class="col-sm-9">{{ $restaurante->created_at }}</dd>
    </dl>
</div></div>

<h4><i class="bi bi-egg-fried"></i> Platillos ({{ $restaurante->platillos->count() }})</h4>
<div class="card"><div class="table-responsive">
    <table class="table mb-0">
        <thead><tr><th>Platillo</th><th>Categoría</th><th class="text-end">Precio</th><th class="text-center">Disponible</th></tr></thead>
        <tbody>
        @forelse($restaurante->platillos as $p)
            <tr>
                <td><a href="{{ route('platillos.show', $p) }}">{{ $p->nombre }}</a></td>
                <td><span class="badge bg-secondary">{{ $p->categoria->nombre }}</span></td>
                <td class="text-end">${{ number_format($p->precio, 2) }}</td>
                <td class="text-center">{!! $p->disponible ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-danger">No</span>' !!}</td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-center text-muted py-3">Sin platillos.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
@endsection
