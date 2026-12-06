@extends('layouts.app')

@section('title', 'Catálogo')
@section('meta_description', 'Catálogo de prendas a medida de Entretela: ternos, sacos, abrigos, chalecos, pantalones y faldas para caballero, dama y niño.')

@section('content')
@php
    $urlFiltro = function (array $cambios) use ($publicoActual, $tipoActual) {
        $params = array_filter(array_merge([
            'buscar' => request('buscar'),
            'publico' => $publicoActual,
            'tipo_prenda' => $tipoActual,
        ], $cambios));

        return route('catalogo', $params);
    };

    $total = $productos->count();
@endphp

<div class="section-head">
    <div>
        <span class="eyebrow">Hecho para ti</span>
        <h1 class="section-head__title">Catálogo</h1>
        <p class="section-head__lead">
            Cada pieza se corta y se cose a tu medida. Filtra por público y por corte para acotar.
        </p>
    </div>

    <form action="{{ route('catalogo') }}" method="GET" class="d-flex gap-2" style="min-width: min(100%, 300px);">
        @if($publicoActual)
            <input type="hidden" name="publico" value="{{ $publicoActual }}">
        @endif
        @if($tipoActual)
            <input type="hidden" name="tipo_prenda" value="{{ $tipoActual }}">
        @endif
        <input type="search" name="buscar" value="{{ request('buscar') }}" class="form-control" placeholder="Buscar un modelo…" aria-label="Buscar un modelo">
        <button class="btn btn-outline-gold px-3" type="submit" aria-label="Buscar">
            <i class="fas fa-search" aria-hidden="true"></i>
        </button>
    </form>
</div>

<div class="filter-bar">
    <div class="filter-bar__row mb-2">
        <span class="filter-bar__label">Público</span>
        <a class="chip {{ $publicoActual ? '' : 'is-active' }}" href="{{ $urlFiltro(['publico' => null]) }}">Todos</a>
        @foreach(\App\Models\Producto::PUBLICOS as $clave => $etiqueta)
            <a class="chip {{ $publicoActual === $clave ? 'is-active' : '' }}" href="{{ $urlFiltro(['publico' => $clave]) }}">{{ $etiqueta }}</a>
        @endforeach
    </div>

    <div class="filter-bar__row">
        <span class="filter-bar__label">Prenda</span>
        <a class="chip {{ $tipoActual ? '' : 'is-active' }}" href="{{ $urlFiltro(['tipo_prenda' => null]) }}">Todas</a>
        @foreach(\App\Models\Producto::TIPOS_PRENDA as $clave => $etiqueta)
            <a class="chip {{ $tipoActual === $clave ? 'is-active' : '' }}" href="{{ $urlFiltro(['tipo_prenda' => $clave]) }}">{{ $etiqueta }}</a>
        @endforeach
    </div>
</div>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="mb-0 small text-muted">
        {{ $total }} {{ $total === 1 ? 'pieza' : 'piezas' }}
        @if($publicoActual)
            · {{ \App\Models\Producto::PUBLICOS[$publicoActual] }}
        @endif
        @if($tipoActual)
            · {{ \App\Models\Producto::TIPOS_PRENDA[$tipoActual] }}
        @endif
    </p>

    @if($publicoActual || $tipoActual || request()->filled('buscar'))
        <a href="{{ route('catalogo') }}" class="small text-gold">Quitar filtros</a>
    @endif
</div>

<div class="row g-4">
    @forelse($productos as $producto)
        <div class="col-6 col-lg-4 col-xl-3">
            @include('partials.pieza-card', ['producto' => $producto, 'mostrarPrecio' => true])
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <p class="eyebrow mb-2">Sin resultados</p>
            <p class="text-muted mb-3">No encontramos modelos con ese filtro.</p>
            <a href="{{ route('catalogo') }}" class="btn btn-outline-gold">Ver todo el catálogo</a>
        </div>
    @endforelse
</div>
@endsection
