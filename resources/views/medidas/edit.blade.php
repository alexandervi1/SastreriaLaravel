@extends('layouts.app')

@section('title', 'Editar perfil de medidas')

@section('content')
<div class="section-head">
    <div>
        <span class="eyebrow">Perfiles</span>
        <h1 class="section-head__title">Editar «{{ $medida->nombre }}»</h1>
        <p class="section-head__lead">
            Cambia solo lo que haga falta. Los pedidos ya confirmados conservan las medidas con las que se cosieron.
        </p>
    </div>
    <a href="{{ route('medidas.index') }}" class="link-arrow">
        Mis medidas <i class="fas fa-arrow-right" aria-hidden="true"></i>
    </a>
</div>

<div class="sheet">
    <form action="{{ route('medidas.update', $medida->medida_id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('medidas._form')

        <div class="form-actions">
            <a href="{{ route('medidas.index') }}" class="btn btn-outline-gold">Cancelar</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2" aria-hidden="true"></i>Guardar cambios
            </button>
        </div>
    </form>
</div>
@endsection
