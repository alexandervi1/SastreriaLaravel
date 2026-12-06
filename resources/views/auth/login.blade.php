@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('body_class', 'tienda auth-page')

@section('content')
<div class="auth">

    <header class="auth__head">
        <span class="eyebrow">Acceso de clientes</span>
        <h1 class="auth__title">Iniciar sesión</h1>
        <p class="auth__lead">Tus pedidos, tus medidas y tus citas con el taller, en un solo lugar.</p>
    </header>

    <div class="sheet">
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="field">
                <label for="nombre_usuario" class="form-label">Usuario o correo</label>
                <input type="text"
                       class="form-control @error('nombre_usuario') is-invalid @enderror"
                       id="nombre_usuario"
                       name="nombre_usuario"
                       value="{{ old('nombre_usuario') }}"
                       placeholder="Tu usuario o correo electrónico"
                       autocomplete="username"
                       required
                       autofocus>
            </div>

            <div class="field">
                <label for="password" class="form-label">Contraseña</label>
                <input type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       placeholder="Tu contraseña"
                       autocomplete="current-password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary auth__submit">Entrar</button>
        </form>
    </div>

    <p class="auth__foot">
        ¿Todavía no tienes cuenta?
        <a href="{{ route('register') }}">Crea la tuya</a>
    </p>

    <div class="auth__back">
        <a href="{{ route('home') }}" class="link-arrow">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver al inicio
        </a>
    </div>

</div>
@endsection
