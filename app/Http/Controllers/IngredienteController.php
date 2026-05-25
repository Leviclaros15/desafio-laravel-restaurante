<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use App\Http\Requests\StoreIngredienteRequest;
use App\Http\Requests\UpdateIngredienteRequest;

class IngredienteController extends Controller
{
    public function index()
    {
        $ingredientes = Ingrediente::withCount('platillos')
            ->orderBy('nombre')
            ->paginate(10);

        return view('ingredientes.index', compact('ingredientes'));
    }

    public function create()
    {
        return view('ingredientes.create');
    }

    public function store(StoreIngredienteRequest $request)
    {
        Ingrediente::create($request->validated());

        return redirect()
            ->route('ingredientes.index')
            ->with('success', 'Ingrediente creado correctamente.');
    }

    public function show(Ingrediente $ingrediente)
    {
        $ingrediente->load('platillos.restaurante');
        return view('ingredientes.show', compact('ingrediente'));
    }

    public function edit(Ingrediente $ingrediente)
    {
        return view('ingredientes.edit', compact('ingrediente'));
    }

    public function update(UpdateIngredienteRequest $request, Ingrediente $ingrediente)
    {
        $ingrediente->update($request->validated());

        return redirect()
            ->route('ingredientes.index')
            ->with('success', 'Ingrediente actualizado correctamente.');
    }

    public function destroy(Ingrediente $ingrediente)
    {
        $ingrediente->delete();

        return redirect()
            ->route('ingredientes.index')
            ->with('success', 'Ingrediente eliminado correctamente.');
    }
}
