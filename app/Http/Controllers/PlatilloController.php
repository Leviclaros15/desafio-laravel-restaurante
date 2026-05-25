<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Restaurante;
use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Http\Requests\StorePlatilloRequest;
use App\Http\Requests\UpdatePlatilloRequest;
use Illuminate\Support\Facades\DB;

class PlatilloController extends Controller
{
    public function index()
    {
        // Eloquent + Query Builder example
        $platillos = Platillo::with(['restaurante', 'categoria'])
            ->orderByDesc('created_at')
            ->paginate(10);

        $promedioPrecio = DB::table('platillos')->avg('precio') ?? 0;

        return view('platillos.index', compact('platillos', 'promedioPrecio'));
    }

    public function create()
    {
        $restaurantes = Restaurante::orderBy('nombre')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        $ingredientes = Ingrediente::orderBy('nombre')->get();

        return view('platillos.create', compact('restaurantes', 'categorias', 'ingredientes'));
    }

    public function store(StorePlatilloRequest $request)
    {
        $data = $request->validated();
        $data['disponible'] = $request->boolean('disponible');
        $ingredientes = $data['ingredientes'] ?? [];
        unset($data['ingredientes']);

        $platillo = Platillo::create($data);
        $platillo->ingredientes()->sync($ingredientes);

        return redirect()
            ->route('platillos.index')
            ->with('success', 'Platillo creado correctamente.');
    }

    public function show(Platillo $platillo)
    {
        $platillo->load(['restaurante', 'categoria', 'ingredientes']);
        return view('platillos.show', compact('platillo'));
    }

    public function edit(Platillo $platillo)
    {
        $restaurantes = Restaurante::orderBy('nombre')->get();
        $categorias = Categoria::orderBy('nombre')->get();
        $ingredientes = Ingrediente::orderBy('nombre')->get();
        $platillo->load('ingredientes');

        return view('platillos.edit', compact('platillo', 'restaurantes', 'categorias', 'ingredientes'));
    }

    public function update(UpdatePlatilloRequest $request, Platillo $platillo)
    {
        $data = $request->validated();
        $data['disponible'] = $request->boolean('disponible');
        $ingredientes = $data['ingredientes'] ?? [];
        unset($data['ingredientes']);

        $platillo->update($data);
        $platillo->ingredientes()->sync($ingredientes);

        return redirect()
            ->route('platillos.index')
            ->with('success', 'Platillo actualizado correctamente.');
    }

    public function destroy(Platillo $platillo)
    {
        $platillo->delete();

        return redirect()
            ->route('platillos.index')
            ->with('success', 'Platillo eliminado correctamente.');
    }
}
