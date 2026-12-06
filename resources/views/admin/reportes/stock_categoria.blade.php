@extends('layouts.admin')

@section('title', 'Inventario por categoría')

@section('actions')
<button type="button" onclick="window.print()" class="btn btn-outline-secondary">
    <i class="fas fa-print me-2" aria-hidden="true"></i> Imprimir reporte
</button>
@endsection

@section('content')

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <section class="panel h-100">
            <div class="panel__head">
                <div>
                    <p class="panel__eyebrow">Catálogo</p>
                    <h2 class="panel__title">Modelos por categoría</h2>
                </div>
            </div>

            <div class="panel__body--flush">
                <div class="table-responsive" tabindex="0">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="ps-4">Categoría</th>
                                <th class="text-end pe-4">Modelos</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($categorias as $categoria)
                                <tr>
                                    <td class="ps-4 fw-medium">{{ $categoria->nombre }}</td>
                                    <td class="text-end pe-4">{{ $categoria->productos_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="text-center py-5 text-muted">No hay categorías registradas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>

    <div class="col-12 col-lg-7">
        <section class="panel h-100">
            <div class="panel__head">
                <div>
                    <p class="panel__eyebrow">Unidades de venta</p>
                    <h2 class="panel__title">Volumen por categoría</h2>
                </div>
            </div>

            <div class="panel__body">
                @php
                    // El máximo se calcula una sola vez: fija la escala de todas las barras.
                    $max = $stockCategorias->max('total_stock');
                @endphp

                @forelse($stockCategorias as $item)
                    @php
                        $pct = $max > 0 ? round(($item->total_stock / $max) * 100, 2) : 0;
                    @endphp

                    <div class="bar">
                        <div class="bar__head">
                            <span class="bar__name">{{ $item->nombre }}</span>
                            <span class="bar__value">{{ number_format($item->total_stock, 0) }} u.</span>
                        </div>
                        <div class="bar__track" role="img"
                             aria-label="{{ $item->nombre }}: {{ number_format($item->total_stock, 0) }} unidades">
                            <div class="bar__fill" style="width: {{ $pct }}%;"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted mb-0">No hay datos de inventario.</p>
                @endforelse

                <p class="panel__note">
                    El reporte suma el stock de cada producto y lo convierte a su unidad de venta
                    con el factor de conversión configurado.
                </p>
            </div>
        </section>
    </div>
</div>
@endsection
