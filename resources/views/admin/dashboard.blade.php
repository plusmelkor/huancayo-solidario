@extends('layouts.app')

@section('titulo', 'Panel del administrador')

@section('contenido')
<h1 class="h3 mb-3">Panel del administrador</h1>

@if($indicadores['por_verificar'] > 0)
    <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span><i class="bi bi-hourglass-split" aria-hidden="true"></i> Hay {{ $indicadores['por_verificar'] }} organización(es) esperando verificación.</span>
        <a href="{{ route('admin.organizaciones.index') }}" class="btn btn-sm btn-warning">Revisar</a>
    </div>
@endif

<div class="row g-3 mb-4">
    @php
        $tarjetas = [
            ['voluntarios', 'Voluntarios registrados', 'person-raised-hand'],
            ['organizaciones', 'Organizaciones verificadas', 'patch-check'],
            ['actividades', 'Actividades publicadas', 'calendar-check'],
            ['postulaciones', 'Postulaciones', 'inbox'],
            ['horas', 'Horas de voluntariado', 'hourglass-split'],
        ];
    @endphp
    @foreach($tarjetas as [$clave, $texto, $icono])
        <div class="col-6 col-md-4 col-xl">
            <div class="indicador p-3 h-100">
                <div class="numero">{{ number_format($indicadores[$clave]) }}</div>
                <div class="small text-muted"><i class="bi bi-{{ $icono }}" aria-hidden="true"></i> {{ $texto }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="indicador p-4 h-100">
            <h2 class="h6 fw-bold">Horas de voluntariado por área</h2>
            @foreach($horasPorArea as $fila)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span>{{ $fila->nombre }}</span><span>{{ (int) $fila->horas }} h</span></div>
                    <div class="barra" role="img" aria-label="{{ $fila->nombre }}: {{ (int) $fila->horas }} horas">
                        <span style="width: {{ round(((int) $fila->horas) * 100 / $maxHoras) }}%"></span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="col-lg-6">
        <div class="indicador p-4 h-100">
            <h2 class="h6 fw-bold">Actividades por distrito</h2>
            <p class="small text-muted">Ayuda a detectar distritos que reciben menos apoyo.</p>
            @foreach($actividadesPorDistrito as $d)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span>{{ $d->nombre }}</span><span>{{ $d->actividades_count }}</span></div>
                    <div class="barra" role="img" aria-label="{{ $d->nombre }}: {{ $d->actividades_count }} actividades">
                        <span style="width: {{ round($d->actividades_count * 100 / $maxActividades) }}%"></span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
