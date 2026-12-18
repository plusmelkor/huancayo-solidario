@extends('layouts.app')

@section('titulo', 'Verificar constancia')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <h1 class="h3">Verificar una constancia</h1>
        <p class="text-muted">Ingresa el código que aparece al pie de la constancia de voluntariado.</p>

        <form method="GET" action="{{ route('constancias.verificar') }}" class="input-group mb-4">
            <label for="codigo" class="visually-hidden">Código</label>
            <input id="codigo" name="codigo" class="form-control text-uppercase" maxlength="12"
                   value="{{ $codigo }}" placeholder="Ej.: HSAB12CD34" required>
            <button class="btn btn-marca" type="submit">Verificar</button>
        </form>

        @if($codigo)
            @if($postulacion)
                <div class="alert alert-success">
                    <h2 class="h5"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Constancia válida</h2>
                    <p class="mb-0">
                        <strong>{{ $postulacion->voluntario->name }}</strong> participó en
                        «{{ $postulacion->actividad->titulo }}», organizada por
                        {{ $postulacion->actividad->organizacion->nombre }}, el
                        {{ $postulacion->actividad->fecha_inicio->format('d/m/Y') }}, con
                        {{ $postulacion->horas }} hora(s) de voluntariado.
                    </p>
                </div>
            @else
                <div class="alert alert-danger">
                    <i class="bi bi-x-circle-fill" aria-hidden="true"></i>
                    No existe una constancia válida con el código «{{ $codigo }}».
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
