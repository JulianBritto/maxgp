<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreasSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $areas = [
            'Mesa de ayuda',
            'Operaciones nivel 2',
            'Especialistas',
            'Desarrollo cenam',
            'Desarrollo claro - colombia',
            'Infraestructura AWS',
            'Infraestructura claro - colombia',
        ];

        foreach ($areas as $nombre) {
            DB::table('areas')->updateOrInsert(
                ['nombre' => $nombre],
                ['created_at' => $now, 'updated_at' => $now]
            );
        }
    }
}
