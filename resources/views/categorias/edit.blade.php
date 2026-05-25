@extends('layouts.app')
@section('title', 'Editar Categoría')
@section('content')
<h2><i class="bi bi-pencil-square"></i> Editar Categoría</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('categorias.update', $categoria) }}" method="POST">
        @method('PUT')
        @include('categorias._form')
    </form>
</div></div>
@endsection
