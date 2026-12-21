{{-- PLANTILLA DE FITXA: mostra un sol objecte. El controlador li passa $element --}}
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">{{ $producte->nom }}</h1>

    @if( !$producte->actiu) <h2>Inactiu</h2> @endif

    <div class="card mb-3">
        <div class="card-body">
            <dl class="row mb-0">
                <dt class="col-sm-3">SKU</dt>
                <dd class="col-sm-9">{{ $producte->sku }}</dd>
                <dt class="col-sm-3">Plataforma</dt>
                <dd class="col-sm-9">{{ $producte->plataforma }}</dd>
                <dt class="col-sm-3">Preu Venda</dt>
                <dd class="col-sm-9">{{ $producte->preu_venda }}</dd>
                <dt class="col-sm-3">Categoria</dt>
                <dd class="col-sm-9">{{ $categoria->nom }}</dd>
            </dl>
        </div>
    </div>

    {{-- Accions: un enllaç amb aspecte de botó per cada ruta --}}
    <a href="{{ route('productes.edit', $producte) }}" class="btn btn-primary">Editar</a>
    @if($producte->actiu) <a href="{{ route('productes.desactivar', $producte) }}" class="btn btn-danger">Desactivar</a>
    @else <a href="{{ route('productes.reactivar', $producte) }}" class="btn btn-primary">Activar</a> @endif
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Tornar</a>
@endsection
