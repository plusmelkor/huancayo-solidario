@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<section class="portada p-4 p-md-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="display-6 fw-bold">Tu tiempo puede cambiar Huancayo</h1>
            <p class="lead mb-4">
                Encuentra actividades de voluntariado cerca de ti y apoya a comedores populares,
                adultos mayores, escolares y al cuidado del río Shullcas. Las organizaciones son
                verificadas antes de publicar.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('actividades.index') }}" class="btn btn-acento btn-lg">
                    <i class="bi bi-search" aria-hidden="true"></i> Buscar actividades
                </a>
                @guest
                    <a href="{{ route('registro') }}" class="btn btn-outline-light btn-lg">Registrar mi organización</a>
                @endguest
            </div>
        </div>
        <div class="col-lg-5">
            <div class="row g-3 text-dark">
                @php
                    $tarjetas = [
                        ['actividades', 'Actividades abiertas', 'calendar-check'],
                        ['organizaciones', 'Organizaciones verificadas', 'patch-check'],
                        ['voluntarios', 'Voluntarios que ya ayudaron', 'people'],
                        ['horas', 'Horas de servicio', 'hourglass-split'],
                    ];
                @endphp
                @foreach($tarjetas as [$clave, $texto, $icono])
                    <div class="col-6">
                        <div class="indicador p-3 h-100">
                            <div class="numero">{{ number_format($indicadores[$clave]) }}</div>
                            <div class="small text-muted"><i class="bi bi-{{ $icono }}" aria-hidden="true"></i> {{ $texto }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="titulo-areas">
    <h2 id="titulo-areas" class="h4 mb-3">¿En qué te gustaría ayudar?</h2>
    <div class="d-flex flex-wrap gap-2">
        @foreach($areas as $area)
            <a class="chip-area" href="{{ route('actividades.index', ['area' => $area->id]) }}">
                <i class="bi bi-{{ $area->icono }} text-marca" aria-hidden="true"></i>
                {{ $area->nombre }}
                <span class="badge rounded-pill text-bg-light border">{{ $area->actividades_count }}</span>
            </a>
        @endforeach
    </div>
</section>

<section class="mb-5" aria-labelledby="titulo-proximas">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 id="titulo-proximas" class="h4 mb-0">Próximas actividades</h2>
        <a href="{{ route('actividades.index') }}">Ver todas <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </div>
    <div class="row g-3">
        @forelse($proximas as $actividad)
            <div class="col-md-6 col-lg-4">
                @include('partials.tarjeta-actividad', ['actividad' => $actividad])
            </div>
        @empty
            <p class="text-muted">Por ahora no hay actividades publicadas. Vuelve pronto.</p>
        @endforelse
    </div>
</section>

<section class="row g-3 mb-3" aria-labelledby="titulo-como">
    <h2 id="titulo-como" class="h4">¿Cómo funciona?</h2>
    @php
        $pasos = [
            ['1', 'Crea tu cuenta', 'Como voluntario o como organización. Solo pedimos los datos necesarios.'],
            ['2', 'Postula o publica', 'Los voluntarios postulan; las organizaciones verificadas aceptan según sus vacantes.'],
            ['3', 'Ayuda y suma horas', 'Al registrar tu asistencia recibes una constancia con código de verificación.'],
        ];
    @endphp
    @foreach($pasos as [$n, $titulo, $texto])
        <div class="col-md-4">
            <div class="indicador p-3 h-100">
                <span class="badge bg-marca rounded-circle fs-6 mb-2">{{ $n }}</span>
                <h3 class="h6 fw-bold">{{ $titulo }}</h3>
                <p class="small mb-0 text-muted">{{ $texto }}</p>
            </div>
        </div>
    @endforeach
</section>
@endsection
