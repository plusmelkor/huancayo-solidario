@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
<h1 class="h3 mb-3">Usuarios</h1>

<form method="GET" action="{{ route('admin.usuarios.index') }}" class="row g-2 mb-3" role="search">
    <div class="col-md-6">
        <label for="q" class="visually-hidden">Buscar</label>
        <input id="q" name="q" value="{{ $filtros['q'] ?? '' }}" maxlength="80" class="form-control" placeholder="Nombre o correo">
    </div>
    <div class="col-md-4">
        <label for="rol" class="visually-hidden">Rol</label>
        <select id="rol" name="rol" class="form-select">
            <option value="">Todos los roles</option>
            @foreach(['voluntario' => 'Voluntario', 'organizacion' => 'Organización', 'admin' => 'Administrador'] as $valor => $texto)
                <option value="{{ $valor }}" @selected(($filtros['rol'] ?? '') === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-marca" type="submit">Filtrar</button></div>
</form>

<div class="table-responsive bg-white rounded border">
    <table class="table align-middle mb-0">
        <thead class="table-light">
            <tr><th scope="col">Nombre</th><th scope="col">Correo</th><th scope="col">Rol</th><th scope="col">Estado</th><th scope="col" class="text-end">Acción</th></tr>
        </thead>
        <tbody>
        @foreach($usuarios as $u)
            <tr>
                <td>{{ $u->name }}</td>
                <td class="small">{{ $u->email }}</td>
                <td><span class="badge text-bg-light border">{{ $u->etiquetaRol() }}</span></td>
                <td>
                    @if($u->activo)<span class="badge text-bg-success">Activo</span>@else<span class="badge text-bg-secondary">Desactivado</span>@endif
                </td>
                <td class="text-end">
                    @unless($u->is(auth()->user()))
                        <form method="POST" action="{{ route('admin.usuarios.estado', $u) }}" class="d-inline"
                              data-confirmar="{{ $u->activo ? '¿Desactivar esta cuenta? La persona no podrá ingresar.' : '¿Activar esta cuenta?' }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm {{ $u->activo ? 'btn-outline-danger' : 'btn-outline-success' }}" type="submit">
                                {{ $u->activo ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
