@extends('layouts.admin')

@section('title', 'Productos más vendidos')

@section('actions')
<button type="button" onclick="window.print()" class="btn btn-outline-secondary">
    <i class="fas fa-print me-2" aria-hidden="true"></i> Imprimir reporte
</button>
@endsection

@section('content')

<section class="panel">
    <div class="panel__head">
        <div>
            <p class="panel__eyebrow">Rotación</p>
            <h2 class="panel__title">Top 10 del taller</h2>
        </div>
        <span class="panel__eyebrow">Unidades vendidas por modelo</span>
    </div>

    <div class="panel__body--flush">
        <div class="table-responsive" tabindex="0">
            <table class="table">
                <thead>
                    <tr>
                        <th class="ps-4" style="width: 72px;">Puesto</th>
                        <th>Modelo</th>
                        <th>Categoría</th>
                        <th class="text-end pe-4">Unidades</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($productos as $index => $producto)
                        <tr>
                            <td class="ps-4">
                                <span class="rank {{ $index === 0 ? 'rank--lead' : '' }}">
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $producto->nombre }}</div>
                                @if($producto->tallas->isNotEmpty())
                                    <div class="small text-muted mt-1">
                                        @foreach($producto->tallas as $talla)
                                            {{ $talla->talla }}: {{ $talla->cantidad }}@if(! $loop->last) · @endif
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="text-muted">{{ $producto->categoria_nombre ?? 'Sin categoría' }}</td>
                            <td class="text-end pe-4">
                                <span class="fs-5 fw-medium">{{ floor($producto->cantidad_vendida ?? 0) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                Todavía no hay ventas que ordenar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
