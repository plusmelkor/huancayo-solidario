{{-- Tarjeta de una actividad. Recibe $actividad con organizacion, area y distrito cargados. --}}
<div class="card h-100 tarjeta-actividad">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start mb-2 gap-2">
            <span class="fecha">
                <i class="bi bi-calendar-event" aria-hidden="true"></i>
                {{ $actividad->fecha_inicio->translatedFormat('D d M · H:i') }}
            </span>
            <span class="badge text-bg-light border">
                <i class="bi bi-{{ $actividad->area->icono }}" aria-hidden="true"></i> {{ $actividad->area->nombre }}
            </span>
        </div>
        <h3 class="h5 card-title">{{ $actividad->titulo }}</h3>
        <p class="small text-muted mb-2">
            <i class="bi bi-building" aria-hidden="true"></i> {{ $actividad->organizacion->nombre }}<br>
            <i class="bi bi-geo-alt" aria-hidden="true"></i> {{ $actividad->distrito->nombre }}
            · <i class="bi bi-clock" aria-hidden="true"></i> {{ $actividad->horas_estimadas }} h
        </p>
        <p class="card-text small flex-grow-1">{{ \Illuminate\Support\Str::limit($actividad->descripcion, 120) }}</p>
        <a href="{{ route('actividades.show', $actividad) }}" class="btn btn-marca btn-sm mt-2 align-self-start">
            Ver detalle<span class="visually-hidden"> de {{ $actividad->titulo }}</span>
        </a>
    </div>
</div>
