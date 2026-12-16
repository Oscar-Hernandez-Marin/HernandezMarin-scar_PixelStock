<?php

namespace App\Http\Controllers;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProducteController extends Controller
{
    public function index()
    {
        $productes = Producte::orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes'));
    }

    public function perPlataforma(Plataforma $plataforma)
    {
        $productes = Producte::with('categoria')->where('plataforma', $plataforma)->orderBy('nom')->get();
        $plataformes = Plataforma::cases();

        return view('productes.index', compact('productes', 'plataformes', 'plataforma'));
    }

    public function create()
    {
        return view('productes.create', ['plataformes' => Plataforma::cases(), 'categories' => Categoria::all()]);
    }

    public function store(Request $request)
    {

        $request->merge([
            'sku' => strtoupper($request->input('sku')),
        ]);

        $validated = $request->validate([
            'sku' => 'required|string|max:12|regex:/^[A-Z]+-\d{4}$/|unique:productes,sku',            'nom' => 'required|max:80',
            'plataforma' => ['required', Rule::enum(Plataforma::class)],
            'preu_venda' => 'required|numeric|decimal:0,2|min:0|max:999.99',
            'categoria_id' => 'required|exists:categories,id',
        ], [
            'sku.regex' => "El format de SKU no es correcte. Ha de ser per exemple: TEXT-0000.",
            'preu_venda.required' => "Es obligatori posar preu_venda",
        ]);
        Producte::create($validated);
        return redirect()->route('productes.index')
            ->with('success', 'Producte creat');
    }
}
