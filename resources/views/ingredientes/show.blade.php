@extends('layouts.app')
@section('title', $ingrediente->nombre)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-basket"></i> {{ $ingrediente->nombre }}</h2>
    <div>
        <a href="{{ route('ingredientes.edit', $ingrediente) }}" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
        <a href="{{ route('ingredientes.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>
<div class="card mb-4"><div class="card-body">
    <p class="mb-0"><strong>Unidad:</strong> {{ $ingrediente->unidad_medida }}</p>
</div></div>

<h4>Platillos que lo usan</h4>
<div class="card"><div class="table-responsive"><table class="table mb-0">
    <thead><tr><th>Platillo</th><th>Restaurante</th><th>Cantidad</th></tr></thead>
    <tbody>
    @forelse($ingrediente->platillos as $p)
        <tr>
            <td><a href="{{ route('platillos.show', $p) }}">{{ $p->nombre }}</a></td>
            <td>{{ $p->restaurante->nombre }}</td>
            <td>{{ $p->pivot->cantidad }} {{ $ingrediente->unidad_medida }}</td>
        </tr>
    @empty
        <tr><td colspan="3" class="text-center text-muted py-3">Sin uso.</td></tr>
    @endforelse
    </tbody>
</table></div></div>
@endsection
