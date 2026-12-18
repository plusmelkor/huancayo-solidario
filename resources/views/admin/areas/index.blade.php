@extends('layouts.app')

@section('titulo', 'Áreas')

@section('contenido')
<h1 class="h3 mb-3">Áreas de voluntariado</h1>

<div class="row g-4">
    <div class="col-lg-4">
        <form method="POST" action="{{ route('admin.areas.store') }}" class="card card-body" novalidate>
            @csrf
            <h2 class="h6 fw-bold">Nueva área</h2>
            <div class="mb-2">
                <label for="nombre" class="form-label">Nombre *</label>
                <input id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="80" class="form-control @error('nombre') is-invalid @enderror">
            </div>
            <div class="mb-2">
                <label for="descripcion" class="form-label">Descripción</label>
                <input id="descripcion" name="descripcion" value="{{ old('descripcion') }}" maxlength="255" class="form-control">
            </div>
            <div class="mb-3">
                <label for="icono" class="form-label">Ícono (Bootstrap Icons) *</label>
                <input id="icono" name="icono" value="{{ old('icono', 'heart') }}" maxlength="40" class="form-control @error('icono') is-invalid @enderror">
            </div>
            <button class="btn btn-marca" type="submit">Agregar</button>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive bg-white rounded border">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Área</th><th scope="col">Actividades</th><th scope="col" class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                @foreach($areas as $area)
                    <tr>
                        <td>
                            <i class="bi bi-{{ $area->icono }} text-marca" aria-hidden="true"></i> <strong>{{ $area->nombre }}</strong>
                            <div class="small text-muted">{{ $area->descripcion }}</div>
                        </td>
                        <td>{{ $area->actividades_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.areas.edit', $area) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form method="POST" action="{{ route('admin.areas.destroy', $area) }}" class="d-inline" data-confirmar="¿Eliminar el área?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
