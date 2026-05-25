<?php

namespace App\Http\Controllers;

use App\Models\Restaurante;
use App\Models\Categoria;
use App\Models\Platillo;
use App\Models\Ingrediente;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'restaurantes' => Restaurante::count(),
            'categorias'   => Categoria::count(),
            'platillos'    => Platillo::count(),
            'ingredientes' => Ingrediente::count(),
        ];

        // Query Builder: top 5 platillos por precio
        $topPlatillos = DB::table('platillos')
            ->join('restaurantes', 'platillos.restaurante_id', '=', 'restaurantes.id')
            ->join('categorias', 'platillos.categoria_id', '=', 'categorias.id')
            ->select(
                'platillos.id',
                'platillos.nombre',
                'platillos.precio',
                'restaurantes.nombre as restaurante',
                'categorias.nombre as categoria'
            )
            ->where('platillos.disponible', true)
            ->orderByDesc('platillos.precio')
            ->limit(5)
            ->get();

        return view('home', compact('stats', 'topPlatillos'));
    }
}
