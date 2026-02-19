<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CasosSeeder extends Seeder
{
    private function resolveAreaNombre(array $row): ?string
    {
        $tipo = mb_strtolower((string)($row['tipo'] ?? ''));
        $actividad = mb_strtolower((string)($row['actividad_actual'] ?? ''));

        if (str_contains($actividad, 'especialista')) {
            return 'Especialistas';
        }

        if (str_contains($tipo, 'infraestructura') || str_contains($actividad, 'infraestructura')) {
            return 'Infraestructura claro - colombia';
        }

        if (str_contains($actividad, 'soporte (nivel i)') || str_contains($actividad, 'nivel i')) {
            return 'Mesa de ayuda';
        }

        if (str_contains($actividad, 'diagnosticar') || str_contains($actividad, 'prioridad')) {
            return 'Operaciones nivel 2';
        }

        if (str_contains($tipo, 'despliegue')) {
            return 'Operaciones nivel 2';
        }

        return null;
    }

    private function resolveAreaId(?string $areaNombre): ?int
    {
        if (!$areaNombre) return null;
        return DB::table('areas')->where('nombre', $areaNombre)->value('id');
    }

    public function run(): void
    {
        if (!Schema::hasTable('casos')) {
            return;
        }

        $now = now();

        $rows = [
            [
                'nro_caso' => 'SS-12668',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Domiciliacion - Referencias no reflejadas en reporte de domiciliacion activa // INC00000268068',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 11:48:00',
                'fecha_cierre' => null,
                'creador' => 'Johan Esti Hurtado',
                'asignado_a' => 'Jhon Alexis Marin Rodriguez',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-16 12:01:00',
            ],
            [
                'nro_caso' => 'SS-12667',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Seguimiento Alertamientos Dynatrace // Portal de pagos',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 11:48:00',
                'fecha_cierre' => null,
                'creador' => 'Jasson Alexander Oviedo lucano',
                'asignado_a' => 'Jasson Alexander Oviedo lucano',
                'actividad_actual' => 'Diagnosticar y dar Prioridad',
                'criticidad' => null,
                'fecha_ult_actividad' => '2026-02-16 11:51:00',
            ],
            [
                'nro_caso' => 'SS-12665',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Aplicacion de Pagos | Inconsistencias en pagos // INC00000268075',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 10:35:00',
                'fecha_cierre' => null,
                'creador' => 'Marly Yuliana Muñoz Pelaez',
                'asignado_a' => 'Andres Felipe Hernandez',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-16 11:52:00',
            ],
            [
                'nro_caso' => 'SS-12664',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Correo- cambio de apuntamiento',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 10:11:00',
                'fecha_cierre' => null,
                'creador' => 'Marly Yuliana Muñoz Pelaez',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-16 11:38:00',
            ],
            [
                'nro_caso' => 'SS-12662',
                'cliente' => 'Claro Cenam',
                'contacto' => 'Sergio Reyes',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Solicitud ajuste icono WhatsApp comprobante de pago eSIM',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 09:26:00',
                'fecha_cierre' => null,
                'creador' => 'Jaider Duvan Valencia Segura',
                'asignado_a' => 'Jaider Duvan Valencia Segura',
                'actividad_actual' => 'Escalar a Especialista (Nivel II)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-16 09:51:00',
            ],
            [
                'nro_caso' => 'SS-12661',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Seguimiento y creación de registros en base de datos',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 09:07:00',
                'fecha_cierre' => null,
                'creador' => 'JUAN CAMILO ALZATE',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Diagnosticar y dar Prioridad',
                'criticidad' => null,
                'fecha_ult_actividad' => '2026-02-16 09:57:00',
            ],
            [
                'nro_caso' => 'SS-12660',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Andrés Felipe Medina Giraldo',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Ejecucion Querys, Cuentas para equipos Financiados SalesForces',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 08:10:00',
                'fecha_cierre' => null,
                'creador' => 'Fredy Esteban Mercado',
                'asignado_a' => 'Carlos Alberto Lopez Criollo',
                'actividad_actual' => 'Diagnosticar y dar Prioridad',
                'criticidad' => null,
                'fecha_ult_actividad' => '2026-02-16 08:51:00',
            ],
            [
                'nro_caso' => 'CI-12657',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Andrés Felipe Medina Giraldo',
                'tipo' => 'Solicitud de Infraestructura',
                'asunto' => 'CI - 12649 | Conectividad ambientes php a servicios claro',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-14 17:19:00',
                'fecha_cierre' => null,
                'creador' => 'Jean Sebastian Giron',
                'asignado_a' => 'Infraestructura 2',
                'actividad_actual' => 'Solicitud requerimiento',
                'criticidad' => 'Critica',
                'fecha_ult_actividad' => null,
            ],
            [
                'nro_caso' => 'SD-12653',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Andrés Felipe Medina Giraldo',
                'tipo' => 'Solicitud de Despliegue',
                'asunto' => 'Despliegue Facturacion PostPago Salesfoce',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-13 14:44:00',
                'fecha_cierre' => null,
                'creador' => 'Jhon Fredy Marin',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Creación de la Solicitud',
                'criticidad' => null,
                'fecha_ult_actividad' => null,
            ],
            [
                'nro_caso' => 'SS-12652',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Aplicacion de Pagos | Rechazo del cobro por Domiciliacion // INC000002677115',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-13 14:29:00',
                'fecha_cierre' => null,
                'creador' => 'Marly Yuliana Muñoz Pelaez',
                'asignado_a' => 'Andres Felipe Hernandez',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-13 16:39:00',
            ],
            [
                'nro_caso' => 'SS-12644',
                'cliente' => 'Claro Cenam',
                'contacto' => 'Soporte Nivel 2',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Validacion transacciones pendientes gt, sv y hn',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-12 09:49:00',
                'fecha_cierre' => null,
                'creador' => 'Johan Esti Hurtado',
                'asignado_a' => 'Andres Moreno',
                'actividad_actual' => 'Escalar a Especialista (Nivel II)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-12 10:08:00',
            ],
        ];

        foreach ($rows as $row) {
            $areaNombre = $this->resolveAreaNombre($row);
            $areaId = $this->resolveAreaId($areaNombre);

            DB::table('casos')->updateOrInsert(
                ['nro_caso' => $row['nro_caso']],
                [
                    'cliente' => $row['cliente'],
                    'contacto' => $row['contacto'],
                    'tipo' => $row['tipo'],
                    'asunto' => $row['asunto'],
                    'estado' => $row['estado'],
                    'fecha_apertura' => $row['fecha_apertura'],
                    'fecha_cierre' => $row['fecha_cierre'],
                    'creador' => $row['creador'],
                    'asignado_a' => $row['asignado_a'],
                    'actividad_actual' => $row['actividad_actual'],
                    'criticidad' => $row['criticidad'],
                    'fecha_ult_actividad' => $row['fecha_ult_actividad'],
                    'area_id' => $areaId,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
