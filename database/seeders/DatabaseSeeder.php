<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Restaurante;
use App\Models\Categoria;
use App\Models\Ingrediente;
use App\Models\Platillo;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $restaurantes = [
            ['nombre' => 'La Pampa Grill', 'direccion' => 'Av. Roosevelt 123', 'telefono' => '2222-1111', 'descripcion' => 'Carnes a la parrilla.'],
            ['nombre' => 'Sushi Zen',      'direccion' => 'Col. Escalón #45',  'telefono' => '2222-2222', 'descripcion' => 'Cocina japonesa.'],
            ['nombre' => 'Pizza Bella',    'direccion' => 'Bvd. Los Próceres', 'telefono' => '2222-3333', 'descripcion' => 'Pizza artesanal.'],
        ];
        foreach ($restaurantes as $r) Restaurante::create($r);

        $categorias = [
            ['nombre' => 'Entradas',       'descripcion' => 'Aperitivos y entradas.'],
            ['nombre' => 'Platos fuertes', 'descripcion' => 'Plato principal.'],
            ['nombre' => 'Postres',        'descripcion' => 'Dulces y postres.'],
            ['nombre' => 'Bebidas',        'descripcion' => 'Refrescos y bebidas.'],
        ];
        foreach ($categorias as $c) Categoria::create($c);

        $ingredientes = [
            ['nombre' => 'Tomate',   'unidad_medida' => 'g'],
            ['nombre' => 'Queso',    'unidad_medida' => 'g'],
            ['nombre' => 'Harina',   'unidad_medida' => 'g'],
            ['nombre' => 'Arroz',    'unidad_medida' => 'g'],
            ['nombre' => 'Pollo',    'unidad_medida' => 'g'],
            ['nombre' => 'Lechuga',  'unidad_medida' => 'g'],
            ['nombre' => 'Salmón',   'unidad_medida' => 'g'],
            ['nombre' => 'Chocolate','unidad_medida' => 'g'],
        ];
        foreach ($ingredientes as $i) Ingrediente::create($i);

        $platillos = [
            ['restaurante_id' => 1, 'categoria_id' => 2, 'nombre' => 'Lomo a la parrilla', 'descripcion' => 'Corte premium 12oz.', 'precio' => 18.50, 'ings' => [5]],
            ['restaurante_id' => 1, 'categoria_id' => 1, 'nombre' => 'Ensalada César',     'descripcion' => 'Lechuga, queso, crutones.', 'precio' => 7.25, 'ings' => [2,6]],
            ['restaurante_id' => 2, 'categoria_id' => 2, 'nombre' => 'Sushi Salmón Roll',  'descripcion' => '8 piezas.', 'precio' => 12.75, 'ings' => [4,7]],
            ['restaurante_id' => 3, 'categoria_id' => 2, 'nombre' => 'Pizza Margherita',   'descripcion' => 'Tomate y queso.', 'precio' => 9.99, 'ings' => [1,2,3]],
            ['restaurante_id' => 3, 'categoria_id' => 3, 'nombre' => 'Brownie',            'descripcion' => 'Con helado.', 'precio' => 4.50, 'ings' => [8]],
        ];
        foreach ($platillos as $p) {
            $ings = $p['ings']; unset($p['ings']);
            $platillo = Platillo::create($p);
            $sync = [];
            foreach ($ings as $id) $sync[$id] = ['cantidad' => rand(50, 300)];
            $platillo->ingredientes()->sync($sync);
        }
    }
}
