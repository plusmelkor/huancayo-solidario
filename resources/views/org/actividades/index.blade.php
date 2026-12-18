@extends('layouts.app')

@section('titulo', 'Mis actividades')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Mis actividades</h1>
    <a href="{{ route('org.actividades.create') }}" class="btn btn-marca"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva actividad</a>
</div>

@if($actividades->isEmpty())
    <div class="alert alert-info">Todavía no registras actividades.</div>
@else
    <div class="table-responsive bg-white rounded border">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Actividad</th>
                    <th scope="col">Fecha</th>
                    <th scope="col">Estado</th>
                    <th scope="col">Voluntarios</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @foreach($actividades as $a)
                <tr>
                    <td>
                        <a href="{{ route('actividades.show', $a) }}">{{ $a->titulo }}</a>
                        <div class="small text-muted">{{ $a->area->nombre }} · {{ $a->distrito->nombre }}</div>
                    </td>
                    <td class="small">{{ $a->fecha_inicio->format('d/m/Y H:i') }}</td>
                    <td><span class="badge text-bg-{{ ['publicada' => 'success', 'borrador' => 'secondary', 'cerrada' => 'dark', 'cancelada' => 'danger'][$a->estado] ?? 'secondary' }}">{{ $a->etiquetaEstado() }}</span></td>
                    <td class="small">
                        {{ $a->aceptados_count }}/{{ $a->vacantes }}
                        @if($a->pendientes_count > 0)<span class="badge text-bg-warning">{{ $a->pendientes_count }} por responder</span>@endif
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('org.postulantes.index', $a) }}" class="btn btn-sm btn-outline-primary" title="Postulantes"><i class="bi bi-people" aria-hidden="true"></i><span class="visually-hidden">Postulantes</span></a>
                        <a href="{{ route('org.actividades.edit', $a) }}" class="btn btn-sm btn-outline-secondary" title="Editar"><i class="bi bi-pencil" aria-hidden="true"></i><span class="visually-hidden">Editar</span></a>
                        <form method="POST" action="{{ route('org.actividades.destroy', $a) }}" class="d-inline" data-confirmar="¿Eliminar esta actividad?">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" type="submit" title="Eliminar"><i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden">Eliminar</span></button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $actividades->links() }}</div>
@endif
@endsection
