@extends('layouts.app')

@section('titulo', 'Editar área')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h1 class="h3 mb-3">Editar área</h1>
        <form method="POST" action="{{ route('admin.areas.update', $area) }}" class="card card-body" novalidate>
            @csrf
            @method('PUT')
            <div class="mb-2">
                <label for="nombre" class="form-label">Nombre *</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $area->nombre) }}" maxlength="80" class="form-control @error('nombre') is-invalid @enderror">
            </div>
            <div class="mb-2">
                <label for="descripcion" class="form-label">Descripción</label>
                <input id="descripcion" name="descripcion" value="{{ old('descripcion', $area->descripcion) }}" maxlength="255" class="form-control">
            </div>
            <div class="mb-3">
                <label for="icono" class="form-label">Ícono (Bootstrap Icons) *</label>
                <input id="icono" name="icono" value="{{ old('icono', $area->icono) }}" maxlength="40" class="form-control @error('icono') is-invalid @enderror">
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-marca" type="submit">Guardar</button>
                <a href="{{ route('admin.areas.index') }}" class="btn btn-outline-secondary">Volver</a>
            </div>
        </form>
    </div>
</div>
@endsection
