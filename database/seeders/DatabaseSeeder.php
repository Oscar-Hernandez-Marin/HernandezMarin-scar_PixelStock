<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producte;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'oscar-',
            'email' => 'e.ohernandezm@ies-sabadell.cat',
            'password' => 'super3',
        ]);

        $this->call(CategoriaSeeder::class);
        $this->call(ProducteSeeder::class);
        Categoria::factory(4)->create();
        Producte::factory(30)->create();
    }
}
