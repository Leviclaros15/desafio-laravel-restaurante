@extends('layouts.app')
@section('title', $platillo->nombre)
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2><i class="bi bi-egg-fried"></i> {{ $platillo->nombre }}</h2>
    <div>
        <a href="{{ route('platillos.edit', $platillo) }}" class="btn btn-warning"><i class="bi bi-pencil"></i></a>
        <a href="{{ route('platillos.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card"><div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-4">Restaurante</dt><dd class="col-sm-8"><a href="{{ route('restaurantes.show', $platillo->restaurante) }}">{{ $platillo->restaurante->nombre }}</a></dd>
                <dt class="col-sm-4">Categoría</dt><dd class="col-sm-8"><span class="badge bg-secondary">{{ $platillo->categoria->nombre }}</span></dd>
                <dt class="col-sm-4">Precio</dt><dd class="col-sm-8 fs-4 fw-bold text-success">${{ number_format($platillo->precio, 2) }}</dd>
                <dt class="col-sm-4">Disponible</dt>
                <dd class="col-sm-8">{!! $platillo->disponible ? '<span class="badge bg-success">Sí</span>' : '<span class="badge bg-danger">No</span>' !!}</dd>
                <dt class="col-sm-4">Descripción</dt><dd class="col-sm-8">{{ $platillo->descripcion ?? '—' }}</dd>
                <dt class="col-sm-4">Creado</dt><dd class="col-sm-8">{{ $platillo->created_at }}</dd>
            </dl>
        </div></div>
    </div>
    <div class="col-md-5">
        <div class="card"><div class="card-body">
            <h5><i class="bi bi-basket"></i> Ingredientes</h5>
            @if($platillo->ingredientes->isEmpty())
                <p class="text-muted mb-0">Sin ingredientes registrados.</p>
            @else
                <ul class="list-group list-group-flush">
                    @foreach($platillo->ingredientes as $ing)
                        <li class="list-group-item d-flex justify-content-between">
                            <span>{{ $ing->nombre }}</span>
                            <small class="text-muted">{{ $ing->pivot->cantidad }} {{ $ing->unidad_medida }}</small>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div></div>
    </div>
</div>
@endsection
