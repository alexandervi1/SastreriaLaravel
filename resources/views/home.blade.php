@extends('layouts.app')

@section('title', 'Sastrería de gala a medida')
@section('meta_description', 'Sastrería de gala a medida en Riobamba para caballero, dama y niño. Elige la prenda y la tela, toma tus medidas y recibe una pieza hecha para ti.')
@section('og_title', $negocio['nombre'])

@section('content')
@php
    $diasNombres = [1 => 'lunes', 2 => 'martes', 3 => 'miércoles', 4 => 'jueves', 5 => 'viernes', 6 => 'sábado', 7 => 'domingo'];
    $dias = array_values(array_map(fn ($d) => $diasNombres[$d] ?? $d, \App\Models\Configuracion::obtenerDiasTaller()));
    $diasTexto = count($dias) > 1
        ? ucfirst($dias[0]) . ' a ' . $dias[count($dias) - 1]
        : ucfirst($dias[0] ?? '');
    $horario = \App\Models\Configuracion::obtenerHoraInicio() . ' – ' . \App\Models\Configuracion::obtenerHoraFin();

    $piezaHero = $destacados->firstWhere('tipo_prenda', 'terno_2p') ?? $destacados->first();
    $imagenHero = $piezaHero?->imagen_url ?? 'img/placeholder.svg';

    /* Conserva el filtro contrario al cambiar uno, para no perder el contexto. */
    $urlFiltro = function (array $cambios) use ($publicoActual, $tipoActual) {
        $params = array_filter(array_merge([
            'buscar' => request('buscar'),
            'publico' => $publicoActual,
            'tipo_prenda' => $tipoActual,
        ], $cambios));

        return route('home', $params) . '#catalogo';
    };
@endphp

<section class="hero">
    <div class="hero__copy">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('img/negocio/colibri-icono-oro.svg') }}" alt="" class="hero-bird" aria-hidden="true">
            <span class="eyebrow">Sastrería de gala · Riobamba</span>
        </div>

        <h1 class="hero__title">Tu noche, <em>a medida.</em></h1>

        <p class="hero__lead">
            Lo que no se ve es lo que da forma. Elegimos contigo la prenda y la tela,
            tomamos tus medidas y cosemos una pieza que solo te pertenece.
        </p>

        <div class="hero__actions">
            <a href="{{ route('citas.create') }}" class="btn btn-primary btn-lg px-4">Reservar cita de medidas</a>
            <a href="{{ route('catalogo') }}" class="btn btn-outline-gold btn-lg px-4">Ver modelos</a>
        </div>

        <div class="hero__meta">
            <span><i class="fas fa-clock" aria-hidden="true"></i> {{ $diasTexto }}, {{ $horario }}</span>
            <span><i class="fas fa-location-dot" aria-hidden="true"></i> {{ $negocio['direccion'] ?: 'Riobamba, Ecuador' }}</span>
        </div>
    </div>

    <div class="hero-frame">
        <img src="{{ asset($imagenHero) }}" alt="{{ $piezaHero?->nombre ?? 'Pieza confeccionada a medida' }}">
        <span class="hero-frame__caption">{{ $piezaHero?->nombre ?? 'Confección a medida' }}</span>
    </div>
</section>

@if($destacados->isNotEmpty())
    <section class="mb-5 pb-4">
        <div class="section-head">
            <div>
                <span class="eyebrow">Selección del taller</span>
                <h2 class="section-head__title">Piezas destacadas</h2>
            </div>
            <a href="{{ route('catalogo') }}" class="link-arrow">
                Todo el catálogo <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach($destacados as $producto)
                <div class="col-6 col-lg-3">
                    @include('partials.pieza-card', ['producto' => $producto, 'mostrarPrecio' => false])
                </div>
            @endforeach
        </div>
    </section>
@endif

<section class="mb-5 pb-4" id="catalogo">
    <div class="section-head">
        <div>
            <span class="eyebrow">Catálogo</span>
            <h2 class="section-head__title">
                @if(request()->filled('buscar'))
                    Resultados para «{{ request('buscar') }}»
                @else
                    Encuentra tu prenda
                @endif
            </h2>
            <p class="section-head__lead">Filtra por público y por corte; el resto lo afinamos contigo en el taller.</p>
        </div>

        <form action="{{ route('home') }}#catalogo" method="GET" class="d-flex gap-2" style="min-width: min(100%, 300px);">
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

    <div class="row g-4">
        @forelse($productos as $producto)
            <div class="col-6 col-lg-4 col-xl-3">
                @include('partials.pieza-card', ['producto' => $producto, 'mostrarPrecio' => false])
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="eyebrow mb-2">Sin resultados</p>
                <p class="text-muted mb-3">No encontramos modelos con ese filtro.</p>
                <a href="{{ route('home') }}#catalogo" class="btn btn-outline-gold">Quitar filtros</a>
            </div>
        @endforelse
    </div>
</section>

<section class="mb-5 pb-4" id="telas">
    <div class="section-head">
        <div>
            <span class="eyebrow">Materia prima</span>
            <h2 class="section-head__title">Telas</h2>
            <p class="section-head__lead">Lanas frías, mezclas y lino. El recargo de cada tela se suma a la hechura en la ficha.</p>
        </div>
        <a href="{{ route('ayuda') }}" class="link-arrow">
            Cómo elegir una tela <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    </div>

    <div class="row g-3">
        @forelse($telas as $tela)
            <div class="col-sm-6 col-lg-4">
                <div class="tela-card">
                    <h3 class="tela-card__name">{{ $tela->nombre }}</h3>
                    <p class="tela-card__meta">{{ $tela->composicion ?: 'Composición a consultar' }}</p>
                    @if($tela->color)
                        <p class="tela-card__meta">Color {{ $tela->color }}</p>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">Las telas se muestran al elegir un modelo.</p></div>
        @endforelse
    </div>
</section>

<section class="mb-5 pb-4" id="a-medida">
    <div class="section-head">
        <div>
            <span class="eyebrow">El proceso</span>
            <h2 class="section-head__title">Así funciona tu prenda a medida</h2>
        </div>
    </div>

    <div class="steps">
        @foreach([
            ['Eliges la prenda y la tela', 'Escoge el corte, el público y la tela en la ficha.'],
            ['Tomamos tus medidas', 'En el taller o en tu casa, con cita previa.'],
            ['Prueba con hilvanes', 'Ajustamos la prenda contigo antes de la costura final.'],
            ['Entrega', 'Retiras en el taller o coordinamos la entrega.'],
        ] as $i => $paso)
            <div class="step">
                <div class="step__num">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</div>
                <h3 class="step__title">{{ $paso[0] }}</h3>
                <p class="step__text">{{ $paso[1] }}</p>
            </div>
        @endforeach
    </div>
</section>

<section class="closing-band">
    <div>
        <span class="eyebrow">Visítanos</span>
        <h2 class="closing-band__title">Te esperamos en el taller</h2>
        <ul class="closing-band__list">
            <li><i class="fas fa-location-dot" aria-hidden="true"></i>{{ $negocio['direccion'] ?: 'Dirección pendiente de configurar' }}</li>
            <li><i class="fas fa-clock" aria-hidden="true"></i>{{ $diasTexto }}, {{ $horario }}</li>
            <li><i class="fas fa-phone" aria-hidden="true"></i>{{ $negocio['telefono'] ?: 'Teléfono pendiente de configurar' }}</li>
        </ul>
    </div>
    <div>
        <a href="{{ route('citas.create') }}" class="btn btn-primary btn-lg px-4">Reservar una cita</a>
    </div>
</section>
@endsection
