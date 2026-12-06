@extends('layouts.app')

@section('title', 'Mis citas')

@section('content')
@php
    $meses = ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    $tipos = [
        \App\Models\Cita::TIPO_MEDIDAS => 'Toma de medidas',
        \App\Models\Cita::TIPO_PRUEBA => 'Prueba',
        \App\Models\Cita::TIPO_CONSULTA => 'Consulta',
    ];
    $tonos = [
        \App\Models\Cita::ESTADO_SOLICITADA => 'warning',
        \App\Models\Cita::ESTADO_CONFIRMADA => 'info',
        \App\Models\Cita::ESTADO_ATENDIDA => 'success',
        \App\Models\Cita::ESTADO_NO_ASISTIO => 'neutral',
        \App\Models\Cita::ESTADO_CANCELADA => 'danger',
    ];
@endphp

<div class="section-head">
    <div>
        <span class="eyebrow">Agenda</span>
        <h1 class="section-head__title">Mis citas</h1>
        <p class="section-head__lead">
            Tomas de medidas, pruebas y consultas. La dirección exacta del taller se comparte al confirmar.
        </p>
    </div>
    <a href="{{ route('citas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2" aria-hidden="true"></i>Nueva cita
    </a>
</div>

@if($citas->isEmpty())
    <div class="empty-state">
        <i class="far fa-calendar fa-2x text-muted" aria-hidden="true"></i>
        <p class="empty-state__title">Aún no tienes citas</p>
        <p class="mb-4">Reserva una toma de medidas, una prueba o una consulta con el sastre.</p>
        <a href="{{ route('citas.create') }}" class="btn btn-primary px-4">Reservar cita</a>
    </div>
@else
    <div class="appt-list">
        @foreach($citas as $cita)
            @php
                $lugarLabel = \App\Models\Cita::LUGARES[$cita->lugar] ?? $cita->lugar;
                $direccionVisible = $cita->lugar === \App\Models\Cita::LUGAR_DOMICILIO
                    ? $cita->direccion_cliente
                    : ($cita->estado === \App\Models\Cita::ESTADO_CONFIRMADA ? \App\Models\Configuracion::obtenerDireccionExacta() : null);
                $activa = in_array($cita->estado, \App\Models\Cita::ESTADOS_ACTIVOS, true);
            @endphp

            <article class="appt">
                <div class="appt__date">
                    <span class="appt__day">{{ $cita->inicio->format('d') }}</span>
                    <span class="appt__month">{{ $meses[$cita->inicio->month - 1] }}</span>
                </div>

                <div class="appt__body">
                    <h2 class="appt__type">{{ $tipos[$cita->tipo] ?? ucfirst($cita->tipo) }}</h2>

                    <p class="appt__meta">
                        <span><i class="far fa-clock" aria-hidden="true"></i>{{ $cita->inicio->format('H:i') }}–{{ $cita->fin->format('H:i') }}</span>
                        <span><i class="fas fa-location-dot" aria-hidden="true"></i>{{ $lugarLabel }}</span>
                        @if($cita->pedido)
                            <span>Pedido {{ $cita->pedido->numero_comprobante ?? $cita->pedido->pedido_id }}</span>
                        @endif
                    </p>

                    @if($direccionVisible)
                        <p class="appt__note">
                            <i class="fas fa-map-pin" aria-hidden="true"></i>
                            <span>{{ $direccionVisible }}</span>
                        </p>
                    @elseif($cita->lugar === \App\Models\Cita::LUGAR_TALLER && $activa)
                        <p class="appt__note">
                            <i class="fas fa-map-pin" aria-hidden="true"></i>
                            <span>La dirección exacta se comparte al confirmar la cita.</span>
                        </p>
                    @endif
                </div>

                <div class="appt__aside">
                    <span class="status status--{{ $tonos[$cita->estado] ?? 'neutral' }}">{{ $cita->estado }}</span>

                    @if($activa)
                        @php
                            $textoCita = 'Hola, tengo una cita el ' . $cita->inicio->format('d/m/Y') . ' a las ' . $cita->inicio->format('H:i') . '.';
                            if ($direccionVisible) {
                                $textoCita .= ' La cita es en ' . $direccionVisible . '.';
                            }
                            $waCita = \App\Support\WhatsApp::enlace($textoCita);
                        @endphp

                        <div class="appt__actions">
                            <form action="{{ route('citas.destroy', $cita->cita_id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="line-remove" onclick="return confirm('¿Cancelar esta cita?')">
                                    <i class="far fa-circle-xmark" aria-hidden="true"></i>Cancelar cita
                                </button>
                            </form>

                            @if($waCita)
                                <a href="{{ $waCita }}" target="_blank" rel="noopener" class="link-arrow">
                                    Avisar al taller <i class="fab fa-whatsapp" aria-hidden="true"></i>
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
