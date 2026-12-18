@extends('layouts.app')

@section('titulo', 'Editar distrito')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 mb-3">Editar distrito</h1>
        <form method="POST" action="{{ route('admin.distritos.update', $distrito) }}" class="card card-body" novalidate>
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $distrito->nombre) }}" maxlength="80" class="form-control @error('nombre') is-invalid @enderror">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-marca" type="submit">Guardar</button>
                <a href="{{ route('admin.distritos.index') }}" class="btn btn-outline-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection
