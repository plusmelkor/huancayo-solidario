@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Crear cuenta</h1>
                <p class="text-muted small">Los campos con * son obligatorios. Solo pedimos los datos necesarios para coordinar el voluntariado.</p>

                <form method="POST" action="{{ route('registro.store') }}" novalidate>
                    @csrf

                    <fieldset class="mb-4">
                        <legend class="form-label fw-semibold">¿Cómo quieres participar? *</legend>
                        <div class="row g-2">
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="tipo_cuenta" id="tipo_vol" value="voluntario"
                                       @checked(old('tipo_cuenta', 'voluntario') === 'voluntario')>
                                <label class="btn btn-outline-success w-100 py-3" for="tipo_vol">
                                    <i class="bi bi-person-raised-hand fs-4 d-block" aria-hidden="true"></i>
                                    Soy voluntario
                                </label>
                            </div>
                            <div class="col-sm-6">
                                <input type="radio" class="btn-check" name="tipo_cuenta" id="tipo_org" value="organizacion"
                                       @checked(old('tipo_cuenta') === 'organizacion')>
                                <label class="btn btn-outline-success w-100 py-3" for="tipo_org">
                                    <i class="bi bi-building fs-4 d-block" aria-hidden="true"></i>
                                    Represento a una organización
                                </label>
                            </div>
                        </div>
                    </fieldset>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Nombre completo *</label>
                            <input id="name" name="name" value="{{ old('name') }}" maxlength="100" required autocomplete="name"
                                   class="form-control @error('name') is-invalid @enderror">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Correo electrónico *</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150" required autocomplete="email"
                                   class="form-control @error('email') is-invalid @enderror">
                        </div>
                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Celular</label>
                            <input id="telefono" name="telefono" value="{{ old('telefono') }}" inputmode="numeric" maxlength="9"
                                   placeholder="9XXXXXXXX" autocomplete="tel"
                                   class="form-control @error('telefono') is-invalid @enderror">
                            <div class="form-text">Solo lo verá la organización si te acepta en una actividad.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="distrito_id" class="form-label">Distrito</label>
                            <select id="distrito_id" name="distrito_id" class="form-select @error('distrito_id') is-invalid @enderror">
                                <option value="">Seleccionar…</option>
                                @foreach($distritos as $distrito)
                                    <option value="{{ $distrito->id }}" @selected(old('distrito_id') == $distrito->id)>{{ $distrito->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Contraseña *</label>
                            <input type="password" id="password" name="password" required autocomplete="new-password"
                                   class="form-control @error('password') is-invalid @enderror" aria-describedby="ayuda-pass">
                            <div id="ayuda-pass" class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                        </div>
                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Repetir contraseña *</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" class="form-control">
                        </div>
                    </div>

                    <div id="campos-organizacion" class="border rounded p-3 mt-4 bg-light" hidden>
                        <h2 class="h6 fw-bold">Datos de la organización</h2>
                        <p class="small text-muted">El administrador revisará estos datos antes de que puedas publicar actividades.</p>
                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="org_nombre" class="form-label">Nombre de la organización *</label>
                                <input id="org_nombre" name="org_nombre" value="{{ old('org_nombre') }}" maxlength="150"
                                       class="form-control @error('org_nombre') is-invalid @enderror">
                            </div>
                            <div class="col-md-4">
                                <label for="org_ruc" class="form-label">RUC <span class="text-muted">(si tiene)</span></label>
                                <input id="org_ruc" name="org_ruc" value="{{ old('org_ruc') }}" inputmode="numeric" maxlength="11"
                                       class="form-control @error('org_ruc') is-invalid @enderror">
                            </div>
                            <div class="col-md-6">
                                <label for="org_tipo" class="form-label">Tipo *</label>
                                <select id="org_tipo" name="org_tipo" class="form-select @error('org_tipo') is-invalid @enderror">
                                    <option value="">Seleccionar…</option>
                                    @foreach($tiposOrganizacion as $valor => $texto)
                                        <option value="{{ $valor }}" @selected(old('org_tipo') === $valor)>{{ $texto }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="org_descripcion" class="form-label">¿Qué hace la organización? *</label>
                                <textarea id="org_descripcion" name="org_descripcion" rows="3" maxlength="2000"
                                          class="form-control @error('org_descripcion') is-invalid @enderror">{{ old('org_descripcion') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <div class="form-check">
                            <input class="form-check-input @error('acepta_privacidad') is-invalid @enderror" type="checkbox"
                                   name="acepta_privacidad" id="acepta_privacidad" value="1" @checked(old('acepta_privacidad'))>
                            <label class="form-check-label" for="acepta_privacidad">
                                Autorizo el uso de mis datos solo para coordinar actividades de voluntariado, según la
                                <a href="{{ route('privacidad') }}" target="_blank" rel="noopener">política de privacidad</a> (Ley N.º 29733). *
                            </label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input @error('declara_mayoria') is-invalid @enderror" type="checkbox"
                                   name="declara_mayoria" id="declara_mayoria" value="1" @checked(old('declara_mayoria'))>
                            <label class="form-check-label" for="declara_mayoria">Declaro ser mayor de 18 años. *</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-marca btn-lg w-100 mt-4">Crear cuenta</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
