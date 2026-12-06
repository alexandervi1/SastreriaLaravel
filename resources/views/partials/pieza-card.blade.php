@php
    /*
     | Tarjeta de pieza compartida por la portada y el catálogo.
     |
     | $producto       Producto
     | $mostrarPrecio  bool — la portada no publica precios
     */
    $mostrarPrecio = $mostrarPrecio ?? true;

    /*
     | La etiqueta solo marca lo que distingue: si la pieza se puede comprar
     | por talla. Todo el catálogo es a medida, así que repetirlo no informa.
     */
    $modalidad = $producto->vende_por_talla && \App\Models\Configuracion::ventaPorTallaActiva()
        ? 'Talla'
        : null;

    $accion = $producto->vende_a_medida
        ? 'Encargar'
        : ($producto->vende_por_talla && \App\Models\Configuracion::ventaPorTallaActiva() ? 'Ver tallas' : 'Ver pieza');

    $url = route('productos.show', $producto->slug);
    $imagen = asset($producto->imagen_url ?? 'img/placeholder.svg');
@endphp

<article class="piece-card">
    <a href="{{ $url }}" class="piece-card__media" aria-hidden="true" tabindex="-1">
        <img src="{{ $imagen }}" alt="" loading="lazy">
        @if($modalidad)
            <span class="piece-card__flag">{{ $modalidad }}</span>
        @endif
    </a>

    <div class="piece-card__body">
        <h3 class="piece-card__title">
            <a href="{{ $url }}" class="text-reset text-decoration-none">{{ $producto->nombre }}</a>
        </h3>
        <p class="piece-card__meta">{{ $producto->tipo_prenda_label }} · {{ $producto->publico_label }}</p>

        <div class="piece-card__foot">
            @if($mostrarPrecio)
                <span class="piece-card__price">
                    <small>Hechura desde</small>
                    ${{ number_format((float) ($producto->precio_medida ?? $producto->precio), 2) }}
                </span>
            @else
                <span></span>
            @endif

            <a href="{{ $url }}" class="link-arrow">
                {{ $accion }} <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</article>
