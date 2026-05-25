@extends('layouts.app')
@section('title', 'Nuevo Ingrediente')
@section('content')
<h2><i class="bi bi-plus-circle"></i> Nuevo Ingrediente</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('ingredientes.store') }}" method="POST">@include('ingredientes._form')</form>
</div></div>
@endsection
