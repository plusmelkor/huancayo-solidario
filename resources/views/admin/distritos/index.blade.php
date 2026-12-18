@extends('layouts.app')

@section('titulo', 'Distritos')

@section('contenido')
<h1 class="h3 mb-3">Distritos</h1>

<div class="row g-4">
    <div class="col-lg-4">
        <form method="POST" action="{{ route('admin.distritos.store') }}" class="card card-body" novalidate>
            @csrf
            <h2 class="h6 fw-bold">Nuevo distrito</h2>
            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre *</label>
                <input id="nombre" name="nombre" value="{{ old('nombre') }}" maxlength="80" class="form-control @error('nombre') is-invalid @enderror">
            </div>
            <button class="btn btn-marca" type="submit">Agregar</button>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="table-responsive bg-white rounded border">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Distrito</th><th scope="col">Actividades</th><th scope="col" class="text-end">Acciones</th></tr>
                </thead>
                <tbody>
                @foreach($distritos as $distrito)
                    <tr>
                        <td>{{ $distrito->nombre }}</td>
                        <td>{{ $distrito->actividades_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.distritos.edit', $distrito) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            <form method="POST" action="{{ route('admin.distritos.destroy', $distrito) }}" class="d-inline" data-confirmar="¿Eliminar el distrito?">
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
