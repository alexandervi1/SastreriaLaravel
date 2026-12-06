@extends('layouts.admin')

@section('title', 'Reporte de ventas')

@section('actions')
<button type="button" onclick="window.print()" class="btn btn-outline-secondary">
    <i class="fas fa-print me-2" aria-hidden="true"></i> Imprimir reporte
</button>
@endsection

@section('content')

<section class="panel mb-4">
    <div class="panel__head">
        <div>
            <p class="panel__eyebrow">Año {{ date('Y') }}</p>
            <h2 class="panel__title">Ventas por mes</h2>
        </div>
        <span class="panel__eyebrow">Sin pedidos cancelados</span>
    </div>

    <div class="panel__body--flush">
        <div class="table-responsive" tabindex="0">
            <table class="table">
                <thead>
                    <tr>
                        <th class="ps-4">Mes</th>
                        <th class="text-center">Pedidos</th>
                        <th class="text-end pe-4">Ingresos</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $meses_nombres = ['', 'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'];
                        $total_anual_pedidos = 0;
                        $total_anual_ingresos = 0;
                    @endphp

                    @forelse($ventasMes as $venta)
                        @php
                            $total_anual_pedidos += $venta->total_pedidos;
                            $total_anual_ingresos += $venta->total_ingresos;
                        @endphp
                        <tr>
                            <td class="ps-4 fw-medium">{{ $meses_nombres[$venta->mes] }}</td>
                            <td class="text-center">{{ $venta->total_pedidos }}</td>
                            <td class="text-end pe-4">${{ number_format($venta->total_ingresos, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">No hay ventas registradas este año.</td>
                        </tr>
                    @endforelse
                </tbody>

                @if($ventasMes->isNotEmpty())
                    <tfoot class="table-total">
                        <tr>
                            <td class="ps-4">Total anual</td>
                            <td class="text-center">{{ $total_anual_pedidos }}</td>
                            <td class="text-end pe-4">${{ number_format($total_anual_ingresos, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
</section>

<section class="panel">
    <div class="panel__head">
        <div>
            <p class="panel__eyebrow">Actividad</p>
            <h2 class="panel__title">Últimos 10 pedidos</h2>
        </div>
        <a href="{{ route('admin.pedidos.index') }}" class="link-arrow">Ver todos</a>
    </div>

    <div class="panel__body--flush">
        <div class="table-responsive" tabindex="0">
            <table class="table">
                <thead>
                    <tr>
                        <th class="ps-4">Orden</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th class="text-end pe-4">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pedidosRecientes as $pedido)
                        <tr>
                            <td class="ps-4 fw-medium">#{{ str_pad($pedido->pedido_id, 5, '0', STR_PAD_LEFT) }}</td>
                            <td class="text-muted">{{ $pedido->fecha_pedido->format('d/m/Y H:i') }}</td>
                            <td>{{ $pedido->usuario->nombre_completo ?? 'Cliente eliminado' }}</td>
                            <td class="text-end pe-4">${{ number_format($pedido->total, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No hay pedidos recientes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
