@extends('layouts.app')

@section('titulo', 'Editar actividad')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-3">Editar actividad</h1>
        <form method="POST" action="{{ route('org.actividades.update', $actividad) }}" class="card card-body" novalidate>
            @csrf
            @method('PUT')
            @include('org.actividades._form')
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-marca" type="submit">Guardar cambios</button>
                <a href="{{ route('org.actividades.index') }}" class="btn btn-outline-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection
