@extends('layouts.app')

@section('titulo', 'Mis postulaciones')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h1 class="h3 mb-0">Mis postulaciones</h1>
    <a href="{{ route('actividades.index') }}" class="btn btn-marca"><i class="bi bi-search" aria-hidden="true"></i> Buscar actividades</a>
</div>

@if($postulaciones->isEmpty())
    <div class="alert alert-info">Aún no postulaste a ninguna actividad. ¡Empieza buscando una cerca de tu distrito!</div>
@else
    <div class="table-responsive bg-white rounded border">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Actividad</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @foreach($postulaciones as $p)
                <tr>
                    <td>
                        <a href="{{ route('actividades.show', $p->actividad) }}">{{ $p->actividad->titulo }}</a>
                        <div class="small text-muted">{{ $p->actividad->organizacion->nombre }} · {{ $p->actividad->distrito->nombre }}</div>
                    </td>
                    <td class="small">{{ $p->actividad->fecha_inicio->format('d/m/Y H:i') }}</td>
                    <td>
                        <span class="badge text-bg-{{ $p->colorEstado() }}">{{ $p->etiquetaEstado() }}</span>
                        @if($p->estado === \App\Models\Postulacion::ASISTIO)
                            <div class="small text-muted">{{ $p->horas }} h</div>
                        @endif
                    </td>
                    <td class="text-end">
                        @can('cancelar', $p)
                            <form method="POST" action="{{ route('voluntario.postulaciones.cancelar', $p) }}" class="d-inline"
                                  data-confirmar="¿Cancelar tu postulación? Avisar a tiempo ayuda a la organización a reemplazarte.">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Cancelar</button>
                            </form>
                        @endcan
                        @if($p->estado === \App\Models\Postulacion::ASISTIO)
                            <a href="{{ route('constancias.show', $p) }}" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-award" aria-hidden="true"></i> Constancia
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $postulaciones->links() }}</div>
@endif
@endsection
