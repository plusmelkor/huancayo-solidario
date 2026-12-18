@extends('layouts.app')

@section('titulo', $organizacion->nombre)

@section('contenido')
<div class="card mb-4">
    <div class="card-body p-4">
        <h1 class="h3">{{ $organizacion->nombre }}
            <i class="bi bi-patch-check-fill text-marca" title="Organización verificada" aria-label="Organización verificada"></i>
        </h1>
        <p class="text-muted mb-3">
            {{ $organizacion->etiquetaTipo() }}
            @if($organizacion->distrito) · {{ $organizacion->distrito->nombre }} @endif
            @if($organizacion->verificada_at) · Verificada el {{ $organizacion->verificada_at->format('d/m/Y') }} @endif
        </p>
        <p>{!! nl2br(e($organizacion->descripcion)) !!}</p>

        <div class="row g-3 mt-2">
            <div class="col-6 col-md-3">
                <div class="indicador p-3"><div class="numero">{{ $realizadas }}</div><div class="small text-muted">Actividades realizadas</div></div>
            </div>
            <div class="col-6 col-md-3">
                <div class="indicador p-3"><div class="numero">{{ number_format($horasGeneradas) }}</div><div class="small text-muted">Horas de voluntariado</div></div>
            </div>
        </div>

        @if($organizacion->direccion || $organizacion->telefono || $organizacion->email_contacto)
            <h2 class="h6 fw-bold mt-4">Contacto institucional</h2>
            <ul class="list-unstyled small mb-0">
                @if($organizacion->direccion)<li><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $organizacion->direccion }}</li>@endif
                @if($organizacion->telefono)<li><i class="bi bi-telephone" aria-hidden="true"></i> {{ $organizacion->telefono }}</li>@endif
                @if($organizacion->email_contacto)<li><i class="bi bi-envelope" aria-hidden="true"></i> {{ $organizacion->email_contacto }}</li>@endif
            </ul>
        @endif
    </div>
</div>

<h2 class="h4 mb-3">Actividades abiertas</h2>
<div class="row g-3">
    @forelse($actividades as $actividad)
        @php($actividad->setRelation('organizacion', $organizacion))
        <div class="col-md-6 col-lg-4">
            @include('partials.tarjeta-actividad', ['actividad' => $actividad])
        </div>
    @empty
        <p class="text-muted">Esta organización no tiene actividades abiertas por ahora.</p>
    @endforelse
</div>
@endsection
