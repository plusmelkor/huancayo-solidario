@extends('layouts.app')

@section('titulo', 'Organizaciones')

@section('contenido')
<h1 class="h3">Organizaciones verificadas</h1>
<p class="text-muted">Cada organización fue revisada por el administrador antes de poder publicar convocatorias.</p>

<div class="row g-3">
    @forelse($organizaciones as $org)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 tarjeta-actividad">
                <div class="card-body">
                    <h2 class="h5">
                        <a href="{{ route('organizaciones.show', $org) }}" class="text-decoration-none">{{ $org->nombre }}</a>
                        <i class="bi bi-patch-check-fill text-marca" aria-label="Verificada"></i>
                    </h2>
                    <p class="small text-muted mb-2">
                        {{ $org->etiquetaTipo() }}
                        @if($org->distrito) · {{ $org->distrito->nombre }} @endif
                    </p>
                    <p class="small">{{ \Illuminate\Support\Str::limit($org->descripcion, 140) }}</p>
                    <span class="badge text-bg-light border">{{ $org->actividades_count }} actividad(es) abierta(s)</span>
                </div>
            </div>
        </div>
    @empty
        <p class="text-muted">Aún no hay organizaciones verificadas.</p>
    @endforelse
</div>

<div class="mt-4">{{ $organizaciones->links() }}</div>
@endsection
