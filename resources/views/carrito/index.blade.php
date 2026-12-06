@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
@php
    $piezas = (int) collect($items)->sum('cantidad');
@endphp

<div class="section-head">
    <div>
        <span class="eyebrow">Tu selección</span>
        <h1 class="section-head__title">Carrito</h1>
        @if($items->isNotEmpty())
            <p class="section-head__lead">
                {{ $piezas }} {{ $piezas === 1 ? 'pieza' : 'piezas' }} en espera.
                El pedido se confirma aquí; el pago se coordina después por WhatsApp o transferencia.
            </p>
        @endif
    </div>

    @if($items->isNotEmpty())
        <a href="{{ route('catalogo') }}" class="link-arrow">
            Seguir mirando <i class="fas fa-arrow-right" aria-hidden="true"></i>
        </a>
    @endif
</div>

@if($items->isEmpty())
    <div class="empty-state">
        <span class="eyebrow">Sin piezas</span>
        <h2 class="empty-state__title">Tu carrito está vacío</h2>
        <p class="mb-4">Elige un modelo del catálogo y configura la tela. Si prefieres verlo en persona, reserva una cita de medidas.</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('catalogo') }}" class="btn btn-primary btn-lg px-4">Ver el catálogo</a>
            <a href="{{ route('citas.create') }}" class="btn btn-outline-gold btn-lg px-4">Reservar cita</a>
        </div>
    </div>
