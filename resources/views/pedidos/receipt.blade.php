@extends('layouts.app')

@section('body_class', 'recibo-page')

@section('title', 'Recibo de compra - ' . $pedido->numero_comprobante)

@section('content')
<div class="doc">

    <div class="doc__toolbar no-print">
        <a href="{{ route('pedidos.show', $pedido->pedido_id) }}" class="link-arrow">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver al pedido
        </a>
        <button type="button" onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print me-2" aria-hidden="true"></i> Imprimir recibo
        </button>
    </div>

    <article class="doc__sheet">

        <header class="doc__head">
            <div>
                <p class="doc__brand">{{ $negocio['nombre'] }}</p>
                @if($negocio['leyenda'])
                    <p class="doc__tagline">{{ $negocio['leyenda'] }}</p>
                @endif
                <div class="doc__contact">
                    @if($negocio['ruc'])
                        <span>RUC {{ $negocio['ruc'] }}</span>
                    @endif
                    @if($negocio['direccion'])
                        <span>{{ $negocio['direccion'] }}</span>
                    @endif
                    @if($negocio['telefono'])
                        <span>Tel. {{ $negocio['telefono'] }}</span>
                    @endif
                </div>
            </div>
            <div class="doc__seal">
                <img src="{{ asset($negocio['logo_tinta']) }}" alt="{{ $negocio['nombre'] }}">
            </div>
        </header>

        <div class="doc__band">
            <p class="doc__doctype">Nota de venta{{ config('app.demo') ? ' de demostración, sin validez' : '' }}</p>
            <p class="doc__number">№ {{ $pedido->numero_comprobante }}</p>
        </div>

        <div class="doc__parties">
            <section>
                <p class="doc__label">Datos del cliente</p>
                <dl class="doc__facts">
                    <dt>Nombre</dt>
                    <dd>{{ $pedido->usuario->nombre_completo }}</dd>
                    <dt>C.I./RUC</dt>
                    <dd>{{ $pedido->usuario->identificacion ?? 'S/N' }}</dd>
                    <dt>Dirección</dt>
                    <dd>{{ $pedido->usuario->direccion }}</dd>
                    <dt>Correo</dt>
                    <dd>{{ $pedido->usuario->correo }}</dd>
                </dl>
            </section>

            <section>
                <p class="doc__label">Emisión</p>
                <dl class="doc__facts">
                    <dt>Fecha</dt>
                    <dd>{{ $pedido->fecha_pedido->format('d/m/Y') }}</dd>
                    <dt>Hora</dt>
                    <dd>{{ $pedido->fecha_pedido->format('H:i:s') }}</dd>
                    <dt>Estado</dt>
                    <dd>{{ mb_strtoupper($pedido->estado) }}</dd>
                    @if($pedido->fecha_entrega_estimada)
                        <dt>Entrega</dt>
                        <dd>{{ $pedido->fecha_entrega_estimada->format('d/m/Y') }}</dd>
                    @endif
                </dl>
            </section>
        </div>

        <table class="doc__table">
            <thead>
                <tr>
                    <th scope="col" style="width: 8%;">Cant.</th>
                    <th scope="col">Descripción</th>
                    <th scope="col" class="num" style="width: 16%;">P. unit.</th>
                    <th scope="col" class="num" style="width: 16%;">Importe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pedido->lineas as $linea)
                    @php
                        // Una sola cadena: si se intercalan etiquetas Blade, los
                        // espacios alrededor del punto medio quedan desparejos.
                        $detalles = array_filter([
                            $linea->talla ? 'Talla ' . $linea->talla : null,
                            $linea->color,
                            $linea->tela_nombre,
                        ]);
                    @endphp
                    <tr>
                        <td>{{ $linea->cantidad }}</td>
                        <td>
                            <div class="doc__line-title">{{ $linea->producto_nombre }}</div>
                            @if($detalles)
                                <div class="doc__line-note">{{ implode(' · ', $detalles) }}</div>
                            @endif
                            @if($linea->tipo === 'medida' && $linea->precio_hechura !== null)
                                <div class="doc__line-note">
                                    Hechura ${{ number_format($linea->precio_hechura, 2) }}
                                    + tela ${{ number_format($linea->precio_tela ?? 0, 2) }}
                                    = ${{ number_format($linea->precio_unitario, 2) }} (sin IVA)
                                </div>
                            @endif
                        </td>
                        <td class="num">${{ number_format($linea->precio_unitario, 2) }}</td>
                        <td class="num">${{ number_format($linea->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="doc__foot">
            <div class="doc__note">
                <strong>Observaciones</strong>
                @php
                    $entrega = match ($pedido->metodo_entrega) {
                        'envio' => $pedido->direccion_envio
                            ? 'Envío a domicilio a ' . $pedido->direccion_envio . '.'
                            : 'Envío a domicilio.',
                        'retiro' => 'Retiro en el taller.',
                        default => null,
                    };
                @endphp
                @if($entrega)
                    <p>{{ $entrega }}</p>
                @endif
                @if($negocio['leyenda'])
                    <p>{{ $negocio['leyenda'] }}</p>
                @endif
                <p>Gracias por preferir {{ $negocio['nombre'] }}.</p>
            </div>

            <dl class="doc__totals">
                <div>
                    <dt>Subtotal</dt>
                    <dd>${{ number_format($pedido->subtotal, 2) }}</dd>
                </div>
                <div>
                    <dt>IVA ({{ $pedido->iva_pct }}%)</dt>
                    <dd>${{ number_format($pedido->iva, 2) }}</dd>
                </div>
                <div class="doc__totals-total">
                    <dt>Total</dt>
                    <dd>${{ number_format($pedido->total, 2) }}</dd>
                </div>
            </dl>
        </div>

        <div class="doc__signs">
            <div>Firma autorizada</div>
            <div>Recibí conforme</div>
        </div>

    </article>
</div>
@endsection
