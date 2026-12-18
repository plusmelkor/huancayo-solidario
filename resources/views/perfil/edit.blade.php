@extends('layouts.app')

@section('titulo', 'Mis datos')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Mis datos</h1>
        <form method="POST" action="{{ route('perfil.update') }}" class="card card-body" novalidate>
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label">Nombre completo *</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" maxlength="100" required class="form-control @error('name') is-invalid @enderror">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Correo electrónico *</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" maxlength="150" required class="form-control @error('email') is-invalid @enderror">
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Celular</label>
                    <input id="telefono" name="telefono" value="{{ old('telefono', $user->telefono) }}" maxlength="9" inputmode="numeric" class="form-control @error('telefono') is-invalid @enderror">
                </div>
                <div class="col-md-6">
                    <label for="distrito_id" class="form-label">Distrito</label>
                    <select id="distrito_id" name="distrito_id" class="form-select">
                        <option value="">Seleccionar…</option>
                        @foreach($distritos as $distrito)
                            <option value="{{ $distrito->id }}" @selected(old('distrito_id', $user->distrito_id) == $distrito->id)>{{ $distrito->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                @if($user->esVoluntario())
                    <div class="col-12">
                        <label for="habilidades" class="form-label">Habilidades o intereses</label>
                        <input id="habilidades" name="habilidades" value="{{ old('habilidades', $user->habilidades) }}" maxlength="255"
                               class="form-control" placeholder="Ej.: enseñanza de matemática, primeros auxilios, cocina">
                    </div>
                @endif
            </div>

            <h2 class="h6 fw-bold mt-4">Cambiar contraseña <span class="text-muted fw-normal">(opcional)</span></h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="password_actual" class="form-label">Contraseña actual</label>
                    <input type="password" id="password_actual" name="password_actual" autocomplete="current-password" class="form-control @error('password_actual') is-invalid @enderror">
                </div>
                <div class="col-md-4">
                    <label for="password" class="form-label">Nueva contraseña</label>
                    <input type="password" id="password" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror">
                </div>
                <div class="col-md-4">
                    <label for="password_confirmation" class="form-label">Repetir nueva contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" class="form-control">
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-marca">Guardar cambios</button>
            </div>
        </form>
        <p class="small text-muted mt-3">
            Aceptaste la política de privacidad el {{ $user->acepto_privacidad_at?->format('d/m/Y') ?? '—' }}.
            Para eliminar tu cuenta, escribe al administrador.
        </p>
    </div>
</div>
@endsection
