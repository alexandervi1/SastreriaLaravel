@extends('layouts.admin')

@section('title', 'Alerta de bajo stock')

@section('actions')
<button type="button" onclick="window.print()" class="btn btn-outline-secondary">
    <i class="fas fa-print me-2" aria-hidden="true"></i> Imprimir reporte
</button>
@endsection

@section('content')

@if($variantes->isEmpty())
    <section class="panel">
        <div class="panel__body text-center py-5">
            <p class="mb-1 fs-5 fw-medium">Inventario saludable</p>
            <p class="mb-0 text-muted">
                Ninguna talla baja del umbral de {{ $umbral }} unidades.
            </p>
        </div>
    </section>
@else
    <div class="alert alert-warning d-flex align-items-start gap-3 mb-4" role="alert">
        <i class="fas fa-triangle-exclamation mt-1" aria-hidden="true"></i>
        <div>
            <strong>{{ $variantes->count() }} {{ \Illuminate\Support\Str::plural('talla', $variantes->count()) }} por agotarse.</strong>
            Quedan menos de {{ $umbral }} unidades de cada una.
        </div>
    </div>

    <section class="panel">
        <div class="panel__head">
            <div>
                <p class="panel__eyebrow">Umbral: {{ $umbral }} u.</p>
                <h2 class="panel__title">Tallas bajo el mínimo</h2>
            </div>
            <span class="panel__eyebrow">{{ $variantes->count() }} {{ \Illuminate\Support\Str::plural('registro', $variantes->count()) }}</span>
        </div>

        <div class="panel__body--flush">
            <div class="table-responsive" tabindex="0">
                <table class="table table--wide">
                    <thead>
                        <tr>
                            <th class="ps-4">Modelo</th>
                            <th>Talla</th>
                            <th>Color</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Estado</th>
                            <th class="text-end pe-4">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($variantes as $variante)
                            @php
                                $critico = $variante->stock <= 10;
                            @endphp
                            <tr>
                                <td class="ps-4 fw-medium">{{ $variante->producto->nombre ?? 'Modelo eliminado' }}</td>
                                <td>{{ $variante->talla }}</td>
                                <td class="text-muted">{{ $variante->color ?? '—' }}</td>
                                <td class="text-center">
                                    <span class="fw-medium">{{ $variante->stock }}</span>
                                    <small class="text-muted">u</small>
                                </td>
                                <td class="text-center">
                                    @if($variante->stock == 0)
                                        <span class="status status--danger">Agotado</span>
                                    @elseif($critico)
                                        <span class="status status--danger">Crítico</span>
                                    @else
                                        <span class="status status--warning">Bajo</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($variante->producto)
                                        <a href="{{ route('admin.productos.edit', $variante->producto_id) }}" class="link-arrow">
                                            Reabastecer
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endif

@endsection
