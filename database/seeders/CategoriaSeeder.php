<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run ()
    {
        $categories = [
            'Videojocs',
            'Consoles',
            'Comandaments',
            'Accessoris',
            'Cables i alimentadors',
            'Targetes de memòria',
            'Recanvis',
            'Edicions de col·leccionista',
            'Packs',
            'Merchandising',
        ];
        foreach ($categories as $categoria) {
            Categoria::create(['nom' => $categoria]);
        }
    }
}
