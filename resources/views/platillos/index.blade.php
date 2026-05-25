@extends('layouts.app')
@section('title', 'Platillos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-egg-fried"></i> Platillos</h2>
    <a href="{{ route('platillos.create') }}" class="btn btn-danger"><i class="bi bi-plus-lg"></i> Nuevo</a>
</div>

<div class="alert alert-info"><i class="bi bi-info-circle"></i> Precio promedio: <strong>${{ number_format($promedioPrecio, 2) }}</strong></div>

<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead><tr>
            <th>#</th><th>Nombre</th><th>Restaurante</th><th>Categoría</th>
            <th class="text-end">Precio</th><th class="text-center">Disp.</th><th class="text-end">Acciones</th>
        </tr></thead>
        <tbody>
        @forelse($platillos as $p)
            <tr>
                <td>{{ $p->id }}</td>
                <td><strong>{{ $p->nombre }}</strong></td>
                <td>{{ $p->restaurante->nombre }}</td>
                <td><span class="badge bg-secondary">{{ $p->categoria->nombre }}</span></td>
                <td class="text-end">${{ number_format($p->precio, 2) }}</td>
                <td class="text-center">{!! $p->disponible ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-danger">No</span>' !!}</td>
                <td class="text-end">
                    <a href="{{ route('platillos.show', $p) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('platillos.edit', $p) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('platillos.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar platillo?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">Sin platillos.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $platillos->links() }}</div>
@endsection
