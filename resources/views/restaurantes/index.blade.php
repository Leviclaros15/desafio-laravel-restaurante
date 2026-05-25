@extends('layouts.app')
@section('title', 'Restaurantes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-shop"></i> Restaurantes</h2>
    <a href="{{ route('restaurantes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>#</th><th>Nombre</th><th>Dirección</th><th>Teléfono</th>
                    <th class="text-center">Platillos</th><th class="text-center">Estado</th><th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($restaurantes as $r)
                    <tr>
                        <td>{{ $r->id }}</td>
                        <td><strong>{{ $r->nombre }}</strong></td>
                        <td>{{ $r->direccion }}</td>
                        <td>{{ $r->telefono ?? '—' }}</td>
                        <td class="text-center"><span class="badge bg-info">{{ $r->platillos_count }}</span></td>
                        <td class="text-center">
                            @if($r->activo)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-secondary">Inactivo</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('restaurantes.show', $r) }}" class="btn btn-sm btn-outline-info" title="Ver"><i class="bi bi-eye"></i></a>
                            <a href="{{ route('restaurantes.edit', $r) }}" class="btn btn-sm btn-outline-warning" title="Editar"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('restaurantes.destroy', $r) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar restaurante {{ $r->nombre }}? Se eliminarán también sus platillos.');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No hay restaurantes registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $restaurantes->links() }}</div>
@endsection
