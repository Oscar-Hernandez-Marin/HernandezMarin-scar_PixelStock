<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;use League\Uri\Http;

class CategoriaController extends Controller{

    public function index()
    {
        $categories = Categoria::withCount('productes')->orderBy('nom')->get();
        return view('categories.index', compact('categories'));
    }
}
