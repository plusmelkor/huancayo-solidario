<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Inicio') · Huancayo Solidario</title>
    {{-- Bootstrap 5.3 y Bootstrap Icons (licencia MIT) desde jsDelivr --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
<a href="#contenido" class="visually-hidden-focusable btn btn-light m-2">Saltar al contenido</a>

<nav class="navbar navbar-expand-lg navbar-dark bg-marca sticky-top" aria-label="Menú principal">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('inicio') }}">
            <i class="bi bi-people-fill" aria-hidden="true"></i> Huancayo Solidario
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('actividades.*')) active @endif" href="{{ route('actividades.index') }}">Actividades</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('organizaciones.*')) active @endif" href="{{ route('organizaciones.index') }}">Organizaciones</a></li>
                @auth
                    @if(auth()->user()->esVoluntario())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('voluntario.postulaciones.*')) active @endif" href="{{ route('voluntario.postulaciones.index') }}">Mis postulaciones</a></li>
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('voluntario.horas')) active @endif" href="{{ route('voluntario.horas') }}">Mis horas</a></li>
                    @elseif(auth()->user()->esOrganizacion())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('org.panel')) active @endif" href="{{ route('org.panel') }}">Mi organización</a></li>
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('org.actividades.*') || request()->routeIs('org.postulantes.*')) active @endif" href="{{ route('org.actividades.index') }}">Mis actividades</a></li>
                    @elseif(auth()->user()->esAdmin())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">Panel</a></li>
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('admin.organizaciones.*')) active @endif" href="{{ route('admin.organizaciones.index') }}">Verificar</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Catálogos</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.areas.index') }}">Áreas</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.distritos.index') }}">Distritos</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-light" id="btn-letra" aria-pressed="false"
                        title="Aumentar el tamaño de letra">
                    <i class="bi bi-type" aria-hidden="true"></i> A+
                </button>
                @auth
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle" aria-hidden="true"></i> {{ \Illuminate\Support\Str::words(auth()->user()->name, 2, '') }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->etiquetaRol() }}</span></li>
                            <li><a class="dropdown-item" href="{{ route('perfil.edit') }}">Mis datos</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item" type="submit">Cerrar sesión</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light">Ingresar</a>
                    <a href="{{ route('registro') }}" class="btn btn-sm btn-acento">Quiero ayudar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main id="contenido" class="flex-grow-1 py-4">
    <div class="container">
        @include('partials.mensajes')
        @yield('contenido')
    </div>
</main>

<footer class="bg-light border-top py-4 mt-auto">
    <div class="container small text-muted d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>Huancayo Solidario · Red de voluntariado de la provincia de Huancayo, Junín.</span>
        <span>
            <a href="{{ route('privacidad') }}">Privacidad y datos personales</a> ·
            <a href="{{ route('constancias.verificar') }}">Verificar constancia</a>
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
