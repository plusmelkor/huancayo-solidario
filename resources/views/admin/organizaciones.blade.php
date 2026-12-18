@extends('layouts.app')

@section('titulo', 'Verificar organizaciones')

@section('contenido')
<h1 class="h3 mb-3">Organizaciones</h1>

<ul class="nav nav-pills mb-3">
    @foreach(['pendientes' => 'Por verificar', 'verificadas' => 'Verificadas', 'todas' => 'Todas'] as $valor => $texto)
        <li class="nav-item">
            <a class="nav-link @if($filtro === $valor) active @endif" href="{{ route('admin.organizaciones.index', ['estado' => $valor]) }}">{{ $texto }}</a>
        </li>
    @endforeach
</ul>

<div class="alert alert-light border small">
    Antes de verificar, confirma que la organización existe (RUC en SUNAT, llamada o visita) y que sus actividades son gratuitas para el voluntario.
</div>

@if($organizaciones->isEmpty())
    <div class="alert alert-info">No hay organizaciones en esta lista.</div>
@else
    <div class="table-responsive bg-white rounded border">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Organización</th>
                    <th scope="col">Responsable</th>
                    <th scope="col">Registro</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
            @foreach($organizaciones as $org)
                <tr>
                    <td>
                        <strong>{{ $org->nombre }}</strong>
                        <div class="small text-muted">{{ $org->etiquetaTipo() }} @if($org->ruc) · RUC {{ $org->ruc }} @endif @if($org->distrito) · {{ $org->distrito->nombre }} @endif</div>
                        <div class="small">{{ \Illuminate\Support\Str::limit($org->descripcion, 120) }}</div>
                    </td>
                    <td class="small">{{ $org->responsable->name }}<br>{{ $org->responsable->email }}</td>
                    <td class="small">{{ $org->created_at->format('d/m/Y') }}<br>{{ $org->actividades_count }} actividad(es)</td>
                    <td>
                        @if($org->verificada)
                            <span class="badge text-bg-success">Verificada</span>
                        @else
                            <span class="badge text-bg-warning">Pendiente</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if($org->verificada)
                            <form method="POST" action="{{ route('admin.organizaciones.revocar', $org) }}"
                                  data-confirmar="¿Retirar la verificación? Sus actividades dejarán de mostrarse al público.">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger" type="submit">Revocar</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.organizaciones.verificar', $org) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success" type="submit"><i class="bi bi-patch-check" aria-hidden="true"></i> Verificar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $organizaciones->links() }}</div>
@endif
@endsection
