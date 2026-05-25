@extends('layouts.app')
@section('title', 'Editar Platillo')
@section('content')
<h2><i class="bi bi-pencil-square"></i> Editar Platillo</h2>
@include('partials.errors')
<div class="card"><div class="card-body">
    <form action="{{ route('platillos.update', $platillo) }}" method="POST">
        @method('PUT')
        @include('platillos._form')
    </form>
</div></div>
@endsection
