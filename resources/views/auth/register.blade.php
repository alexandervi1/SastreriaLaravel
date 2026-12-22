@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('body_class', 'tienda auth-page')

@section('content')
<div class="auth auth--wide">

    <header class="auth__head">
        <h1 class="auth__title">Crear cuenta</h1>
        <p class="auth__lead">Guardamos tus medidas, tus citas y el historial de cada prenda.</p>
    </header>

    @if(config('app.demo'))
        <div class="alert alert-warning" role="note">
            Esta tienda es una demostración. Usa datos inventados: ni la cédula, ni la dirección, ni el teléfono
            tienen que ser reales, y no reutilices una contraseña tuya.
        </div>
    @endif

    <div class="sheet">
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-section">
                <h2 class="form-section__title">
                    <i class="fas fa-id-card" aria-hidden="true"></i> Identificación
                </h2>

                <div class="field-grid field-grid--pair">
                    <div class="field-grid__span-2">
                        <label for="nombre_completo" class="form-label">Nombre completo</label>
                        <input type="text"
                               class="form-control"
                               id="nombre_completo"
                               name="nombre_completo"
                               value="{{ old('nombre_completo') }}"
                               placeholder="Ej. Juan Pérez"
                               autocomplete="name"
                               required>
                    </div>

                    <div>
                        <label for="nombre_usuario" class="form-label">Nombre de usuario</label>
                        <input type="text"
                               class="form-control"
                               id="nombre_usuario"
                               name="nombre_usuario"
                               value="{{ old('nombre_usuario') }}"
                               placeholder="Para iniciar sesión"
                               autocomplete="username"
                               required>
                    </div>

                    <div>
                        <label for="identificacion" class="form-label">Cédula / RUC</label>
                        <input type="text"
                               class="form-control"
                               id="identificacion"
                               name="identificacion"
                               value="{{ old('identificacion') }}"
                               placeholder="Ej. 1312345678"
                               minlength="10"
                               maxlength="13"
                               inputmode="numeric"
                               required>
                    </div>

                    <div>
                        <label for="correo" class="form-label">Correo electrónico</label>
                        <input type="email"
                               class="form-control"
                               id="correo"
                               name="correo"
                               value="{{ old('correo') }}"
                               placeholder="ejemplo@correo.com"
                               autocomplete="email"
                               required>
                    </div>

                    <div>
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel"
                               class="form-control"
                               id="telefono"
                               name="telefono"
                               value="{{ old('telefono') }}"
                               placeholder="0999999999"
                               maxlength="10"
                               inputmode="tel"
                               autocomplete="tel">
                    </div>

                    <div class="field-grid__span-2">
                        <label for="direccion" class="form-label">Dirección completa</label>
                        <input type="text"
                               class="form-control"
                               id="direccion"
                               name="direccion"
                               value="{{ old('direccion') }}"
                               placeholder="Ej. Av. Principal 123 y Calle Secundaria"
                               autocomplete="street-address"
                               required>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <h2 class="form-section__title">
                    <i class="fas fa-lock" aria-hidden="true"></i> Acceso
                </h2>

                <div class="field-grid field-grid--pair">
                    <div>
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Mínimo 8 caracteres"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>

                    <div>
                        <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                        <input type="password"
                               class="form-control"
                               id="password_confirmation"
                               name="password_confirmation"
                               placeholder="Repite la contraseña"
                               minlength="8"
                               autocomplete="new-password"
                               required>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-user-plus me-2" aria-hidden="true"></i> Registrarme
                </button>
            </div>
        </form>
    </div>

    <p class="auth__foot">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}">Inicia sesión</a>
    </p>

    <div class="auth__back">
        <a href="{{ route('home') }}" class="link-arrow">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver al inicio
        </a>
    </div>

</div>
@endsection
