@extends('layouts.app')
@section('title', 'Categorías')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-tags"></i> Categorías</h2>
    <a href="{{ route('categorias.create') }}" class="btn btn-success"><i class="bi bi-plus-lg"></i> Nueva</a>
</div>
<div class="card"><div class="table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead><tr><th>#</th><th>Nombre</th><th>Descripción</th><th class="text-center">Platillos</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($categorias as $c)
            <tr>
                <td>{{ $c->id }}</td>
                <td><strong>{{ $c->nombre }}</strong></td>
                <td>{{ $c->descripcion ?? '—' }}</td>
                <td class="text-center"><span class="badge bg-info">{{ $c->platillos_count }}</span></td>
                <td class="text-end">
                    <a href="{{ route('categorias.show', $c) }}" class="btn btn-sm btn-outline-info"><i class="bi bi-eye"></i></a>
                    <a href="{{ route('categorias.edit', $c) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('categorias.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">Sin categorías.</td></tr>
        @endforelse
        </tbody>
    </table>
</div></div>
<div class="mt-3">{{ $categorias->links() }}</div>
@endsection
