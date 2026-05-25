@extends('layouts.app')
@section('title', 'Nuevo Platillo')
@section('content')
<h2><i class="bi bi-plus-circle"></i> Nuevo Platillo</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('platillos.store') }}" method="POST">@include('platillos._form')</form>
</div></div>
@endsection
