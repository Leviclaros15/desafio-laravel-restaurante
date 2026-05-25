<?php

namespace App\Http\Controllers;

use App\Models\Restaurante;
use App\Http\Requests\StoreRestauranteRequest;
use App\Http\Requests\UpdateRestauranteRequest;

class RestauranteController extends Controller
{
    public function index()
    {
        $restaurantes = Restaurante::withCount('platillos')
            ->orderBy('nombre')
            ->paginate(10);

        return view('restaurantes.index', compact('restaurantes'));
    }

    public function create()
    {
        return view('restaurantes.create');
    }

    public function store(StoreRestauranteRequest $request)
    {
        $data = $request->validated();
        $data['activo'] = $request->boolean('activo');
        Restaurante::create($data);

        return redirect()
            ->route('restaurantes.index')
            ->with('success', 'Restaurante creado correctamente.');
    }

    public function show(Restaurante $restaurante)
    {
        $restaurante->load(['platillos.categoria']);
        return view('restaurantes.show', compact('restaurante'));
    }

    public function edit(Restaurante $restaurante)
    {
        return view('restaurantes.edit', compact('restaurante'));
    }

    public function update(UpdateRestauranteRequest $request, Restaurante $restaurante)
    {
        $data = $request->validated();
        $data['activo'] = $request->boolean('activo');
        $restaurante->update($data);

        return redirect()
            ->route('restaurantes.index')
            ->with('success', 'Restaurante actualizado correctamente.');
    }

    public function destroy(Restaurante $restaurante)
    {
        $restaurante->delete();

        return redirect()
            ->route('restaurantes.index')
            ->with('success', 'Restaurante eliminado correctamente.');
    }
}
