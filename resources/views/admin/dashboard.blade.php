@extends('layouts.admin')

@section('title', 'Panel')

@section('content')

{{-- Banda de cifras: cinco celdas, un solo bloque. --}}
<section class="kpi" aria-label="Resumen del taller">
    <a class="kpi__cell" href="{{ route('admin.productos.index') }}">
        <span class="kpi__label">Productos</span>
        <span class="kpi__value">{{ $totalProductos }}</span>
        <span class="kpi__link">Ver catálogo <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
    </a>

    <a class="kpi__cell" href="{{ route('admin.clientes.index') }}">
        <span class="kpi__label">Clientes</span>
        <span class="kpi__value">{{ $totalClientes }}</span>
        <span class="kpi__link">Gestionar <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
    </a>

    <a class="kpi__cell" href="{{ route('admin.pedidos.index') }}">
        <span class="kpi__label">Pedidos</span>
        <span class="kpi__value">{{ $totalPedidos }}</span>
        <span class="kpi__link">Ver despachos <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
    </a>

    <a class="kpi__cell" href="{{ route('admin.citas.index') }}">
        <span class="kpi__label">Citas de hoy</span>
        <span class="kpi__value">{{ $citasHoy }}</span>
        <span class="kpi__link">Ver agenda <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
    </a>

    <a class="kpi__cell kpi__cell--brand" href="{{ route('admin.reportes.ventas') }}">
        <span class="kpi__label">Ingresos</span>
        <span class="kpi__value kpi__value--money">${{ number_format($ingresosTotales, 2) }}</span>
        <span class="kpi__link">Reporte financiero <i class="fas fa-arrow-right" aria-hidden="true"></i></span>
    </a>
</section>

<div class="row g-4 mb-4">
    <div class="col-12 {{ $ventaPorTalla ? 'col-xl-8' : '' }}">
        <section class="panel h-100">
            <div class="panel__head">
                <div>
                    <p class="panel__eyebrow">Últimos seis meses</p>
                    <h2 class="panel__title">Tendencia de ingresos</h2>
                </div>
                <span class="panel__eyebrow">Sin pedidos cancelados</span>
            </div>
            <div class="panel__body">
                <div class="chart-wrap">
                    <canvas id="ventasChart"
                            data-labels="{{ json_encode($labelsGrafico) }}"
                            data-values="{{ json_encode($datosGrafico) }}"></canvas>
                </div>
            </div>
        </section>
    </div>

    @if($ventaPorTalla)
        <div class="col-12 col-xl-4">
            <section class="panel h-100 d-flex flex-column">
                <div class="panel__head">
                    <div>
                        <p class="panel__eyebrow">Por debajo de {{ $umbral }} u.</p>
                        <h2 class="panel__title">Stock crítico</h2>
                    </div>
                    <a href="{{ route('admin.reportes.bajo-stock') }}" class="link-arrow">Ver todo</a>
                </div>

                @if($productosBajoStock->isEmpty())
                    <div class="panel__body text-center">
                        <p class="mb-1 fw-medium">Inventario saludable</p>
                        <p class="mb-0 small text-muted">Ninguna talla baja del umbral de {{ $umbral }} unidades.</p>
                    </div>
                @else
                    <ul class="alert-list">
                        @foreach($productosBajoStock as $prod)
                            <li class="alert-list__row">
                                <div>
                                    <p class="alert-list__name">{{ $prod->producto->nombre ?? 'Modelo eliminado' }}</p>
                                    <p class="alert-list__meta">
                                        Talla {{ $prod->talla }}@if($prod->color) · {{ $prod->color }}@endif
                                    </p>
                                </div>
                                <span class="status status--danger">{{ $prod->stock }} u</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    @endif
</div>

<section class="panel">
    <div class="panel__head">
        <div>
            <p class="panel__eyebrow">Últimos movimientos</p>
            <h2 class="panel__title">Pedidos recientes</h2>
        </div>
        <a href="{{ route('admin.pedidos.index') }}" class="link-arrow">Administrar todos</a>
    </div>

    <div class="panel__body--flush">
        <div class="table-responsive" tabindex="0">
            <table class="table table--wide">
                <thead>
                    <tr>
                        <th class="ps-4">Comprobante</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th class="text-end">Total</th>
                        <th class="text-end pe-4">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidosRecientes as $pr)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $pr->numero_comprobante ?? 'Sin comprobante' }}</td>
                            <td class="text-muted">{{ $pr->fecha_pedido->diffForHumans() }}</td>
                            <td>{{ $pr->usuario->nombre_completo ?? 'Cliente eliminado' }}</td>
                            <td>@include('partials.estado-pedido', ['estado' => $pr->estado])</td>
                            <td class="text-end fw-medium">${{ number_format($pr->total, 2) }}</td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.pedidos.show', $pr->pedido_id) }}" class="link-arrow">Atender</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                Todavía no hay pedidos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('ventasChart');
    if (!canvas) return;

    const labels = JSON.parse(canvas.dataset.labels);
    const valores = JSON.parse(canvas.dataset.values);
    const ctx = canvas.getContext('2d');
    const raiz = getComputedStyle(document.documentElement);
    const token = (nombre) => raiz.getPropertyValue(nombre).trim();

    const brand = token('--color-primary');
    const brandRgb = token('--bs-primary-rgb');
    const surface = token('--color-surface');
    const ink = token('--color-text');
    const muted = token('--color-text-muted');
    const grid = token('--color-border');
    const font = token('--font-sans') || 'sans-serif';

    const gradiente = ctx.createLinearGradient(0, 0, 0, 280);
    gradiente.addColorStop(0, `rgba(${brandRgb}, 0.28)`);
    gradiente.addColorStop(1, `rgba(${brandRgb}, 0)`);

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Ingresos',
                data: valores,
                borderColor: brand,
                backgroundColor: gradiente,
                borderWidth: 2,
                pointBackgroundColor: surface,
                pointBorderColor: brand,
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.35
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                // El último mes queda en el borde: sin este respiro su etiqueta
                // se recorta contra el canvas.
                padding: { right: 12, left: 2, top: 6 }
            },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: ink,
                    titleColor: surface,
                    bodyColor: surface,
                    titleFont: { size: 12, family: font, weight: 'normal' },
                    bodyFont: { size: 14, weight: '600', family: font },
                    padding: 12,
                    cornerRadius: 6,
                    displayColors: false,
                    callbacks: {
                        label: (contexto) => '$' + contexto.parsed.y.toFixed(2)
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    border: { display: false },
                    grid: { color: grid, drawTicks: false },
                    ticks: {
                        color: muted,
                        font: { family: font, size: 11 },
                        callback: (valor) => '$' + valor
                    }
                },
                x: {
                    border: { display: false },
                    grid: { display: false },
                    ticks: {
                        color: muted,
                        font: { family: font, size: 11 }
                    }
                }
            }
        }
    });
});
</script>
@endpush
