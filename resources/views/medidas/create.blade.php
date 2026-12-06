@extends('layouts.app')

@section('title', 'Nuevo perfil de medidas')

@section('content')
<div class="section-head">
    <div>
        <span class="eyebrow">Perfiles</span>
        <h1 class="section-head__title">Nuevo perfil de medidas</h1>
        <p class="section-head__lead">
            Con cinta métrica y sin ropa gruesa. Si dudas en algún punto, deja el campo vacío: lo tomamos en la cita.
        </p>
    </div>
    <a href="{{ route('medidas.index') }}" class="link-arrow">
        Mis medidas <i class="fas fa-arrow-right" aria-hidden="true"></i>
    </a>
</div>

<div class="sheet">
    <form action="{{ route('medidas.store') }}" method="POST">
        @csrf
        @include('medidas._form')

        <div class="form-actions">
            <a href="{{ route('medidas.index') }}" class="btn btn-outline-gold">Cancelar</a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save me-2" aria-hidden="true"></i>Guardar medidas
            </button>
        </div>
    </form>
</div>
@endsection
