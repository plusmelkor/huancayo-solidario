<?php

namespace Database\Seeders;

use App\Models\Actividad;
use App\Models\Area;
use App\Models\Distrito;
use App\Models\Organizacion;
use App\Models\Postulacion;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Datos de demostración. Todas las personas y organizaciones son FICTICIAS.
 * Contraseña de todas las cuentas: password123
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogoSeeder::class);

        $distrito = fn (string $nombre) => Distrito::where('nombre', $nombre)->value('id');
        $area = fn (string $inicio) => Area::where('nombre', 'like', "{$inicio}%")->value('id');

        // Administrador
        $admin = $this->usuario('Administrador Huancayo Solidario', 'admin@huancayosolidario.pe', User::ROL_ADMIN, 'Huancayo');

        // Organizaciones (ficticias)
        $orgs = [
            ['Asociación Manos Wancas', 'ong', 'El Tambo', 'org1@huancayosolidario.pe', true,
                'Asociación juvenil que brinda reforzamiento escolar gratuito a niños de El Tambo y Pilcomayo.'],
            ['Comedor Popular Virgen de Cocharcas', 'comedor', 'Chilca', 'org2@huancayosolidario.pe', true,
                'Comedor que prepara a diario raciones para familias vulnerables de Chilca.'],
            ['Colectivo Shullcas Limpio', 'colectivo', 'Huancayo', 'org3@huancayosolidario.pe', true,
                'Vecinos que organizan jornadas de limpieza y arborización en las riberas del río Shullcas.'],
            ['Casa de Reposo Los Abuelitos de Huancán', 'otro', 'Huancán', 'org4@huancayosolidario.pe', false,
                'Hogar que acoge a adultos mayores en situación de abandono (pendiente de verificación).'],
        ];

        $organizaciones = [];
        foreach ($orgs as [$nombre, $tipo, $dist, $email, $verificada, $descripcion]) {
            $responsable = $this->usuario("Responsable de {$nombre}", $email, User::ROL_ORGANIZACION, $dist);
            $org = new Organizacion([
                'nombre' => $nombre,
                'tipo' => $tipo,
                'descripcion' => $descripcion,
                'distrito_id' => $distrito($dist),
                'email_contacto' => $email,
                'telefono' => '064'.random_int(200000, 299999),
            ]);
            $org->user_id = $responsable->id;
            $org->verificada = $verificada;
            $org->verificada_at = $verificada ? now() : null;
            $org->save();
            $organizaciones[] = $org;
        }

        // Voluntarios (ficticios)
        $nombres = ['Lucía Quispe Rojas', 'Diego Huamán Soto', 'Valeria Cárdenas Ponce', 'Jorge Rivera Llanos',
            'Camila Ccanto Meza', 'Renzo Palacios Vílchez', 'Mariela Sullca Ortiz', 'Andrés Taipe Espinoza'];
        $voluntarios = [];
        foreach ($nombres as $i => $nombre) {
            $voluntarios[] = $this->usuario($nombre, 'voluntario'.($i + 1).'@huancayosolidario.pe', User::ROL_VOLUNTARIO,
                ['Huancayo', 'El Tambo', 'Chilca', 'Pilcomayo'][$i % 4]);
        }

        [$manos, $comedor, $shullcas, $abuelitos] = $organizaciones;

        // Actividad ya realizada (para mostrar horas y constancias)
        $pasada = $this->actividad($shullcas, $area('Medio'), $distrito('Huancayo'), [
            'titulo' => 'Jornada de limpieza en la ribera del río Shullcas',
            'descripcion' => 'Recojo de residuos sólidos y segregación para reciclaje en el tramo del puente Huancayo. Se entregan guantes y bolsas.',
            'requisitos' => 'Ropa cómoda, gorro y botella de agua.',
            'lugar' => 'Puente Huancayo, ribera del río Shullcas',
            'fecha_inicio' => now()->subDays(10)->setTime(8, 0),
            'fecha_fin' => now()->subDays(10)->setTime(12, 0),
            'vacantes' => 20, 'horas_estimadas' => 4, 'estado' => Actividad::CERRADA,
        ]);
        foreach (array_slice($voluntarios, 0, 5) as $i => $v) {
            $this->postulacion($pasada, $v, $i < 4 ? Postulacion::ASISTIO : Postulacion::NO_ASISTIO, $i < 4 ? 4 : null);
        }

        // Actividades próximas
        $refuerzo = $this->actividad($manos, $area('Educación'), $distrito('El Tambo'), [
            'titulo' => 'Reforzamiento de matemática para primaria',
            'descripcion' => 'Apoyo a niños de 3.º a 6.º de primaria con tareas y ejercicios de matemática. Trabajo en grupos pequeños con supervisión de la asociación.',
            'requisitos' => 'Estudiante o egresado universitario. Paciencia y puntualidad.',
            'lugar' => 'Local comunal de La Esperanza, El Tambo',
            'fecha_inicio' => now()->addDays(5)->setTime(15, 0),
            'fecha_fin' => now()->addDays(5)->setTime(18, 0),
            'vacantes' => 8, 'horas_estimadas' => 3, 'estado' => Actividad::PUBLICADA,
        ]);
        $this->postulacion($refuerzo, $voluntarios[0], Postulacion::ACEPTADA);
        $this->postulacion($refuerzo, $voluntarios[1], Postulacion::PENDIENTE);
        $this->postulacion($refuerzo, $voluntarios[5], Postulacion::PENDIENTE);

        $this->actividad($comedor, $area('Alimentación'), $distrito('Chilca'), [
            'titulo' => 'Apoyo en la preparación de raciones',
            'descripcion' => 'Ayuda en el lavado y picado de insumos, servido y limpieza del comedor. Se atienden alrededor de 120 raciones diarias.',
            'requisitos' => 'Mandil y cabello recogido. Carné de sanidad deseable.',
            'lugar' => 'Jr. Ica s/n, Chilca',
            'fecha_inicio' => now()->addDays(3)->setTime(9, 0),
            'fecha_fin' => now()->addDays(3)->setTime(13, 0),
            'vacantes' => 5, 'horas_estimadas' => 4, 'estado' => Actividad::PUBLICADA,
        ]);

        $this->actividad($comedor, $area('Alimentación'), $distrito('Chilca'), [
            'titulo' => 'Colecta de alimentos no perecibles en mercados',
            'descripcion' => 'Recolección de donaciones en el Mercado Modelo y registro de lo recibido para el comedor.',
            'requisitos' => 'Mayor de 18 años.',
            'lugar' => 'Mercado Modelo de Huancayo',
            'fecha_inicio' => now()->addDays(12)->setTime(8, 0),
            'fecha_fin' => now()->addDays(12)->setTime(14, 0),
            'vacantes' => 10, 'horas_estimadas' => 6, 'estado' => Actividad::PUBLICADA,
        ]);

        $this->actividad($shullcas, $area('Medio'), $distrito('Pilcomayo'), [
            'titulo' => 'Arborización con especies nativas',
            'descripcion' => 'Plantación de quinuales y queñuas en el parque ecológico. Incluye charla de cuidado de plantones.',
            'requisitos' => 'Ropa de trabajo y bloqueador solar.',
            'lugar' => 'Parque ecológico de Pilcomayo',
            'fecha_inicio' => now()->addDays(20)->setTime(8, 30),
            'fecha_fin' => now()->addDays(20)->setTime(12, 30),
            'vacantes' => 25, 'horas_estimadas' => 4, 'estado' => Actividad::PUBLICADA,
        ]);

        // Borrador de una organización sin verificar (no aparece al público)
        $this->actividad($abuelitos, $area('Adulto'), $distrito('Huancán'), [
            'titulo' => 'Tarde de juegos de mesa con adultos mayores',
            'descripcion' => 'Acompañamiento y juegos de mesa con los residentes del hogar.',
            'lugar' => 'Av. Principal s/n, Huancán',
            'fecha_inicio' => now()->addDays(8)->setTime(15, 0),
            'fecha_fin' => now()->addDays(8)->setTime(17, 0),
            'vacantes' => 6, 'horas_estimadas' => 2, 'estado' => Actividad::BORRADOR,
        ]);

        $this->command?->info('Datos de demostración creados. Contraseña de todas las cuentas: password123');
        $this->command?->info("Admin: {$admin->email} | Organización: org1@huancayosolidario.pe | Voluntario: voluntario1@huancayosolidario.pe");
    }

    private function usuario(string $nombre, string $email, string $rol, string $distrito): User
    {
        $user = new User([
            'name' => $nombre,
            'email' => $email,
            'password' => 'password123',
            'telefono' => '9'.random_int(10000000, 99999999),
            'distrito_id' => Distrito::where('nombre', $distrito)->value('id'),
        ]);
        $user->rol = $rol;
        $user->activo = true;
        $user->acepto_privacidad_at = now();
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    private function actividad(Organizacion $org, int $areaId, int $distritoId, array $datos): Actividad
    {
        return $org->actividades()->create($datos + ['area_id' => $areaId, 'distrito_id' => $distritoId]);
    }

    private function postulacion(Actividad $actividad, User $voluntario, string $estado, ?int $horas = null): void
    {
        $p = new Postulacion(['mensaje' => 'Me gustaría apoyar en esta actividad.']);
        $p->actividad_id = $actividad->id;
        $p->user_id = $voluntario->id;
        $p->estado = $estado;
        $p->horas = $horas;
        $p->respondida_at = $estado === Postulacion::PENDIENTE ? null : now();
        if ($estado === Postulacion::ASISTIO) {
            $p->codigo_constancia = 'HS'.strtoupper(substr(md5($actividad->id.'-'.$voluntario->id), 0, 8));
        }
        $p->save();
    }
}