@else
    <div class="cart">
        <div>
            <div class="cart-lines">
                @foreach($items as $item)
                    <article class="cart-line">
                        <a href="{{ route('productos.show', $item->producto->slug) }}" class="cart-line__media" aria-hidden="true" tabindex="-1">
                            <img src="{{ asset($item->producto->imagen_url ?? 'img/placeholder.svg') }}" alt="" loading="lazy">
                        </a>

                        <div class="cart-line__body">
                            <h2 class="cart-line__title">
                                <a href="{{ route('productos.show', $item->producto->slug) }}" class="text-decoration-none">{{ $item->producto->nombre }}</a>
                            </h2>

                            <p class="cart-line__meta">
                                @if($item->producto->categoria)
                                    {{ $item->producto->categoria->nombre }} ·
                                @endif
                                @if($item->tipo === 'medida')
                                    A medida
                                    @if($item->tela) · {{ $item->tela->nombre }}@endif
                                    @if($item->requiere_cita) · Medidas en el taller @endif
                                @elseif($item->variante)
                                    Talla {{ $item->variante->talla }}@if($item->variante->color) · {{ $item->variante->color }}@endif
                                @endif
                            </p>

                            @if($item->tipo === 'medida')
                                <p class="cart-line__breakdown">
                                    Hechura ${{ number_format($desgloses[$item->carrito_id]['hechura'], 2) }}
                                    + tela ${{ number_format($desgloses[$item->carrito_id]['tela'], 2) }}
                                </p>
                            @endif

                            <div class="cart-line__controls">
                                @if($item->tipo === 'medida')
                                    <span class="cart-line__meta">1 unidad</span>
                                @else
                                    <form action="{{ route('carrito.actualizar') }}" method="POST" class="qty">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="carrito_id" value="{{ $item->carrito_id }}">
                                        <button type="button" class="qty__btn" data-step="-1" aria-label="Quitar una unidad">
                                            <i class="fas fa-minus" aria-hidden="true"></i>
                                        </button>
                                        <input type="number" name="cantidad" value="{{ $item->cantidad }}" min="1" max="{{ $item->variante->stock ?? 1 }}" aria-label="Cantidad" onchange="this.form.submit()">
                                        <button type="button" class="qty__btn" data-step="1" aria-label="Añadir una unidad">
                                            <i class="fas fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('carrito.eliminar') }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="carrito_id" value="{{ $item->carrito_id }}">
                                    <button type="submit" class="line-remove" onclick="return confirm('¿Quitar esta pieza del carrito?')">
                                        <i class="fas fa-xmark" aria-hidden="true"></i> Quitar
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="cart-line__amount">
                            <span class="cart-line__price">${{ number_format($subtotales[$item->carrito_id], 2) }}</span>
                            <span class="cart-line__unit">${{ number_format($precios[$item->carrito_id], 2) }} c/u</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>

        <aside>
            <div class="buy-panel">
                <h2 class="buy-panel__title">Resumen</h2>
                <p class="buy-panel__hint">Precios antes de IVA; el impuesto se calcula al confirmar.</p>

                <div class="buy-summary">
                    <div class="buy-summary__row">
                        <span>Subtotal ({{ $piezas }} {{ $piezas === 1 ? 'pieza' : 'piezas' }})</span>
                        <span>${{ number_format($totales['subtotal'], 2) }}</span>
                    </div>

                    @if($totales['iva_pct'] > 0)
                        <div class="buy-summary__row">
                            <span>IVA {{ $totales['iva_pct'] }}%</span>
                            <span>${{ number_format($totales['iva'], 2) }}</span>
                        </div>
                    @endif

                    <div class="buy-summary__row buy-summary__row--total">
                        <span>Total</span>
                        <span>${{ number_format($totales['total'], 2) }}</span>
                    </div>
                </div>

                <form action="{{ route('pedidos.procesar') }}" method="POST">
                    @csrf

                    <label class="form-label d-block" for="metodo_entrega">Entrega</label>
                    <select name="metodo_entrega" id="metodo_entrega" class="form-select mb-3" required>
                        <option value="retiro" {{ old('metodo_entrega') === 'envio' ? '' : 'selected' }}>Retiro en el taller</option>
                        <option value="envio" {{ old('metodo_entrega') === 'envio' ? 'selected' : '' }}>Envío a domicilio</option>
                    </select>

                    <div id="bloque-direccion" @if(old('metodo_entrega') !== 'envio') hidden @endif>
                        <label class="form-label d-block" for="direccion_envio">Dirección de envío</label>
                        <input type="text" name="direccion_envio" id="direccion_envio" class="form-control mb-1"
                               value="{{ old('direccion_envio', auth()->user()->direccion) }}" maxlength="255"
                               placeholder="Calle, número y referencia">
                        <p class="buy-panel__note text-start mb-3">Indica dónde entregamos el pedido.</p>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        Confirmar pedido
                    </button>
                </form>

                <p class="buy-panel__note">
                    Al confirmar aceptas las <a href="{{ route('politicas') }}">políticas de cambios y devoluciones</a>.
                    El pago se coordina por WhatsApp o transferencia.
                </p>
            </div>
        </aside>
    </div>
@endif
@endsection

@push('scripts')
<script>
document.querySelectorAll('.qty').forEach(form => {
    const input = form.querySelector('input[type="number"]');
    if (!input) return;

    form.querySelectorAll('[data-step]').forEach(btn => {
        btn.addEventListener('click', () => {
            const min = Number(input.min || 1);
            const max = Number(input.max || 99);
            const next = Math.min(max, Math.max(min, Number(input.value) + Number(btn.dataset.step)));

            if (next === Number(input.value)) return;

            input.value = next;
            form.submit();
        });
    });
});

/* La dirección solo se pide cuando el pedido va a domicilio. */
(() => {
    const metodo = document.getElementById('metodo_entrega');
    const bloque = document.getElementById('bloque-direccion');
    if (!metodo || !bloque) return;

    const campo = bloque.querySelector('input[name="direccion_envio"]');

    const sincronizar = () => {
        const envio = metodo.value === 'envio';
        bloque.hidden = !envio;

        if (campo) {
            campo.disabled = !envio;
            campo.required = envio;
        }
    };

    metodo.addEventListener('change', sincronizar);
    sincronizar();
})();
</script>
@endpush
