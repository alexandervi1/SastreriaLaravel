@php
    $tonos = [
        \App\Models\Pedido::ESTADO_PENDIENTE => 'warning',
        \App\Models\Pedido::ESTADO_CONFIRMADO => 'info',
        \App\Models\Pedido::ESTADO_EN_CONFECCION => 'info',
        \App\Models\Pedido::ESTADO_LISTO => 'success',
        \App\Models\Pedido::ESTADO_ENTREGADO => 'neutral',
        \App\Models\Pedido::ESTADO_CANCELADO => 'danger',
    ];

    $tono = $tonos[$estado] ?? 'neutral';
@endphp

<span class="status status--{{ $tono }}">{{ $estado }}</span>
