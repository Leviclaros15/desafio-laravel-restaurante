@extends('layouts.app')
@section('title', 'Editar Ingrediente')
@section('content')
<h2><i class="bi bi-pencil-square"></i> Editar Ingrediente</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('ingredientes.update', $ingrediente) }}" method="POST">
        @method('PUT')
        @include('ingredientes._form')
    </form>
</div></div>
@endsection
