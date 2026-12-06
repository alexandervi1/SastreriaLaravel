@extends('layouts.app')

@section('title', 'Mis pedidos')

@section('content')
<div class="section-head">
    <div>
        <span class="eyebrow">Historial</span>
        <h1 class="section-head__title">Mis pedidos</h1>
        @if($pedidos->isNotEmpty())
            <p class="section-head__lead">El estado avanza cuando el taller confirma, cose y entrega. Te avisamos por WhatsApp.</p>
        @endif
    </div>

    @if($pedidos->isNotEmpty())
        <a href="{{ route('catalogo') }}" class="link-arrow">
            Seguir mirando <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    @endif
</div>

@if($pedidos->isEmpty())
    <div class="empty-state">
        <span class="eyebrow">Sin pedidos</span>
        <h2 class="empty-state__title">Todavía no encargaste nada</h2>
        <p class="mb-4">Cuando confirmes tu primera pieza aparecerá aquí, con su estado de confección y su recibo.</p>
        <a href="{{ route('catalogo') }}" class="btn btn-primary btn-lg px-4">Ver el catálogo</a>
    </div>
@else
    <div class="row g-4">
        @foreach($pedidos as $pedido)
            <div class="col-12 col-md-6 col-xl-4">
                <article class="order-card">
                    <div class="order-card__head">
                        <span class="order-card__id">Pedido #{{ str_pad($pedido->pedido_id, 5, '0', STR_PAD_LEFT) }}</span>
                        @include('partials.estado-pedido', ['estado' => $pedido->estado])
                    </div>

                    <div>
                        <div class="order-card__total">${{ number_format((float) $pedido->total, 2) }}</div>
                        <p class="order-card__date mb-0">
                            {{ $pedido->fecha_pedido->format('d/m/Y · H:i') }} ·
                            {{ $pedido->lineas->count() }} {{ \Illuminate\Support\Str::plural('línea', $pedido->lineas->count()) }}
                        </p>
                    </div>

                    <ul class="order-card__lines">
                        @foreach($pedido->lineas->take(3) as $linea)
                            <li>
                                <span>
                                    {{ $linea->producto_nombre }}
                                    @if($linea->talla) · {{ $linea->talla }}@endif
                                </span>
                                <span>{{ $linea->cantidad }} u.</span>
                            </li>
                        @endforeach

                        @if($pedido->lineas->count() > 3)
                            <li>
                                <span>y {{ $pedido->lineas->count() - 3 }} más</span>
                                <span></span>
                            </li>
                        @endif
                    </ul>

                    <div class="order-card__foot">
                        <a href="{{ route('pedidos.show', $pedido->pedido_id) }}" class="link-arrow">
                            Ver detalle <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </a>
                    </div>
                </article>
            </div>
        @endforeach
    </div>
@endif
@endsection
