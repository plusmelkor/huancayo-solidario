<?php

namespace Database\Seeders;

use App\Models\Area;
use App\Models\Distrito;
use Illuminate\Database\Seeder;

/**
 * Catálogos base: distritos de la provincia de Huancayo y áreas de voluntariado.
 */
class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $distritos = [
            'Huancayo', 'El Tambo', 'Chilca', 'Pilcomayo', 'Huancán', 'Sapallanga',
            'San Agustín de Cajas', 'Hualhuas', 'Sicaya', 'Huayucachi', 'Viques', 'Quilcas',
        ];
        foreach ($distritos as $nombre) {
            Distrito::firstOrCreate(['nombre' => $nombre]);
        }

        $areas = [
            ['Educación y reforzamiento escolar', 'Clases de apoyo, lectura y tareas para niños y adolescentes.', 'book'],
            ['Adulto mayor', 'Acompañamiento, visitas y actividades recreativas para personas mayores.', 'person-heart'],
            ['Alimentación y comedores', 'Apoyo en comedores populares, ollas comunes y colectas de alimentos.', 'basket'],
            ['Salud comunitaria', 'Apoyo logístico en campañas de salud organizadas por establecimientos autorizados.', 'heart-pulse'],
            ['Medio ambiente', 'Limpieza del río Shullcas, arborización y reciclaje.', 'tree'],
            ['Bienestar animal', 'Apoyo a albergues y campañas de adopción responsable.', 'emoji-smile'],
            ['Gestión de riesgos y emergencias', 'Apoyo ante heladas, lluvias intensas y otras emergencias.', 'shield-check'],
            ['Inclusión y discapacidad', 'Actividades con personas con discapacidad y sus familias.', 'universal-access'],
        ];
        foreach ($areas as [$nombre, $descripcion, $icono]) {
            Area::firstOrCreate(['nombre' => $nombre], ['descripcion' => $descripcion, 'icono' => $icono]);
        }
    }
}
