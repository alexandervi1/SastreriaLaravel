@extends('layouts.app')

@section('title', 'Mis medidas')

@section('content')
<div class="section-head">
    <div>
        <span class="eyebrow">Perfiles</span>
        <h1 class="section-head__title">Mis medidas</h1>
        <p class="section-head__lead">
            Guarda tus medidas una vez y encarga cualquier pieza sin volver a medirte. El taller las valida al confirmar el pedido.
        </p>
    </div>
    <a href="{{ route('medidas.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2" aria-hidden="true"></i>Nuevo perfil
    </a>
</div>

@if($medidas->isEmpty())
    <div class="empty-state">
        <i class="fas fa-ruler-combined fa-2x text-muted" aria-hidden="true"></i>
        <p class="empty-state__title">Aún no tienes medidas guardadas</p>
        <p class="mb-4">Crea un perfil para encargar ternos a medida sin volver a medirte.</p>
        <a href="{{ route('medidas.create') }}" class="btn btn-primary px-4">Crear mi primer perfil</a>
    </div>
@else
    <div>
        @foreach($medidas as $medida)
            @php($completo = $medida->tieneMedidasMinimas())

            <article class="profile">
                <div>
                    <div class="profile__head">
                        <h2 class="profile__name">{{ $medida->nombre }}</h2>
                        <span class="status status--{{ $completo ? 'success' : 'warning' }}">
                            {{ $completo ? 'Completo' : 'Incompleto' }}
                        </span>
                    </div>

                    <p class="profile__patron">
                        Patrón {{ $medida->patron_label }}
                        @if($medida->estatura)
                            · {{ rtrim(rtrim(number_format((float) $medida->estatura, 1, '.', ''), '0'), '.') }} cm de estatura
                        @endif
                        @if($medida->tomadas_en_taller)
                            · Tomadas en el taller
                        @endif
                    </p>

                    <dl class="profile__measures">
                        <div class="profile__measure">
                            <dt>{{ $medida->patron === 'dama' ? 'Busto' : 'Pecho' }}</dt>
                            <dd>{{ $medida->patron === 'dama' ? ($medida->busto ?? '—') : ($medida->pecho ?? '—') }}</dd>
                        </div>
                        <div class="profile__measure">
                            <dt>Cintura</dt>
                            <dd>{{ $medida->cintura ?? '—' }}</dd>
                        </div>
                        <div class="profile__measure">
                            <dt>Manga</dt>
                            <dd>{{ $medida->largo_manga ?? '—' }}</dd>
                        </div>
                        <div class="profile__measure">
                            <dt>Saco</dt>
                            <dd>{{ $medida->largo_saco ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="profile__aside">
                    <a href="{{ route('medidas.edit', $medida->medida_id) }}" class="btn btn-outline-gold btn-sm">
                        Editar
                    </a>
                    <form action="{{ route('medidas.destroy', $medida->medida_id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="line-remove" onclick="return confirm('¿Eliminar este perfil?')" title="Eliminar">
                            <i class="fas fa-trash-alt" aria-hidden="true"></i>Eliminar
                        </button>
                    </form>
                </div>
            </article>
        @endforeach
    </div>
@endif
@endsection
