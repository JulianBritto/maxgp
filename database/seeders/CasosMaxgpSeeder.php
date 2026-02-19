<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CasosMaxgpSeeder extends Seeder
{
    private function normalize(string $value): string
    {
        $value = trim(preg_replace('/\s+/', ' ', $value) ?? $value);

        $translit = @iconv('UTF-8', 'ASCII//TRANSLIT', $value);
        if (is_string($translit)) {
            $value = $translit;
        }

        $value = mb_strtolower($value);
        $value = preg_replace('/[^a-z0-9 ]+/', '', $value) ?? $value;
        return trim(preg_replace('/\s+/', ' ', $value) ?? $value);
    }

    private function buildIntegranteIndex(): array
    {
        $index = [];
        $rows = DB::table('integrantes')->select(['id', 'nombre'])->get();
        foreach ($rows as $row) {
            $key = $this->normalize((string)$row->nombre);
            $index[$key] = (int)$row->id;
        }
        return $index;
    }

    private function resolveIntegranteId(?string $nombre, array $index): ?int
    {
        if (!$nombre) return null;
        $key = $this->normalize($nombre);
        return $index[$key] ?? null;
    }

    public function run(): void
    {
        $now = now();
        $integranteIndex = $this->buildIntegranteIndex();

        $rows = [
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
                'actividad_actual' => 'Evaluación',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-17 08:50:00',
            ],
            [
                'nro_caso' => 'SSG-12666',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de seguimiento',
                'asunto' => 'Alertamiento Dynatrace PortalApp:443 y Empresas',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 11:38:00',
                'fecha_cierre' => null,
                'creador' => 'Jasson Alexander Oviedo lucano',
                'asignado_a' => 'Jasson Alexander Oviedo lucano',
                'actividad_actual' => 'Cerrar caso',
                'criticidad' => null,
                'fecha_ult_actividad' => '2026-02-16 11:48:00',
            ],
            [
                'nro_caso' => 'SS-12665',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Aplicacion de Pagos | Inconsistencias en pagos',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 10:35:00',
                'fecha_cierre' => '2026-02-16 17:02:00',
                'creador' => 'Marly Yuliana Muñoz Pelaez',
                'asignado_a' => 'Andres Felipe Hernandez',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-16 17:02:00',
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
                'actividad_actual' => 'Solución',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 10:19:00',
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
                'actividad_actual' => 'Acompañamiento Validación',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-17 14:06:00',
            ],
            [
                'nro_caso' => 'SS-12661',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Seguimiento y creación de registros en base de datos',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 09:07:00',
                'fecha_cierre' => '2026-02-18 09:48:00',
                'creador' => 'JUAN CAMILO ALZATE',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 09:48:00',
            ],
            [
                'nro_caso' => 'SS-12660',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Andrés Felipe Medina Giraldo',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Ejecucion Querys, Cuentas para equipos Financiados SalesForces',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 08:10:00',
                'fecha_cierre' => '2026-02-18 09:36:00',
                'creador' => 'Fredy Esteban Mercado',
                'asignado_a' => 'Carlos Alberto Lopez Criollo',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 09:36:00',
            ],
            [
                'nro_caso' => 'SS-12659',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Problema activando pago con factura //Portal Personas',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-15 12:20:00',
                'fecha_cierre' => '2026-02-15 14:36:00',
                'creador' => 'Jasson Alexander Oviedo lucano',
                'asignado_a' => 'Jean Sebastian Giron',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-15 14:36:00',
            ],
            [
                'nro_caso' => 'SS-12681',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Actualización código ambientes bajos // portal personas',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-18 11:17:00',
                'fecha_cierre' => null,
                'creador' => 'Andres Felipe Hernandez',
                'asignado_a' => 'Johan Asprilla',
                'actividad_actual' => 'Evaluación',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 11:33:00',
            ],
            [
                'nro_caso' => 'SS-12680',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Domiciliacion - solicitud de validación de ambientes y reporte de domiciliaciones activas',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-18 10:13:00',
                'fecha_cierre' => null,
                'creador' => 'Johan Esti Hurtado',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 14:42:00',
            ],
            [
                'nro_caso' => 'SS-12679',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Portal ecommerce e incomerce - visualización de Pan',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-18 09:49:00',
                'fecha_cierre' => null,
                'creador' => 'Johan Esti Hurtado',
                'asignado_a' => 'Jhon Steven Bedoya Ramirez',
                'actividad_actual' => 'Entregar Solución a Soporte (Nivel I)',
                'criticidad' => 'Media',
                'fecha_ult_actividad' => '2026-02-18 14:38:00',
            ],
            [
                'nro_caso' => 'SS-12678',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Johan Eduardo Quijano Garcia',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'se solicita ejecucion de scripts para reproduccion empresas',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-18 08:53:00',
                'fecha_cierre' => null,
                'creador' => 'Fredy Esteban Mercado',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 09:36:00',
            ],
            [
                'nro_caso' => 'CI-12677',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Soporte Nivel 1',
                'tipo' => 'Solicitud de Infraestructura',
                'asunto' => 'Correo: alarma critica INFODEC- LINUX-APP-MAXGP_PHP8-10.75.116.15',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-18 08:22:00',
                'fecha_cierre' => '2026-02-18 10:20:00',
                'creador' => 'Johan Esti Hurtado',
                'asignado_a' => 'Infraestructura 2',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Media',
                'fecha_ult_actividad' => '2026-02-18 10:20:00',
            ],
            [
                'nro_caso' => 'CIW-12676',
                'cliente' => 'Claro Cenam',
                'contacto' => 'Soporte Nivel 2',
                'tipo' => 'Solicitud de Infraestructura AWS',
                'asunto' => 'Programacion encendido automatico',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-17 17:40:00',
                'fecha_cierre' => null,
                'creador' => 'Jaider Duvan Valencia Segura',
                'asignado_a' => null,
                'actividad_actual' => 'Solicitud de Requerimiento',
                'criticidad' => null,
                'fecha_ult_actividad' => null,
            ],
            [
                'nro_caso' => 'CIW-12675',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Johan Eduardo Quijano Garcia',
                'tipo' => 'Solicitud de Infraestructura AWS',
                'asunto' => 'Solicitud CONFIG_PASARELA Empresas preproduccion',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-17 16:42:00',
                'fecha_cierre' => '2026-02-18 09:43:00',
                'creador' => 'Fredy Esteban Mercado',
                'asignado_a' => 'Sebastian Largo',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => null,
                'fecha_ult_actividad' => null,
            ],
            [
                'nro_caso' => 'SS-12672',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Estado aprobado con icono error // portal pagos',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-17 02:38:00',
                'fecha_cierre' => null,
                'creador' => 'Jorge Julian Guerra',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Escalar a Soporte (Nivel I)',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-17 10:30:00',
            ],
            [
                'nro_caso' => 'SS-12671',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Portal Superapp Core | Habilitacion TC //W00000004966615',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 17:08:00',
                'fecha_cierre' => '2026-02-18 09:30:00',
                'creador' => 'Jean Sebastian Giron',
                'asignado_a' => 'Kevin Andres Ramirez Guzman',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-18 09:30:00',
            ],
            [
                'nro_caso' => 'SS-12670',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Portal Empresas | Asunto VALIDACION PAGO CLIENTE MONTACARGAS A.M. & M. Y CIA. LIMITADA',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 15:36:00',
                'fecha_cierre' => '2026-02-17 17:36:00',
                'creador' => 'Jean Sebastian Giron',
                'asignado_a' => 'Jean Sebastian Giron',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-17 17:36:00',
            ],
            [
                'nro_caso' => 'SS-12669',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Revision de SMS // PORTAL APP REHUSO // INC000002667440 // REQ00007146400',
                'estado' => 'Abierto',
                'fecha_apertura' => '2026-02-16 15:17:00',
                'fecha_cierre' => null,
                'creador' => 'Duvan Dario Gongora Quinonez',
                'asignado_a' => 'Johan Asprilla',
                'actividad_actual' => 'Escalar a Especialista (Nivel II)',
                'criticidad' => 'Critica',
                'fecha_ult_actividad' => '2026-02-16 15:41:00',
            ],
            [
                'nro_caso' => 'SS-12668',
                'cliente' => 'CLARO COMCEL S.A',
                'contacto' => 'Angela Patricia Hernandez Cruz',
                'tipo' => 'Solicitud de Soporte',
                'asunto' => 'Domiciliacion - Referencias no reflejadas en reporte de domiciliacion activa // INC000002680688',
                'estado' => 'Cerrado',
                'fecha_apertura' => '2026-02-16 11:48:00',
                'fecha_cierre' => '2026-02-17 10:20:00',
                'creador' => 'Johan Esti Hurtado',
                'asignado_a' => 'Jhon Alexis Marin Rodriguez',
                'actividad_actual' => 'Cerrar Caso',
                'criticidad' => 'Baja',
                'fecha_ult_actividad' => '2026-02-17 10:20:00',
            ],
        ];

        foreach ($rows as $row) {
            $creadorId = $this->resolveIntegranteId($row['creador'] ?? null, $integranteIndex);
            $asignadoId = $this->resolveIntegranteId($row['asignado_a'] ?? null, $integranteIndex);

            DB::table('casos_maxgp')->updateOrInsert(
                ['nro_caso' => $row['nro_caso']],
                [
                    'cliente' => $row['cliente'],
                    'contacto' => $row['contacto'],
                    'tipo' => $row['tipo'],
                    'asunto' => $row['asunto'],
                    'estado' => $row['estado'],
                    'fecha_apertura' => $row['fecha_apertura'],
                    'fecha_cierre' => $row['fecha_cierre'],
                    'creador_integrante_id' => $creadorId,
                    'asignado_integrante_id' => $asignadoId,
                    'actividad_actual' => $row['actividad_actual'],
                    'criticidad' => $row['criticidad'],
                    'fecha_ult_actividad' => $row['fecha_ult_actividad'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }
}
