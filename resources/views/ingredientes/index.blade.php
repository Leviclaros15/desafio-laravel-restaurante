@extends('layouts.app')
@section('title', 'Ingredientes')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-basket"></i> Ingredientes</h2>
    <a href="{{ route('ingredientes.create') }}" class="btn btn-warning"><i class="bi bi-plus-lg"></i> Nuevo</a>
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead><tr><th>#</th><th>Nombre</th><th>Unidad</th><th class="text-center">Usado en</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($ingredientes as $i)
            <tr>
                <td>{{ $i->id }}</td>
                <td><strong>{{ $i->nombre }}</strong></td>
                <td><span class="badge bg-light text-dark">{{ $i->unidad_medida }}</span></td>
                <td class="text-center"><span class="badge bg-info">{{ $i->platillos_count }} platillos</span></td>
                <td class="text-end">
                    <a href="{{ route('ingredientes.show', $i) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('ingredientes.edit', $i) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('ingredientes.destroy', $i) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Sin ingredientes.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $ingredientes->links() }}</div>
@endsection
