@extends('layouts.app')

@section('titulo', 'Postulantes')

@section('contenido')
<nav aria-label="Ruta de navegación">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('org.actividades.index') }}">Mis actividades</a></li>
        <li class="breadcrumb-item active" aria-current="page">Postulantes</li>
    </ol>
</nav>

<h1 class="h3">{{ $actividad->titulo }}</h1>
<p class="text-muted">
    {{ $actividad->fecha_inicio->format('d/m/Y H:i') }} · {{ $actividad->lugar }} ·
    <strong>{{ $cuposDisponibles }}</strong> de {{ $actividad->vacantes }} vacantes libres
</p>

<div class="alert alert-light border small">
    <i class="bi bi-lock" aria-hidden="true"></i>
    El correo y el celular de cada voluntario se muestran solo después de aceptar su postulación.
    Úsalos únicamente para coordinar esta actividad.
</div>

@if($postulaciones->isEmpty())
    <div class="alert alert-info">Aún no hay postulaciones para esta actividad.</div>
@else
    <div class="table-responsive bg-white rounded border">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Voluntario</th>
                    <th scope="col">Mensaje</th>
                    <th scope="col">Estado</th>
                    <th scope="col" class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @foreach($postulaciones as $p)
                <tr>
                    <td>
                        <strong>{{ $p->voluntario->name }}</strong>
                        <div class="small text-muted">
                            {{ $p->voluntario->distrito?->nombre ?? 'Distrito no indicado' }}
                            @if($p->voluntario->habilidades)<br>{{ $p->voluntario->habilidades }}@endif
                        </div>
                        @if($p->contactoVisible())
                            <div class="small mt-1">
                                <i class="bi bi-envelope" aria-hidden="true"></i> {{ $p->voluntario->email }}
                                @if($p->voluntario->telefono)<br><i class="bi bi-phone" aria-hidden="true"></i> {{ $p->voluntario->telefono }}@endif
                            </div>
                        @endif
                    </td>
                    <td class="small" style="max-width: 18rem;">{{ $p->mensaje ?: '—' }}</td>
                    <td>
                        <span class="badge text-bg-{{ $p->colorEstado() }}">{{ $p->etiquetaEstado() }}</span>
                        @if($p->estado === 'asistio')<div class="small">{{ $p->horas }} h</div>@endif
                    </td>
                    <td class="text-end">
                        @if($p->estado === 'pendiente')
                            <form method="POST" action="{{ route('org.postulantes.responder', $p) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="accion" value="aceptar">
                                <button class="btn btn-sm btn-success" type="submit" @disabled($cuposDisponibles === 0)>Aceptar</button>
                            </form>
                            <form method="POST" action="{{ route('org.postulantes.responder', $p) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="accion" value="rechazar">
                                <button class="btn btn-sm btn-outline-secondary" type="submit">No seleccionar</button>
                            </form>
                        @elseif(in_array($p->estado, ['aceptada', 'asistio', 'no_asistio'], true) && $actividad->yaInicio())
                            <form method="POST" action="{{ route('org.postulantes.asistencia', $p) }}" class="d-flex flex-wrap gap-1 justify-content-end align-items-center">
                                @csrf @method('PATCH')
                                <label class="visually-hidden" for="horas-{{ $p->id }}">Horas</label>
                                <input type="number" id="horas-{{ $p->id }}" name="horas" min="1" max="200" style="width: 5rem;"
                                       class="form-control form-control-sm" value="{{ $p->horas ?? $actividad->horas_estimadas }}">
                                <button class="btn btn-sm btn-success" name="resultado" value="asistio" type="submit">Asistió</button>
                                <button class="btn btn-sm btn-outline-danger" name="resultado" value="no_asistio" type="submit">No asistió</button>
                            </form>
                        @elseif($p->estado === 'aceptada')
                            <form method="POST" action="{{ route('org.postulantes.responder', $p) }}" class="d-inline"
                                  data-confirmar="¿Retirar a este voluntario de la actividad?">
                                @csrf @method('PATCH')
                                <input type="hidden" name="accion" value="rechazar">
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Retirar</button>
                            </form>
                            <div class="small text-muted mt-1">La asistencia se registra desde el inicio de la actividad.</div>
                        @else
                            <span class="small text-muted">—</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
