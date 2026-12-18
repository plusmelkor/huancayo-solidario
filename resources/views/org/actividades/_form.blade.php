{{-- Formulario compartido por crear y editar actividad --}}
<div class="row g-3">
    <div class="col-12">
        <label for="titulo" class="form-label">Título *</label>
        <input id="titulo" name="titulo" value="{{ old('titulo', $actividad->titulo) }}" maxlength="150" required
               class="form-control @error('titulo') is-invalid @enderror" placeholder="Ej.: Reforzamiento de lectura para primaria">
    </div>
    <div class="col-md-6">
        <label for="area_id" class="form-label">Área *</label>
        <select id="area_id" name="area_id" required class="form-select @error('area_id') is-invalid @enderror">
            <option value="">Seleccionar…</option>
            @foreach($areas as $area)
                <option value="{{ $area->id }}" @selected(old('area_id', $actividad->area_id) == $area->id)>{{ $area->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label for="distrito_id" class="form-label">Distrito *</label>
        <select id="distrito_id" name="distrito_id" required class="form-select @error('distrito_id') is-invalid @enderror">
            <option value="">Seleccionar…</option>
            @foreach($distritos as $distrito)
                <option value="{{ $distrito->id }}" @selected(old('distrito_id', $actividad->distrito_id) == $distrito->id)>{{ $distrito->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-12">
        <label for="descripcion" class="form-label">Descripción *</label>
        <textarea id="descripcion" name="descripcion" rows="5" maxlength="3000" required
                  class="form-control @error('descripcion') is-invalid @enderror"
                  placeholder="¿Qué harán los voluntarios? ¿A quién beneficia?">{{ old('descripcion', $actividad->descripcion) }}</textarea>
    </div>
    <div class="col-12">
        <label for="requisitos" class="form-label">Requisitos</label>
        <textarea id="requisitos" name="requisitos" rows="2" maxlength="500"
                  class="form-control @error('requisitos') is-invalid @enderror">{{ old('requisitos', $actividad->requisitos) }}</textarea>
    </div>
    <div class="col-12">
        <label for="lugar" class="form-label">Lugar de encuentro *</label>
        <input id="lugar" name="lugar" value="{{ old('lugar', $actividad->lugar) }}" maxlength="200" required
               class="form-control @error('lugar') is-invalid @enderror" placeholder="Dirección o referencia pública (no domicilios particulares)">
    </div>
    <div class="col-md-6">
        <label for="fecha_inicio" class="form-label">Inicio *</label>
        <input type="datetime-local" id="fecha_inicio" name="fecha_inicio" required
               value="{{ old('fecha_inicio', $actividad->fecha_inicio?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('fecha_inicio') is-invalid @enderror">
    </div>
    <div class="col-md-6">
        <label for="fecha_fin" class="form-label">Fin *</label>
        <input type="datetime-local" id="fecha_fin" name="fecha_fin" required
               value="{{ old('fecha_fin', $actividad->fecha_fin?->format('Y-m-d\TH:i')) }}"
               class="form-control @error('fecha_fin') is-invalid @enderror">
    </div>
    <div class="col-md-4">
        <label for="vacantes" class="form-label">Vacantes *</label>
        <input type="number" id="vacantes" name="vacantes" min="1" max="500" required
               value="{{ old('vacantes', $actividad->vacantes) }}" class="form-control @error('vacantes') is-invalid @enderror">
    </div>
    <div class="col-md-4">
        <label for="horas_estimadas" class="form-label">Horas estimadas *</label>
        <input type="number" id="horas_estimadas" name="horas_estimadas" min="1" max="200" required
               value="{{ old('horas_estimadas', $actividad->horas_estimadas) }}" class="form-control @error('horas_estimadas') is-invalid @enderror">
    </div>
    <div class="col-md-4">
        <label for="estado" class="form-label">Estado *</label>
        <select id="estado" name="estado" class="form-select @error('estado') is-invalid @enderror">
            @foreach($estados as $valor => $texto)
                @if($actividad->exists || in_array($valor, ['borrador', 'publicada'], true))
                    <option value="{{ $valor }}" @selected(old('estado', $actividad->estado) === $valor)>{{ $texto }}</option>
                @endif
            @endforeach
        </select>
        @unless($organizacion->verificada)
            <div class="form-text text-warning-emphasis">Podrás publicar cuando tu organización sea verificada.</div>
        @endunless
    </div>
</div>
