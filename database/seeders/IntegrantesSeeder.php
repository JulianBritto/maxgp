<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IntegrantesSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $porArea = [
            'Mesa de ayuda' => [
                'Julian Britto',
                'Johan Asprilla',
                'Johan Esti Orobio',
                'Johan Esti Hurtado',
                'Marly Yuliana Muñoz',
                'Marly Yuliana Muñoz Pelaez',
                'Jasson Alexander Oviedo',
                'Jasson Alexander Oviedo lucano',
                'Duvan Dario Gongora',
                'Duvan Dario Gongora Quinonez',
                'Jorge Julian Guerra',
                'Jean Sebastian Giron',
                'Rolando Hernandez',
                'Johan Eduardo Quijano Garcia',
            ],
            'Operaciones nivel 2' => [
                'Andres Felipe Hernandez',
                'Jhon Alexis Marin',
                'Jhon Alexis Marin Rodriguez',
                'Kevin Landazuri',
                'Carlos Alberto Lopez Criollo',
            ],
            'Especialistas' => [
                'Kevin Andres Ramirez',
                'Kevin Andres Ramirez Guzman',
                'Ivan Dario Hurtado',
                'Steven Bedoya',
                'Jhon Steven Bedoya Ramirez',
            ],
            'Desarrollo cenam' => [
                'Jaider Valencia',
                'Jaider Duvan Valencia Segura',
                'Diego Alejandro Rojas',
                'Andres Moreno',
            ],
            'Desarrollo claro - colombia' => [
                'Camilo Alzate',
                'Juan Camilo Alzate',
                'Fredy Esteban Mercado',
                'Jhon Fredy Marin',
                'Abelardo Vergara',
            ],
            'Infraestructura AWS' => [
                'Sebastian Largo',
                'Jorge Eduardo Garzon',
            ],
            'Infraestructura claro - colombia' => [
                'Infraestructura 2',
            ],
        ];

        foreach ($porArea as $nombreArea => $integrantes) {
            DB::table('areas')->updateOrInsert(
                ['nombre' => $nombreArea],
                ['created_at' => $now, 'updated_at' => $now]
            );

            $areaId = DB::table('areas')->where('nombre', $nombreArea)->value('id');

            if (!$areaId) {
                continue;
            }

            foreach ($integrantes as $nombreIntegrante) {
                DB::table('integrantes')->updateOrInsert(
                    ['area_id' => $areaId, 'nombre' => $nombreIntegrante],
                    ['created_at' => $now, 'updated_at' => $now]
                );
            }
        }
    }
}
