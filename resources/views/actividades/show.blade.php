@extends('layouts.app')

@section('titulo', $actividad->titulo)

@section('contenido')
<nav aria-label="Ruta de navegación">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('actividades.index') }}">Actividades</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($actividad->titulo, 40) }}</li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <span class="badge text-bg-light border mb-2">
                    <i class="bi bi-{{ $actividad->area->icono }}" aria-hidden="true"></i> {{ $actividad->area->nombre }}
                </span>
                @if($actividad->estado !== \App\Models\Actividad::PUBLICADA)
                    <span class="badge text-bg-secondary mb-2">{{ $actividad->etiquetaEstado() }}</span>
                @endif
                <h1 class="h3">{{ $actividad->titulo }}</h1>
                <p class="text-muted">
                    Organiza:
                    @if($actividad->organizacion->verificada)
                        <a href="{{ route('organizaciones.show', $actividad->organizacion) }}">{{ $actividad->organizacion->nombre }}</a>
                        <i class="bi bi-patch-check-fill text-marca" title="Organización verificada" aria-label="Organización verificada"></i>
                    @else
                        {{ $actividad->organizacion->nombre }} <span class="badge text-bg-warning">Sin verificar</span>
                    @endif
                </p>

                <h2 class="h6 fw-bold mt-4">Descripción</h2>
                {{-- nl2br(e()) conserva los saltos de línea sin permitir HTML --}}
                <p>{!! nl2br(e($actividad->descripcion)) !!}</p>

                @if($actividad->requisitos)
                    <h2 class="h6 fw-bold mt-4">Requisitos</h2>
                    <p>{!! nl2br(e($actividad->requisitos)) !!}</p>
                @endif

                <div class="alert alert-light border small mt-4 mb-0">
                    <i class="bi bi-shield-check text-marca" aria-hidden="true"></i>
                    El voluntariado es gratuito. Ninguna organización puede cobrarte por participar ni pedirte
                    datos bancarios. Si ocurre, repórtalo al administrador.
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <ul class="list-group list-group-flush">
                <li class="list-group-item">
                    <i class="bi bi-calendar-event text-marca" aria-hidden="true"></i>
                    <strong>{{ $actividad->fecha_inicio->translatedFormat('l d \d\e F \d\e Y') }}</strong><br>
                    <span class="small">{{ $actividad->fecha_inicio->format('H:i') }} a {{ $actividad->fecha_fin->format('H:i') }}
                        @unless($actividad->fecha_inicio->isSameDay($actividad->fecha_fin))
                            (termina el {{ $actividad->fecha_fin->format('d/m/Y') }})
                        @endunless
                    </span>
                </li>
                <li class="list-group-item">
                    <i class="bi bi-geo-alt text-marca" aria-hidden="true"></i>
                    {{ $actividad->lugar }}<br>
                    <span class="small text-muted">{{ $actividad->distrito->nombre }}</span>
                </li>
                <li class="list-group-item">
                    <i class="bi bi-clock text-marca" aria-hidden="true"></i> {{ $actividad->horas_estimadas }} horas estimadas
                </li>
                <li class="list-group-item">
                    <i class="bi bi-people text-marca" aria-hidden="true"></i>
                    <strong>{{ $cuposDisponibles }}</strong> de {{ $actividad->vacantes }} vacantes disponibles
                </li>
            </ul>

            <div class="card-body">
                @guest
                    <p class="small mb-2">Para postular necesitas una cuenta de voluntario.</p>
                    <a href="{{ route('login') }}" class="btn btn-marca w-100 mb-2">Ingresar</a>
                    <a href="{{ route('registro') }}" class="btn btn-outline-secondary w-100">Crear cuenta</a>
                @else
                    @if(auth()->user()->esVoluntario())
                        @if($miPostulacion && $miPostulacion->estado !== \App\Models\Postulacion::CANCELADA)
                            <p class="mb-2">Tu postulación:
                                <span class="badge text-bg-{{ $miPostulacion->colorEstado() }}">{{ $miPostulacion->etiquetaEstado() }}</span>
                            </p>
                            <a href="{{ route('voluntario.postulaciones.index') }}" class="btn btn-outline-secondary w-100">Ver mis postulaciones</a>
                        @elseif(! $actividad->admitePostulaciones())
                            <div class="alert alert-secondary mb-0">Esta actividad ya no recibe postulaciones.</div>
                        @elseif($cuposDisponibles === 0)
                            <div class="alert alert-warning mb-0">Las vacantes están completas.</div>
                        @else
                            <form method="POST" action="{{ route('voluntario.postulaciones.store', $actividad) }}">
                                @csrf
                                <label for="mensaje" class="form-label">Mensaje para la organización <span class="text-muted">(opcional)</span></label>
                                <textarea id="mensaje" name="mensaje" rows="3" maxlength="500" class="form-control mb-2"
                                          placeholder="Cuéntales tu disponibilidad o experiencia">{{ old('mensaje') }}</textarea>
                                <button type="submit" class="btn btn-acento w-100">
                                    <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i> Postular
                                </button>
                            </form>
                        @endif
                    @elseif(auth()->user()->esOrganizacion() && auth()->user()->can('gestionar', $actividad))
                        <a href="{{ route('org.postulantes.index', $actividad) }}" class="btn btn-marca w-100 mb-2">Ver postulantes</a>
                        <a href="{{ route('org.actividades.edit', $actividad) }}" class="btn btn-outline-secondary w-100">Editar</a>
                    @else
                        <p class="small text-muted mb-0">Solo las cuentas de voluntario pueden postular.</p>
                    @endif
                @endguest
            </div>
        </div>
    </div>
</div>
@endsection
