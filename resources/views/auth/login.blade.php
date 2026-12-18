@extends('layouts.app')

@section('titulo', 'Ingresar')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Ingresar</h1>
                <form method="POST" action="{{ route('login.store') }}" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               autocomplete="email" class="form-control @error('email') is-invalid @enderror">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password" required autocomplete="current-password"
                               class="form-control @error('password') is-invalid @enderror">
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="recordar" id="recordar" value="1">
                        <label class="form-check-label" for="recordar">Mantener la sesión iniciada</label>
                    </div>
                    <button type="submit" class="btn btn-marca w-100">Ingresar</button>
                </form>
                <p class="small text-muted mt-3 mb-0">
                    ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a>.
                    Por seguridad, tras 5 intentos fallidos debes esperar un minuto.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
