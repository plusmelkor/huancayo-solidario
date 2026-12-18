@extends('layouts.app')

@section('titulo', 'Constancia de voluntariado')

@section('contenido')
<div class="d-flex justify-content-end gap-2 mb-3 no-imprimir">
    <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">Volver</a>
    <button type="button" id="btn-imprimir" class="btn btn-marca"><i class="bi bi-printer" aria-hidden="true"></i> Imprimir o guardar en PDF</button>
</div>

<div class="constancia text-center">
    <div class="sello mb-2"><i class="bi bi-award" aria-hidden="true"></i></div>
    <p class="text-uppercase small text-muted mb-1">Huancayo Solidario · Red de voluntariado</p>
    <h1 class="h2 fw-bold mb-4">Constancia de voluntariado</h1>

    <p class="fs-5">Se deja constancia de que</p>
    <p class="fs-3 fw-semibold text-marca">{{ $postulacion->voluntario->name }}</p>
    <p class="fs-5">
        participó como voluntario(a) en la actividad<br>
        <strong>«{{ $postulacion->actividad->titulo }}»</strong>,<br>
        organizada por <strong>{{ $postulacion->actividad->organizacion->nombre }}</strong>
        en {{ $postulacion->actividad->distrito->nombre }}, el
        {{ $postulacion->actividad->fecha_inicio->translatedFormat('d \d\e F \d\e Y') }},
        cumpliendo <strong>{{ $postulacion->horas }} hora(s)</strong> de servicio en el área de
        {{ $postulacion->actividad->area->nombre }}.
    </p>

    <hr class="my-4">
    <p class="small text-muted mb-0">
        Código de verificación: <strong>{{ $postulacion->codigo_constancia }}</strong><br>
        Verifícalo en {{ route('constancias.verificar') }}
    </p>
</div>
@endsection
