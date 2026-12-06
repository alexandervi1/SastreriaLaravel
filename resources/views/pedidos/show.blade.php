@extends('layouts.app')

@section('title', 'Pedido #' . $pedido->pedido_id)

@section('content')
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('pedidos.index') }}">Mis pedidos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pedido #{{ str_pad($pedido->pedido_id, 5, '0', STR_PAD_LEFT) }}</li>
    </ol>
</nav>

<div class="section-head">
    <div>
        <span class="eyebrow">Pedido #{{ str_pad($pedido->pedido_id, 5, '0', STR_PAD_LEFT) }}</span>
        <h1 class="section-head__title">Detalle del pedido</h1>
        <p class="section-head__lead">
            Confirmado el {{ $pedido->fecha_pedido->format('d/m/Y') }} a las {{ $pedido->fecha_pedido->format('H:i') }}.
        </p>
    </div>

    @include('partials.estado-pedido', ['estado' => $pedido->estado])
</div>

<div class="cart">
    <div>
        <div class="cart-lines">
            @foreach($pedido->lineas as $linea)
                <article class="cart-line">
                    @if($linea->producto)
                        <a href="{{ route('productos.show', $linea->producto->slug) }}" class="cart-line__media" aria-hidden="true" tabindex="-1">
                            <img src="{{ asset($linea->producto->imagen_url ?? 'img/placeholder.svg') }}" alt="" loading="lazy">
                        </a>
                    @else
                        <span class="cart-line__media"></span>
                    @endif

                    <div class="cart-line__body">
                        <h2 class="cart-line__title">{{ $linea->producto_nombre }}</h2>

                        <p class="cart-line__meta">
                            @if($linea->tipo === 'medida')
                                A medida
                                @if($linea->tela_nombre) · {{ $linea->tela_nombre }}@endif
                                @if($linea->requiere_cita) · Medidas en el taller @endif
                            @else
                                @if($linea->talla) Talla {{ $linea->talla }}@endif
                                @if($linea->color) · {{ $linea->color }}@endif
                            @endif
                        </p>

                        @if($linea->tipo === 'medida' && (float) $linea->precio_tela > 0)
                            <p class="cart-line__breakdown">
                                Hechura ${{ number_format((float) $linea->precio_hechura, 2) }}
                                + tela ${{ number_format((float) $linea->precio_tela, 2) }}
                            </p>
                        @endif

                        @if($linea->notas)
                            <p class="cart-line__breakdown">Nota: {{ $linea->notas }}</p>
                        @endif

                        <div class="cart-line__controls">
                            <span class="cart-line__meta">{{ $linea->cantidad }} {{ $linea->cantidad === 1 ? 'unidad' : 'unidades' }}</span>
                        </div>
                    </div>

                    <div class="cart-line__amount">
                        <span class="cart-line__price">${{ number_format((float) $linea->subtotal, 2) }}</span>
                        <span class="cart-line__unit">${{ number_format((float) $linea->precio_unitario, 2) }} c/u</span>
                    </div>
                </article>
            @endforeach
        </div>

        <dl class="spec mt-4">
            <div class="spec__row">
                <dt class="spec__key">Comprobante</dt>
                <dd class="spec__val">{{ $pedido->numero_comprobante ?: 'Pendiente de emisión' }}</dd>
            </div>
            <div class="spec__row">
                <dt class="spec__key">Entrega</dt>
                <dd class="spec__val">
                    {{ $pedido->metodo_entrega === 'envio' ? 'Envío a domicilio' : 'Retiro en el taller' }}
                </dd>
            </div>
            @if($pedido->metodo_entrega === 'envio' && $pedido->direccion_envio)
                <div class="spec__row">
                    <dt class="spec__key">Dirección</dt>
                    <dd class="spec__val">{{ $pedido->direccion_envio }}</dd>
                </div>
            @endif
            @if($pedido->fecha_entrega_estimada)
                <div class="spec__row">
                    <dt class="spec__key">Entrega estimada</dt>
                    <dd class="spec__val">{{ $pedido->fecha_entrega_estimada->format('d/m/Y') }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <aside>
        <div class="buy-panel">
            <h2 class="buy-panel__title">Importes</h2>
            <p class="buy-panel__hint">El pago se coordina por WhatsApp o transferencia.</p>

            <div class="buy-summary">
                <div class="buy-summary__row">
                    <span>Subtotal</span>
                    <span>${{ number_format((float) $pedido->subtotal, 2) }}</span>
                </div>
                <div class="buy-summary__row">
                    <span>IVA {{ (float) $pedido->iva_pct }}%</span>
                    <span>${{ number_format((float) $pedido->iva, 2) }}</span>
                </div>
                <div class="buy-summary__row buy-summary__row--total">
                    <span>Total</span>
                    <span>${{ number_format((float) $pedido->total, 2) }}</span>
                </div>
            </div>

            <div class="d-grid gap-2">
                @if($pedido->lineas->contains('requiere_cita', true) && $pedido->estado !== \App\Models\Pedido::ESTADO_CANCELADO)
                    <a href="{{ route('citas.create', ['tipo' => 'medidas', 'pedido_id' => $pedido->pedido_id]) }}" class="btn btn-primary">
                        <i class="fas fa-calendar-plus me-2" aria-hidden="true"></i> Agenda tu cita de medidas
                    </a>
                @endif

                @if($pedido->estado === \App\Models\Pedido::ESTADO_EN_CONFECCION)
                    <a href="{{ route('citas.create', ['tipo' => 'prueba', 'pedido_id' => $pedido->pedido_id]) }}" class="btn btn-outline-gold">
                        <i class="fas fa-ruler me-2" aria-hidden="true"></i> Agendar prueba
                    </a>
                @endif

                @php
                    $waPago = \App\Support\WhatsApp::enlace('Hola, quiero coordinar el pago del pedido ' . ($pedido->numero_comprobante ?? $pedido->pedido_id) . ' por $' . number_format((float) $pedido->total, 2) . '.');
                @endphp

                @if($waPago)
                    <a href="{{ $waPago }}" target="_blank" rel="noopener" class="btn btn-outline-gold">
                        <i class="fab fa-whatsapp me-2" aria-hidden="true"></i> Coordinar pago por WhatsApp
                    </a>
                @endif

                <a href="{{ route('pedidos.receipt', $pedido->pedido_id) }}" target="_blank" class="btn btn-outline-secondary">
                    <i class="fas fa-file-invoice me-2" aria-hidden="true"></i> Ver recibo
                </a>
            </div>

            <p class="buy-panel__note">
                Para cambios o reclamos, escríbenos con el número de pedido.
            </p>
        </div>
    </aside>
</div>
@endsection
