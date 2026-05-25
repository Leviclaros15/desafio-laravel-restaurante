@extends('layouts.app')
@section('title', 'Nueva Categoría')
@section('content')
<h2><i class="bi bi-plus-circle"></i> Nueva Categoría</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('categorias.store') }}" method="POST">@include('categorias._form')</form>
</div></div>
@endsection
