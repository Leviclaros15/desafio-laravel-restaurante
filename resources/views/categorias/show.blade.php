@extends('layouts.app')
@section('title', $categoria->nombre)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-tag"></i> {{ $categoria->nombre }}</h2>
    <div>
        <a href="{{ route('categorias.edit', $categoria) }}" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
        <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
<div class="card mb-4"><div class="card-body">
    <p><strong>Descripción:</strong> {{ $categoria->descripcion ?? '—' }}</p>
    <p class="mb-0"><strong>Creada:</strong> {{ $categoria->created_at }}</p>
</div></div>

<h4>Platillos en esta categoría ({{ $categoria->platillos->count() }})</h4>
<div class="card"><div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>Platillo</th><th>Restaurante</th><th class="text-end">Precio</th></tr></thead>
    <tbody>
    @forelse($categoria->platillos as $p)
        <tr>
            <td><a href="{{ route('platillos.show', $p) }}">{{ $p->nombre }}</a></td>
            <td>{{ $p->restaurante->nombre }}</td>
            <td class="text-end">${{ number_format($p->precio, 2) }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted py-3">Sin platillos.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
