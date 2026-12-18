@extends('layouts.app')

@section('titulo', 'Nueva actividad')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <h1 class="h3 mb-3">Nueva actividad</h1>
        <form method="POST" action="{{ route('org.actividades.store') }}" class="card card-body" novalidate>
            @csrf
            @include('org.actividades._form')
            <div class="d-flex gap-2 mt-4">
                <button class="btn btn-marca" type="submit">Guardar</button>
                <a href="{{ route('org.actividades.index') }}" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </form>
    </div>
</div>
@endsection
