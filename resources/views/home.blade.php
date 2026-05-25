@extends('layouts.app')
@section('title', 'Inicio')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="display-5 fw-bold"><i class="bi bi-cup-hot-fill text-danger"></i> Sistema de Restaurantes</h1>
    <p class="lead text-muted">Gestiona restaurantes, categorías, platillos e ingredientes. Construido con Laravel siguiendo el patrón MVC.</p>
    <a href="{{ route('platillos.create') }}" class="btn btn-danger btn-lg"><i class="bi bi-plus-circle"></i> Nuevo Platillo</a>
    <a href="{{ route('restaurantes.index') }}" class="btn btn-outline-dark btn-lg">Ver Restaurantes</a>
</div>

<div class="row g-3 mb-4">
    @php
        $cards = [
            ['lbl'=>'Restaurantes','val'=>$stats['restaurantes'],'icon'=>'bi-shop','color'=>'primary','route'=>'restaurantes.index'],
            ['lbl'=>'Categorías','val'=>$stats['categorias'],'icon'=>'bi-tags','color'=>'success','route'=>'categorias.index'],
            ['lbl'=>'Platillos','val'=>$stats['platillos'],'icon'=>'bi-egg-fried','color'=>'danger','route'=>'platillos.index'],
            ['lbl'=>'Ingredientes','val'=>$stats['ingredientes'],'icon'=>'bi-basket','color'=>'warning','route'=>'ingredientes.index'],
        ];
    @endphp
    @foreach($cards as $c)
    <div class="col-md-3">
        <a href="{{ route($c['route']) }}" class="text-decoration-none">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-{{ $c['color'] }} text-white rounded-circle d-flex align-items-center justify-content-center" style="width:55px;height:55px;">
                            <i class="bi {{ $c['icon'] }} fs-3"></i>
                        </div>
                        <div class="ms-3">
                            <div class="text-muted small">{{ $c['lbl'] }}</div>
                            <div class="fs-3 fw-bold text-dark">{{ $c['val'] }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-trophy"></i> Top 5 Platillos por Precio</h5>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Platillo</th><th>Restaurante</th><th>Categoría</th><th class="text-end">Precio</th></tr>
            </thead>
            <tbody>
                @forelse($topPlatillos as $i => $p)
                    <tr>
                        <td>{{ $i+1 }}</td>
                        <td><a href="{{ route('platillos.show', $p->id) }}">{{ $p->nombre }}</a></td>
                        <td>{{ $p->restaurante }}</td>
                        <td><span class="badge bg-secondary">{{ $p->categoria }}</span></td>
                        <td class="text-end fw-bold">${{ number_format($p->precio, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Aún no hay platillos. <a href="{{ route('platillos.create') }}">Crea el primero</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
