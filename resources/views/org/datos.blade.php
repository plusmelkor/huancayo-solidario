@extends('layouts.app')

@section('titulo', 'Datos de la organización')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h3 mb-3">Datos de la organización</h1>
        <form method="POST" action="{{ route('org.datos.update') }}" class="card card-body" novalidate>
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="nombre" class="form-label">Nombre *</label>
                    <input id="nombre" name="nombre" value="{{ old('nombre', $organizacion->nombre) }}" maxlength="150" class="form-control @error('nombre') is-invalid @enderror">
                </div>
                <div class="col-md-4">
                    <label for="ruc" class="form-label">RUC</label>
                    <input id="ruc" name="ruc" value="{{ old('ruc', $organizacion->ruc) }}" maxlength="11" inputmode="numeric" class="form-control @error('ruc') is-invalid @enderror">
                </div>
                <div class="col-md-6">
                    <label for="tipo" class="form-label">Tipo *</label>
                    <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                        @foreach($tipos as $valor => $texto)
                            <option value="{{ $valor }}" @selected(old('tipo', $organizacion->tipo) === $valor)>{{ $texto }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="distrito_id" class="form-label">Distrito</label>
                    <select id="distrito_id" name="distrito_id" class="form-select">
                        <option value="">Seleccionar…</option>
                        @foreach($distritos as $distrito)
                            <option value="{{ $distrito->id }}" @selected(old('distrito_id', $organizacion->distrito_id) == $distrito->id)>{{ $distrito->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label for="descripcion" class="form-label">Descripción *</label>
                    <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $organizacion->descripcion) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label for="direccion" class="form-label">Dirección institucional</label>
                    <input id="direccion" name="direccion" value="{{ old('direccion', $organizacion->direccion) }}" maxlength="200" class="form-control">
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono institucional</label>
                    <input id="telefono" name="telefono" value="{{ old('telefono', $organizacion->telefono) }}" maxlength="9" inputmode="numeric" class="form-control @error('telefono') is-invalid @enderror">
                </div>
                <div class="col-md-6">
                    <label for="email_contacto" class="form-label">Correo de contacto</label>
                    <input type="email" id="email_contacto" name="email_contacto" value="{{ old('email_contacto', $organizacion->email_contacto) }}" maxlength="150" class="form-control @error('email_contacto') is-invalid @enderror">
                </div>
            </div>
            <p class="small text-muted mt-3 mb-0">Estos datos se muestran públicamente en el directorio de organizaciones.</p>
            <div class="mt-3"><button class="btn btn-marca" type="submit">Guardar</button></div>
        </form>
    </div>
</div>
@endsection
