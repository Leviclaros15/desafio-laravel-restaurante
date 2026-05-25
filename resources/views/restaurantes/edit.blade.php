@extends('layouts.app')
@section('title', 'Editar Restaurante')

@section('content')
<h2><i class="bi bi-pencil-square"></i> Editar Restaurante</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('restaurantes.update', $restaurante) }}" method="POST">
        @method('PUT')
        @include('restaurantes._form')
    </form>
</div></div>
@endsection
