<?php

use App\Http\Controllers\ActividadPublicaController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConstanciaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Organizacion;
use App\Http\Controllers\OrganizacionPublicaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\Voluntario;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas públicas
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'inicio'])->name('inicio');
Route::view('/privacidad', 'privacidad')->name('privacidad');

Route::get('/actividades', [ActividadPublicaController::class, 'index'])->name('actividades.index');
Route::get('/actividades/{actividad}', [ActividadPublicaController::class, 'show'])->name('actividades.show');

Route::get('/organizaciones', [OrganizacionPublicaController::class, 'index'])->name('organizaciones.index');
Route::get('/organizaciones/{organizacion}', [OrganizacionPublicaController::class, 'show'])->name('organizaciones.show');

// Verificación pública de una constancia por su código (sin datos personales adicionales)
Route::get('/verificar', [ConstanciaController::class, 'verificar'])->name('constancias.verificar');

/*
|--------------------------------------------------------------------------
| Autenticación
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::get('/registro', [AuthController::class, 'mostrarRegistro'])->name('registro');
    Route::post('/registro', [AuthController::class, 'registrar'])->middleware('throttle:10,1')->name('registro.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::put('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

    Route::get('/constancias/{postulacion}', [ConstanciaController::class, 'show'])->name('constancias.show');

    // Redirige al panel que corresponde según el rol
    Route::get('/panel', [HomeController::class, 'panel'])->name('panel');
});

/*
|--------------------------------------------------------------------------
| Voluntario
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:voluntario'])->prefix('voluntario')->name('voluntario.')->group(function () {
    Route::get('/postulaciones', [Voluntario\PostulacionController::class, 'index'])->name('postulaciones.index');
    Route::post('/actividades/{actividad}/postular', [Voluntario\PostulacionController::class, 'store'])->name('postulaciones.store');
    Route::patch('/postulaciones/{postulacion}/cancelar', [Voluntario\PostulacionController::class, 'cancelar'])->name('postulaciones.cancelar');
    Route::get('/horas', [Voluntario\PostulacionController::class, 'horas'])->name('horas');
});

/*
|--------------------------------------------------------------------------
| Organización
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:organizacion'])->prefix('organizacion')->name('org.')->group(function () {
    Route::get('/', [Organizacion\PanelController::class, 'index'])->name('panel');
    Route::get('/datos', [Organizacion\PanelController::class, 'edit'])->name('datos.edit');
    Route::put('/datos', [Organizacion\PanelController::class, 'update'])->name('datos.update');

    Route::resource('actividades', Organizacion\ActividadController::class)
        ->parameters(['actividades' => 'actividad'])
        ->except('show');

    Route::get('/actividades/{actividad}/postulantes', [Organizacion\PostulanteController::class, 'index'])->name('postulantes.index');
    Route::patch('/postulaciones/{postulacion}/responder', [Organizacion\PostulanteController::class, 'responder'])->name('postulantes.responder');
    Route::patch('/postulaciones/{postulacion}/asistencia', [Organizacion\PostulanteController::class, 'asistencia'])->name('postulantes.asistencia');
});

/*
|--------------------------------------------------------------------------
| Administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'rol:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/organizaciones', [Admin\OrganizacionController::class, 'index'])->name('organizaciones.index');
    Route::patch('/organizaciones/{organizacion}/verificar', [Admin\OrganizacionController::class, 'verificar'])->name('organizaciones.verificar');
    Route::patch('/organizaciones/{organizacion}/revocar', [Admin\OrganizacionController::class, 'revocar'])->name('organizaciones.revocar');

    Route::resource('areas', Admin\AreaController::class)->except(['show', 'create']);
    Route::resource('distritos', Admin\DistritoController::class)->except(['show', 'create']);

    Route::get('/usuarios', [Admin\UsuarioController::class, 'index'])->name('usuarios.index');
    Route::patch('/usuarios/{usuario}/estado', [Admin\UsuarioController::class, 'cambiarEstado'])->name('usuarios.estado');
});
