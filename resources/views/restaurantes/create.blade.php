@extends('layouts.app')
@section('title', 'Nuevo Restaurante')

@section('content')
<h2><i class="bi bi-plus-circle"></i> Nuevo Restaurante</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('restaurantes.store') }}" method="POST">
        @include('restaurantes._form')
    </form>
</div></div>
@endsection
