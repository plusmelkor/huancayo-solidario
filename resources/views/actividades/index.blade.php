@extends('layouts.app')

@section('titulo', 'Actividades')

@section('contenido')
<h1 class="h3 mb-3">Actividades de voluntariado</h1>

<form method="GET" action="{{ route('actividades.index') }}" class="card card-body mb-4" role="search">
    <div class="row g-2 align-items-end">
        <div class="col-md-5">
            <label for="q" class="form-label">Buscar</label>
            <input type="search" id="q" name="q" class="form-control" maxlength="80"
                   value="{{ $filtros['q'] ?? '' }}" placeholder="Ej.: reforzamiento, limpieza, comedor">
        </div>
        <div class="col-md-3">
            <label for="area" class="form-label">Área</label>
            <select id="area" name="area" class="form-select">
                <option value="">Todas</option>
                @foreach($areas as $area)
                    <option value="{{ $area->id }}" @selected(($filtros['area'] ?? null) == $area->id)>{{ $area->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label for="distrito" class="form-label">Distrito</label>
            <select id="distrito" name="distrito" class="form-select">
                <option value="">Todos</option>
                @foreach($distritos as $distrito)
                    <option value="{{ $distrito->id }}" @selected(($filtros['distrito'] ?? null) == $distrito->id)>{{ $distrito->nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid">
            <button class="btn btn-marca" type="submit"><i class="bi bi-funnel" aria-hidden="true"></i> Filtrar</button>
        </div>
    </div>
</form>

<p class="text-muted small" aria-live="polite">{{ $actividades->total() }} actividad(es) encontrada(s)</p>

<div class="row g-3">
    @forelse($actividades as $actividad)
        <div class="col-md-6 col-lg-4">
            @include('partials.tarjeta-actividad', ['actividad' => $actividad])
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">No hay actividades con esos filtros. Prueba con otra área o distrito.</div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $actividades->links() }}</div>
@endsection
