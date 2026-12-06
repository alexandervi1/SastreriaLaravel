@extends('layouts.app')

@section('title', $producto->nombre)
@section('meta_description', \Illuminate\Support\Str::limit($producto->descripcion ?? 'Terno de gala en la sastrería.', 155))
@section('og_title', $producto->nombre)
@section('og_image', asset($producto->imagen_url ?? 'img/placeholder.svg'))

@section('content')
@php
    $precioBase = (float) ($producto->precio_medida ?? $producto->precio);
    $stockDisponible = (int) $variantes->sum('stock');
    $sinCompra = $variantes->isEmpty() && ! $producto->vende_a_medida;
@endphp

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Inicio</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalogo', array_filter(['publico' => $producto->publico])) }}">{{ $producto->publico_label }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalogo', array_filter(['tipo_prenda' => $producto->tipo_prenda])) }}">{{ $producto->tipo_prenda_label }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ $producto->nombre }}</li>
    </ol>
</nav>

<div class="pdp">
    {{-- ── Galería ──────────────────────────────────────────────────────── --}}
    <div class="pdp__gallery">
        <div class="pdp__stage">
            <img id="imagen-principal"
                 src="{{ asset($producto->imagen_url ?? 'img/placeholder.svg') }}"
                 alt="{{ $producto->nombre }}">

            @if($sinCompra)
                <div class="sold-out"><span>Agotado</span></div>
            @endif
        </div>

        @if($imagenes->isNotEmpty())
            <div class="pdp__thumbs">
                <button type="button" class="pdp__thumb is-active" data-src="{{ asset($producto->imagen_url ?? 'img/placeholder.svg') }}" aria-label="Ver imagen principal">
                    <img src="{{ asset($producto->imagen_url ?? 'img/placeholder.svg') }}" alt="">
                </button>
                @foreach($imagenes as $imagen)
                    <button type="button" class="pdp__thumb" data-src="{{ asset($imagen->url) }}" aria-label="Ver {{ $imagen->alt }}">
                        <img src="{{ asset($imagen->url) }}" alt="">
                    </button>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── Ficha ────────────────────────────────────────────────────────── --}}
    <div class="pdp__info">
        <div class="pdp__kicker">
            @if($producto->categoria)
                <span class="tag tag--gold">{{ $producto->categoria->nombre }}</span>
            @endif
            <span class="tag">{{ $producto->tipo_prenda_label }}</span>
            <span class="tag">{{ $producto->publico_label }}</span>
        </div>

        <h1 class="pdp__title">{{ $producto->nombre }}</h1>

        <div class="pdp__price">
            <div>
                <span class="eyebrow">{{ $producto->vende_a_medida ? 'Hechura desde' : 'Precio' }}</span>
                <div class="pdp__price-value">${{ number_format($precioBase, 2) }}</div>
            </div>
            <p class="pdp__price-note mb-0">
                @if($producto->vende_a_medida)
                    La tela se suma aparte; el IVA se calcula al confirmar el pedido.
                @else
                    Impuestos calculados al confirmar el pedido.
                @endif
            </p>
        </div>

        @if($producto->descripcion)
            <p class="pdp__desc">{{ $producto->descripcion }}</p>
        @endif

        <dl class="spec">
            <div class="spec__row">
                <dt class="spec__key">Tipo de prenda</dt>
                <dd class="spec__val">{{ $producto->tipo_prenda_label }}</dd>
            </div>
            <div class="spec__row">
                <dt class="spec__key">Público</dt>
                <dd class="spec__val">{{ $producto->publico_label }}</dd>
            </div>
            @if($producto->vende_a_medida && $producto->dias_confeccion)
                <div class="spec__row">
                    <dt class="spec__key">Confección</dt>
                    <dd class="spec__val">{{ $producto->dias_confeccion }} días hábiles</dd>
                </div>
            @endif
            <div class="spec__row">
                <dt class="spec__key">Hechura</dt>
                <dd class="spec__val">Corte y costura en el taller</dd>
            </div>
        </dl>

        {{-- ── Panel de compra ──────────────────────────────────────────── --}}
        <div class="buy-panel mt-4">
            @php($mostrarPestanas = $ventaPorTalla && $producto->vende_a_medida)

            @if($mostrarPestanas)
                <ul class="nav nav-pills nav-fill mb-4" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-talla" type="button" role="tab">Por talla</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-medida" type="button" role="tab">A medida</button>
                    </li>
                </ul>
            @endif

            <div class="tab-content">
                @if($ventaPorTalla)
                    <div class="tab-pane fade {{ $mostrarPestanas ? '' : 'show active' }}" id="tab-talla" role="tabpanel">
                        @if($variantes->isNotEmpty())
                            <h2 class="buy-panel__title">Elige tu talla</h2>
                            <p class="buy-panel__hint">{{ $stockDisponible }} unidades disponibles en {{ $variantes->count() }} {{ $variantes->count() === 1 ? 'variante' : 'variantes' }}.</p>

                            @auth
                                @if(auth()->user()->esCliente())
                                    <form action="{{ route('carrito.agregar') }}" method="POST">
                                        @csrf

                                        <label class="form-label d-block">Talla y color</label>
                                        <div class="option-list mb-3">
                                            @foreach($variantes as $variante)
                                                <input type="radio" class="btn-check" name="variante_id"
                                                       id="variante-{{ $variante->variante_id }}"
                                                       value="{{ $variante->variante_id }}"
                                                       {{ $loop->first ? 'checked' : '' }} required>
                                                <label class="option" for="variante-{{ $variante->variante_id }}">
                                                    <span>
                                                        <span class="option__name">Talla {{ $variante->talla }}</span>
                                                        @if($variante->color)
                                                            <span class="option__meta"> · {{ $variante->color }}</span>
                                                        @endif
                                                    </span>
                                                    <span class="option__meta">{{ $variante->stock }} disp.</span>
                                                </label>
                                            @endforeach
                                        </div>

                                        <label class="form-label d-block" for="cantidad_input">Cantidad</label>
                                        <div class="input-group mb-3" style="max-width: 170px;">
                                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('cantidad_input').stepDown()" aria-label="Quitar una unidad"><i class="fas fa-minus" aria-hidden="true"></i></button>
                                            <input type="number" name="cantidad" id="cantidad_input" class="form-control text-center" value="1" min="1" max="{{ $variantes->max('stock') }}">
                                            <button class="btn btn-outline-secondary" type="button" onclick="document.getElementById('cantidad_input').stepUp()" aria-label="Añadir una unidad"><i class="fas fa-plus" aria-hidden="true"></i></button>
                                        </div>

                                        <button type="submit" class="btn btn-primary btn-lg w-100">
                                            <i class="fas fa-bag-shopping me-2" aria-hidden="true"></i> Agregar al carrito
                                        </button>
                                    </form>
                                @else
                                    <p class="buy-panel__note mb-0">Estás en modo administrador; la compra está deshabilitada.</p>
                                @endif
                            @else
                                <p class="buy-panel__hint">Inicia sesión para reservar tu talla.</p>
                                <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Iniciar sesión</a>
                                <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">Crear cuenta</a>
                            @endauth
                        @else
                            <h2 class="buy-panel__title">Sin stock por talla</h2>
                            <p class="buy-panel__hint mb-0">Escríbenos y te avisamos cuando vuelva a entrar, o encárgalo a medida.</p>
                        @endif
                    </div>
                @endif

                @if($producto->vende_a_medida)
                    <div class="tab-pane fade {{ $mostrarPestanas ? '' : 'show active' }}" id="tab-medida" role="tabpanel">
                        @auth
                            @if(auth()->user()->esCliente())
                                <h2 class="buy-panel__title">Configura tu encargo</h2>
                                <p class="buy-panel__hint">Elige la tela y el perfil de medidas.</p>

                                <form action="{{ route('carrito.agregar') }}" method="POST" id="form-medida">
                                    @csrf
                                    <input type="hidden" name="tipo" value="medida">
                                    <input type="hidden" name="producto_id" value="{{ $producto->producto_id }}">
                                    <input type="hidden" name="cantidad" value="1">

                                    <label class="form-label d-block">Tela</label>
                                    <div class="option-list mb-3">
                                        @forelse($telas as $tela)
                                            <input type="radio" class="btn-check tela-radio" name="tela_id"
                                                   id="tela-{{ $tela->tela_id }}" value="{{ $tela->tela_id }}"
                                                   data-recargo="{{ (float) $tela->recargo }}"
                                                   {{ $loop->first ? 'checked' : '' }} required>
                                            <label class="option" for="tela-{{ $tela->tela_id }}">
                                                <span>
                                                    <span class="option__name">{{ $tela->nombre }}</span>
                                                    @if($tela->composicion)
                                                        <span class="option__meta">{{ $tela->composicion }}</span>
                                                    @endif
                                                    <span class="option__meta">Recargo: ${{ number_format((float) $tela->recargo, 2) }}</span>
                                                </span>
                                            </label>
                                        @empty
                                            <p class="option__meta mb-0">No hay telas disponibles. Consulta en el taller.</p>
                                        @endforelse
                                    </div>

                                    <label class="form-label d-block" for="medida_id">Medidas</label>
                                    <select name="medida_id" id="medida_id" class="form-select mb-3" required>
                                        <option value="">Elige un perfil…</option>
                                        @foreach($medidas as $medida)
                                            <option value="{{ $medida->medida_id }}" {{ $medida->tieneMedidasMinimas($producto->tipo_prenda) ? '' : 'disabled' }}>
                                                {{ $medida->nombre }}{{ $medida->tieneMedidasMinimas($producto->tipo_prenda) ? '' : ' (incompleto)' }}
                                            </option>
                                        @endforeach
                                        <option value="taller">Tomar mis medidas en el taller</option>
                                    </select>

                                    <label class="form-label d-block" for="notas">Notas</label>
                                    <textarea name="notas" id="notas" class="form-control mb-3" rows="2" maxlength="500" placeholder="Solapa de pico, forro bordó…"></textarea>

                                    <div class="buy-summary">
                                        <div class="buy-summary__row">
                                            <span>Hechura</span>
                                            <span>$<span id="hechura-medida">{{ number_format($precioBase, 2) }}</span></span>
                                        </div>
                                        <div class="buy-summary__row">
                                            <span>Tela</span>
                                            <span>+ $<span id="tela-medida">0.00</span></span>
                                        </div>
                                        <div class="buy-summary__row buy-summary__row--total">
                                            <span>Subtotal</span>
                                            <span>$<span id="precio-medida">0.00</span></span>
                                        </div>
                                    </div>

                                    <p class="buy-panel__note">
                                        Antes de IVA; se calcula al confirmar.
                                        @if($fechaEstimada)
                                            <br>Entrega estimada: desde el {{ $fechaEstimada->format('d/m/Y') }}.
                                        @endif
                                    </p>

                                    <button type="submit" class="btn btn-primary btn-lg w-100 mt-2" {{ $telas->isEmpty() ? 'disabled' : '' }}>
                                        <i class="fas fa-scissors me-2" aria-hidden="true"></i> Encargar a medida
                                    </button>
                                </form>
                            @else
                                <p class="buy-panel__note mb-0">Estás en modo administrador; la compra está deshabilitada.</p>
                            @endif
                        @else
                            <p class="buy-panel__hint">Inicia sesión para encargar un terno a medida.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 mb-2">Iniciar sesión</a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary w-100">Crear cuenta</a>
                        @endauth
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<section class="closing-band mt-5">
    <div>
        <span class="eyebrow">Antes de encargar</span>
        <h2 class="closing-band__title">¿Dudas con la tela o el corte?</h2>
        <ul class="closing-band__list">
            <li><i class="fas fa-ruler-combined" aria-hidden="true"></i>Toma de medidas en el taller o a domicilio</li>
            <li><i class="fas fa-comments" aria-hidden="true"></i>Asesoría de tela sin compromiso</li>
            <li><i class="fas fa-shirt" aria-hidden="true"></i>Prueba con hilvanes antes de la costura final</li>
        </ul>
    </div>
    <div>
        <a href="{{ route('citas.create') }}" class="btn btn-primary btn-lg px-4">Reservar cita de medidas</a>
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    const base = {{ (float) ($producto->precio_medida ?? 0) }};
    const salida = document.getElementById('precio-medida');

    if (salida) {
        const salidaTela = document.getElementById('tela-medida');
        const radios = document.querySelectorAll('.tela-radio');

        const pintar = () => {
            let recargo = 0;
            radios.forEach(r => { if (r.checked) recargo = parseFloat(r.dataset.recargo || '0'); });
            if (salidaTela) salidaTela.textContent = recargo.toFixed(2);
            salida.textContent = (base + recargo).toFixed(2);
        };

        radios.forEach(r => r.addEventListener('change', pintar));
        pintar();
    }

    const principal = document.getElementById('imagen-principal');
    const thumbs = document.querySelectorAll('.pdp__thumb');

    thumbs.forEach(btn => {
        btn.addEventListener('click', () => {
            if (principal) principal.src = btn.dataset.src;
            thumbs.forEach(t => t.classList.remove('is-active'));
            btn.classList.add('is-active');
        });
    });
})();
</script>
@endpush
