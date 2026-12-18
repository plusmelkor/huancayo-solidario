@extends('layouts.app')

@section('titulo', 'Mi organización')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ $organizacion->nombre }}</h1>
        <span class="small text-muted">{{ $organizacion->etiquetaTipo() }}</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('org.datos.edit') }}" class="btn btn-outline-secondary"><i class="bi bi-pencil" aria-hidden="true"></i> Datos</a>
        <a href="{{ route('org.actividades.create') }}" class="btn btn-marca"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nueva actividad</a>
    </div>
</div>

@unless($organizacion->verificada)
    <div class="alert alert-warning">
        <i class="bi bi-hourglass-split" aria-hidden="true"></i>
        <strong>Tu organización está en revisión.</strong> Puedes preparar actividades como borrador; podrás publicarlas
        cuando el administrador verifique tus datos.
    </div>
@endunless

<div class="row g-3 mb-4">
    @php
        $tarjetas = [
            ['publicadas', 'Actividades abiertas', 'calendar-check'],
            ['pendientes', 'Postulaciones por responder', 'inbox'],
            ['voluntarios', 'Voluntarios que asistieron', 'people'],
            ['horas', 'Horas de voluntariado recibidas', 'hourglass-split'],
        ];
    @endphp
    @foreach($tarjetas as [$clave, $texto, $icono])
        <div class="col-6 col-lg-3">
            <div class="indicador p-3 h-100">
                <div class="numero">{{ number_format($resumen[$clave]) }}</div>
                <div class="small text-muted"><i class="bi bi-{{ $icono }}" aria-hidden="true"></i> {{ $texto }}</div>
            </div>
        </div>
    @endforeach
</div>

<h2 class="h5">Próximas actividades</h2>
@if($proximas->isEmpty())
    <p class="text-muted">No tienes actividades próximas. <a href="{{ route('org.actividades.create') }}">Crea la primera</a>.</p>
@else
    <div class="list-group">
        @foreach($proximas as $a)
            <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <strong>{{ $a->titulo }}</strong>
                    <span class="badge text-bg-{{ $a->estado === 'publicada' ? 'success' : 'secondary' }}">{{ $a->etiquetaEstado() }}</span><br>
                    <span class="small text-muted">{{ $a->fecha_inicio->format('d/m/Y H:i') }} · {{ $a->vacantes }} vacantes</span>
                </div>
                <a href="{{ route('org.postulantes.index', $a) }}" class="btn btn-sm btn-outline-primary">
                    Postulantes
                    @if($a->pendientes_count > 0)<span class="badge text-bg-warning">{{ $a->pendientes_count }}</span>@endif
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection
