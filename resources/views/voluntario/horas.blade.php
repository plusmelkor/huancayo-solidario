@extends('layouts.app')

@section('titulo', 'Mis horas')

@section('contenido')
<h1 class="h3 mb-3">Mis horas de voluntariado</h1>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="indicador p-4 h-100 text-center">
            <div class="numero display-5">{{ $totalHoras }}</div>
            <div class="text-muted">horas acumuladas</div>
            <div class="small text-muted mt-2">en {{ $asistencias->count() }} actividad(es)</div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="indicador p-4 h-100">
            <h2 class="h6 fw-bold">Horas por área</h2>
            @forelse($porArea as $area => $horas)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span>{{ $area }}</span><span>{{ $horas }} h</span></div>
                    <div class="barra" role="img" aria-label="{{ $area }}: {{ $horas }} horas">
                        <span style="width: {{ $totalHoras > 0 ? round($horas * 100 / $totalHoras) : 0 }}%"></span>
                    </div>
                </div>
            @empty
                <p class="text-muted small mb-0">Cuando una organización registre tu asistencia, tus horas aparecerán aquí.</p>
            @endforelse
        </div>
    </div>
</div>

@if($asistencias->isNotEmpty())
    <h2 class="h5">Constancias</h2>
    <div class="list-group">
        @foreach($asistencias as $p)
            <a href="{{ route('constancias.show', $p) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span>
                    <strong>{{ $p->actividad->titulo }}</strong><br>
                    <span class="small text-muted">{{ $p->actividad->organizacion->nombre }} · {{ $p->actividad->fecha_inicio->format('d/m/Y') }}</span>
                </span>
                <span class="badge text-bg-success">{{ $p->horas }} h</span>
            </a>
        @endforeach
    </div>
@endif
@endsection
