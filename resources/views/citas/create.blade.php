@extends('layouts.app')

@section('title', 'Nueva cita')

@section('content')
@php
    $meses = ['enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];
    $tipos = [
        \App\Models\Cita::TIPO_MEDIDAS => 'Toma de medidas',
        \App\Models\Cita::TIPO_PRUEBA => 'Prueba',
        \App\Models\Cita::TIPO_CONSULTA => 'Consulta',
    ];
    $lugarLabel = \App\Models\Cita::LUGARES[$lugar] ?? $lugar;
    $primerHueco = $huecos[0] ?? null;
@endphp

<div class="section-head">
    <div>
        <span class="eyebrow">Agenda</span>
        <h1 class="section-head__title">Reservar cita</h1>
        <p class="section-head__lead">
            Elige el día y el horario que te acomode. La cita queda como solicitada hasta que el taller la confirme.
        </p>
    </div>
    <a href="{{ route('citas.index') }}" class="link-arrow">
        Mis citas <i class="fas fa-arrow-right" aria-hidden="true"></i>
    </a>
</div>

<div class="sheet mb-4">
    <div class="sheet__head">
        <h2 class="sheet__title">Cuándo y dónde</h2>
        <span class="section-head__aside">Disponibilidad del taller en tiempo real</span>
    </div>

    <form action="{{ route('citas.create') }}" method="GET" class="query">
        <div>
            <label for="dia" class="form-label">Día</label>
            <input type="date" class="form-control" id="dia" name="dia" value="{{ $dia->toDateString() }}" min="{{ now()->toDateString() }}">
        </div>
        <div>
            <label for="tipo" class="form-label">Tipo de cita</label>
            <select class="form-select" id="tipo" name="tipo">
                @foreach($tipos as $clave => $etiqueta)
                    <option value="{{ $clave }}" {{ $tipo === $clave ? 'selected' : '' }}>{{ $etiqueta }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="lugar" class="form-label">Lugar</label>
            <select class="form-select" id="lugar" name="lugar">
                <option value="{{ \App\Models\Cita::LUGAR_TALLER }}" {{ $lugar === \App\Models\Cita::LUGAR_TALLER ? 'selected' : '' }}>En el taller</option>
                @if($domicilioActiva)
                    <option value="{{ \App\Models\Cita::LUGAR_DOMICILIO }}" {{ $lugar === \App\Models\Cita::LUGAR_DOMICILIO ? 'selected' : '' }}>A domicilio</option>
                @endif
            </select>
        </div>
        <div>
            <button type="submit" class="btn btn-outline-gold w-100">Ver huecos</button>
        </div>
        @if($pedido)
            <input type="hidden" name="pedido_id" value="{{ $pedido->pedido_id }}">
        @endif
    </form>
</div>

@if($huecos === [])
    <div class="empty-state">
        <i class="far fa-calendar fa-2x text-muted" aria-hidden="true"></i>
        <p class="empty-state__title">Sin horarios para ese día</p>
        <p class="mb-0">No hay horarios disponibles para ese día. Prueba con otra fecha.</p>
    </div>
@else
    <form action="{{ route('citas.store') }}" method="POST">
        @csrf
        <input type="hidden" name="tipo" value="{{ $tipo }}">
        <input type="hidden" name="lugar" value="{{ $lugar }}">
        @if($pedido)
            <input type="hidden" name="pedido_id" value="{{ $pedido->pedido_id }}">
        @endif

        <div class="booking">
            <div>
                @if($lugar === \App\Models\Cita::LUGAR_DOMICILIO)
                    <div class="form-section">
                        <h2 class="form-section__title">
                            <i class="fas fa-house" aria-hidden="true"></i> Visita a domicilio
                        </h2>
                        <div class="alert alert-info small mb-3">
                            La visita ocupa dos huecos por el traslado.
                            @if($zonaDomicilio) {{ $zonaDomicilio }}. @endif
                        </div>
                        <label for="direccion_cliente" class="form-label">Dirección de la visita *</label>
                        <input type="text" class="form-control @error('direccion_cliente') is-invalid @enderror" id="direccion_cliente" name="direccion_cliente" value="{{ old('direccion_cliente') }}" required maxlength="255" placeholder="Calle, número, referencia">
                        @error('direccion_cliente')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endif

                <div class="form-section">
                    <h2 class="form-section__title">
                        <i class="far fa-clock" aria-hidden="true"></i> Horario disponible
                    </h2>
                    <div class="slot-grid">
                        @foreach($huecos as $hueco)
                            <input type="radio" class="btn-check" name="inicio" id="hueco-{{ $loop->index }}" value="{{ $hueco['inicio']->format('Y-m-d H:i:s') }}" data-rango="{{ $hueco['inicio']->format('H:i') }}–{{ $hueco['fin']->format('H:i') }}" {{ $loop->first ? 'checked' : '' }} required>
                            <label class="slot" for="hueco-{{ $loop->index }}">{{ $hueco['inicio']->format('H:i') }}–{{ $hueco['fin']->format('H:i') }}</label>
                        @endforeach
                    </div>
                </div>

                <div class="form-section">
                    <h2 class="form-section__title">
                        <i class="fas fa-pen" aria-hidden="true"></i> Notas para el sastre
                    </h2>
                    <label for="notas" class="form-label">Opcional</label>
                    <textarea class="form-control" id="notas" name="notas" rows="3" maxlength="500" placeholder="¿Algo que debamos saber?">{{ old('notas') }}</textarea>
                </div>
            </div>

            <aside class="buy-panel">
                <h2 class="buy-panel__title">Tu cita</h2>
                <p class="buy-panel__hint">Revisa los datos antes de reservar.</p>

                <div class="spec mt-0">
                    <div class="spec__row">
                        <span class="spec__key">Tipo</span>
                        <span class="spec__val">{{ $tipos[$tipo] ?? ucfirst($tipo) }}</span>
                    </div>
                    <div class="spec__row">
                        <span class="spec__key">Lugar</span>
                        <span class="spec__val">{{ $lugarLabel }}</span>
                    </div>
                    <div class="spec__row">
                        <span class="spec__key">Día</span>
                        <span class="spec__val">{{ $dia->format('d') }} de {{ $meses[$dia->month - 1] }}</span>
                    </div>
                    <div class="spec__row">
                        <span class="spec__key">Hora</span>
                        <span class="spec__val" id="resumen-hora">
                            @if($primerHueco)
                                {{ $primerHueco['inicio']->format('H:i') }}–{{ $primerHueco['fin']->format('H:i') }}
                            @else
                                —
                            @endif
                        </span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-4">
                    <i class="fas fa-calendar-check me-2" aria-hidden="true"></i>Confirmar cita
                </button>

                @if($pedido)
                    <p class="buy-panel__note">
                        La cita queda vinculada al pedido {{ $pedido->numero_comprobante ?? $pedido->pedido_id }}.
                    </p>
                @else
                    <p class="buy-panel__note">
                        Puedes cancelar sin costo hasta {{ \App\Models\Configuracion::obtenerCancelacionMinima() }} h antes.
                    </p>
                @endif
            </aside>
        </div>
    </form>
@endif
@endsection

@push('scripts')
<script>
(function () {
    const resumen = document.getElementById('resumen-hora');
    if (!resumen) return;

    const radios = document.querySelectorAll('input[name="inicio"]');
    const pintar = (radio) => {
        if (radio && radio.dataset.rango) {
            resumen.textContent = radio.dataset.rango;
        }
    };

    radios.forEach((radio) => radio.addEventListener('change', () => pintar(radio)));
    pintar(document.querySelector('input[name="inicio"]:checked'));
})();
</script>
@endpush
