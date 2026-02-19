<?php

use App\Http\Controllers\ReporteGerenciaController;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Schema::hasTable('casos')) {
        $casos = DB::table('casos')
            ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
            ->select('casos.*', 'areas.nombre as area_nombre')
            ->orderByDesc('casos.fecha_apertura')
            ->limit(200)
            ->get();
    } else {
        $casos = DB::table('casos_maxgp as c')
            ->leftJoin('integrantes as ia', 'ia.id', '=', 'c.asignado_integrante_id')
            ->leftJoin('areas as aa', 'aa.id', '=', 'ia.area_id')
            ->select('c.*', 'aa.nombre as area_nombre')
            ->orderByDesc('c.fecha_apertura')
            ->limit(200)
            ->get();
    }

    return view('inicio', [
        'casos' => $casos,
    ]);
})->name('inicio');

Route::get('/casos', function () {
    if (Schema::hasTable('casos')) {
        $rows = DB::table('casos')
            ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
            ->select('casos.*', 'areas.nombre as area')
            ->orderByDesc('casos.fecha_apertura')
            ->limit(800)
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'nro' => $r->nro_caso,
                'cliente' => $r->cliente,
                'contacto' => $r->contacto,
                'tipo' => $r->tipo,
                'asunto' => $r->asunto,
                'estado' => $r->estado,
                'area' => $r->area,
                'apertura' => Carbon::parse($r->fecha_apertura)->format('Y-m-d H:i'),
                'cierre' => $r->fecha_cierre ? Carbon::parse($r->fecha_cierre)->format('Y-m-d H:i') : null,
                'creador' => $r->creador,
                'asignado' => $r->asignado_a,
                'actividad' => $r->actividad_actual,
                'criticidad' => $r->criticidad,
                'ultima' => $r->fecha_ult_actividad ? Carbon::parse($r->fecha_ult_actividad)->format('Y-m-d H:i') : null,
            ])
            ->values()
            ->all();
    } else {
        $rows = DB::table('casos_maxgp as c')
            ->leftJoin('integrantes as ic', 'ic.id', '=', 'c.creador_integrante_id')
            ->leftJoin('integrantes as ia', 'ia.id', '=', 'c.asignado_integrante_id')
            ->leftJoin('areas as aa', 'aa.id', '=', 'ia.area_id')
            ->select('c.*', 'ic.nombre as creador', 'ia.nombre as asignado', 'aa.nombre as area')
            ->orderByDesc('c.fecha_apertura')
            ->limit(800)
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'nro' => $r->nro_caso,
                'cliente' => $r->cliente,
                'contacto' => $r->contacto,
                'tipo' => $r->tipo,
                'asunto' => $r->asunto,
                'estado' => $r->estado,
                'area' => $r->area,
                'apertura' => Carbon::parse($r->fecha_apertura)->format('Y-m-d H:i'),
                'cierre' => $r->fecha_cierre ? Carbon::parse($r->fecha_cierre)->format('Y-m-d H:i') : null,
                'creador' => $r->creador,
                'asignado' => $r->asignado,
                'actividad' => $r->actividad_actual,
                'criticidad' => $r->criticidad,
                'ultima' => $r->fecha_ult_actividad ? Carbon::parse($r->fecha_ult_actividad)->format('Y-m-d H:i') : null,
            ])
            ->values()
            ->all();
    }

    $areas = DB::table('areas')->orderBy('nombre')->pluck('nombre')->all();

    return view('casos.index', [
        'rows' => $rows,
        'areas' => $areas,
    ]);
})->name('casos.index');

Route::get('/analisis-datos', function () {
    $now = now();

    $SLA_MINUTOS_POR_CRITICIDAD = [
        'critica' => 3 * 60,
        'alta' => 7 * 60,
        'media' => 36 * 60,
        'baja' => 72 * 60,
    ];

    $norm = function ($value) {
        return trim(mb_strtolower((string) $value));
    };

    $normCrit = function ($value) use ($norm) {
        $v = $norm($value);
        return str_replace(['í','á','é','ó','ú'], ['i','a','e','o','u'], $v);
    };

    $slaMinutesFor = function ($criticidad) use ($normCrit, $SLA_MINUTOS_POR_CRITICIDAD) {
        $key = $normCrit($criticidad);
        if (str_contains($key, 'crit')) return $SLA_MINUTOS_POR_CRITICIDAD['critica'];
        if (str_contains($key, 'alta')) return $SLA_MINUTOS_POR_CRITICIDAD['alta'];
        if (str_contains($key, 'media') || str_contains($key, 'medio')) return $SLA_MINUTOS_POR_CRITICIDAD['media'];
        if (str_contains($key, 'baja')) return $SLA_MINUTOS_POR_CRITICIDAD['baja'];
        return $SLA_MINUTOS_POR_CRITICIDAD['media'];
    };

    if (Schema::hasTable('casos')) {
        $rows = DB::table('casos as c')
            ->leftJoin('areas as a', 'c.area_id', '=', 'a.id')
            ->select(
                'c.nro_caso',
                'c.estado',
                'c.fecha_apertura',
                'c.fecha_cierre',
                'c.criticidad',
                'c.tipo',
                'c.actividad_actual',
                DB::raw('a.nombre as area')
            )
            ->orderByDesc('c.fecha_apertura')
            ->limit(5000)
            ->get();
    } else {
        $rows = DB::table('casos_maxgp as c')
            ->leftJoin('integrantes as ia', 'ia.id', '=', 'c.asignado_integrante_id')
            ->leftJoin('areas as aa', 'aa.id', '=', 'ia.area_id')
            ->select(
                'c.nro_caso',
                'c.estado',
                'c.fecha_apertura',
                'c.fecha_cierre',
                'c.criticidad',
                'c.tipo',
                'c.actividad_actual',
                DB::raw('aa.nombre as area')
            )
            ->orderByDesc('c.fecha_apertura')
            ->limit(5000)
            ->get();
    }

    $byArea = [];
    $categoryCounts = [];
    $tipoCounts = [];
    $ans = ['cumple' => 0, 'no_cumple' => 0];

    $general = ['total' => 0, 'abiertos' => 0, 'cerrados' => 0];

    $cases = [];

    $range = [
        'minApertura' => null,
        'maxApertura' => null,
    ];

    foreach ($rows as $r) {
        $nroCaso = trim((string) ($r->nro_caso ?? ''));
        $area = trim((string) ($r->area ?? ''));
        if ($area === '') $area = 'Sin área';

        $estado = $norm($r->estado);
        $isClosed = str_contains($estado, 'cerr');

        $general['total']++;
        if ($isClosed) $general['cerrados']++;
        else $general['abiertos']++;

        if (!isset($byArea[$area])) {
            $byArea[$area] = ['total' => 0, 'abiertos' => 0, 'cerrados' => 0];
        }
        $byArea[$area]['total']++;
        if ($isClosed) $byArea[$area]['cerrados']++;
        else $byArea[$area]['abiertos']++;

        $cat = trim((string) ($r->actividad_actual ?: ($r->tipo ?: 'Sin categoría')));
        if ($cat === '') $cat = 'Sin categoría';
        $categoryCounts[$cat] = ($categoryCounts[$cat] ?? 0) + 1;

        $tipo = trim((string) ($r->tipo ?: 'Sin tipo'));
        if ($tipo === '') $tipo = 'Sin tipo';
        $tipoCounts[$tipo] = ($tipoCounts[$tipo] ?? 0) + 1;

        try {
            $opened = $r->fecha_apertura ? Carbon::parse($r->fecha_apertura) : null;
            if ($opened) {
                if (!$range['minApertura'] || $opened->lt($range['minApertura'])) $range['minApertura'] = $opened->copy();
                if (!$range['maxApertura'] || $opened->gt($range['maxApertura'])) $range['maxApertura'] = $opened->copy();

                $end = $r->fecha_cierre ? Carbon::parse($r->fecha_cierre) : $now;
                $minutesOpen = $opened->diffInMinutes($end);
                $daysOpen = $opened->diffInDays($end);
                $slaMinutes = $slaMinutesFor($r->criticidad);

                $slaOk = $minutesOpen <= $slaMinutes;
                if ($slaOk) $ans['cumple']++;
                else $ans['no_cumple']++;

                $cases[] = [
                    'nro' => $nroCaso,
                    'area' => $area,
                    'criticidad' => (string) ($r->criticidad ?? ''),
                    'dias' => (int) $daysOpen,
                    'slaOk' => (bool) $slaOk,
                ];
            }
        } catch (\Throwable $e) {
            // si hay fecha inválida, se omite
        }
    }

    $areasKpiOrder = [
        'Mesa de ayuda',
        'Operaciones',
        'Especialistas',
        'Infraestructura',
    ];

    $kpis = [];
    foreach ($areasKpiOrder as $name) {
        $src = $byArea[$name] ?? ['total' => 0, 'abiertos' => 0, 'cerrados' => 0];
        $total = max(0, (int) $src['total']);
        $abiertos = (int) $src['abiertos'];
        $cerrados = (int) $src['cerrados'];
        $kpis[] = [
            'area' => $name,
            'abiertosPct' => $total ? round(($abiertos / $total) * 100, 2) : 0,
            'cerradosPct' => $total ? round(($cerrados / $total) * 100, 2) : 0,
            'total' => $total,
        ];
    }

    arsort($categoryCounts);
    $topCategories = array_slice($categoryCounts, 0, 8, true);
    if (count($categoryCounts) > 8) {
        $rest = array_slice($categoryCounts, 8, null, true);
        $topCategories['Otras'] = array_sum($rest);
    }

    // donut por área: tomar top 8, resto en Otras
    $areaCounts = [];
    foreach ($byArea as $area => $agg) {
        $areaCounts[$area] = (int) ($agg['total'] ?? 0);
    }
    arsort($areaCounts);
    $topAreas = array_slice($areaCounts, 0, 8, true);
    if (count($areaCounts) > 8) {
        $rest = array_slice($areaCounts, 8, null, true);
        $topAreas['Otras'] = array_sum($rest);
    }

    arsort($tipoCounts);
    $topTipos = array_slice($tipoCounts, 0, 6, true);
    if (count($tipoCounts) > 6) {
        $rest = array_slice($tipoCounts, 6, null, true);
        $topTipos['Otros'] = array_sum($rest);
    }

    return view('analisis.datos', [
        'kpis' => $kpis,
        'general' => [
            'total' => $general['total'],
            'abiertosPct' => $general['total'] ? round(($general['abiertos'] / $general['total']) * 100, 2) : 0,
            'cerradosPct' => $general['total'] ? round(($general['cerrados'] / $general['total']) * 100, 2) : 0,
        ],
        'generalCounts' => [
            'abiertos' => $general['abiertos'],
            'cerrados' => $general['cerrados'],
        ],
        'categoryCounts' => $topCategories,
        'areaCounts' => $topAreas,
        'byArea' => $byArea,
        'ans' => $ans,
        'tipoCounts' => $topTipos,
        'cases' => $cases,
        'range' => [
            'minApertura' => $range['minApertura'] ? $range['minApertura']->format('Y-m-d H:i') : null,
            'maxApertura' => $range['maxApertura'] ? $range['maxApertura']->format('Y-m-d H:i') : null,
            'generado' => $now->format('Y-m-d H:i'),
        ],
    ]);
})->name('analisis.datos');

Route::get('/reporte-gerencia', ReporteGerenciaController::class)->name('reportes.gerencia');

Route::get('/analisis-casos', function () {
    return view('analisis.casos');
})->name('analisis.casos');

Route::get('/alertas', function () {
    return view('alertas.index');
})->name('alertas.index');

Route::get('/alertas/data', function () {
    $SLA_WARN_RATIO = 0.8;
    $slaMinutesByCrit = [
        'critica' => 3 * 60,
        'alta' => 7 * 60,
        'media' => 36 * 60,
        'baja' => 72 * 60,
    ];

    $normCrit = function ($value) {
        $v = trim(mb_strtolower((string) $value));
        $v = str_replace(['í','á','é','ó','ú'], ['i','a','e','o','u'], $v);
        return $v;
    };

    $slaMinutesFor = function ($criticidad) use ($normCrit, $slaMinutesByCrit) {
        $key = $normCrit($criticidad);
        if (str_contains($key, 'crit')) return $slaMinutesByCrit['critica'];
        if (str_contains($key, 'alta')) return $slaMinutesByCrit['alta'];
        if (str_contains($key, 'media') || str_contains($key, 'medio')) return $slaMinutesByCrit['media'];
        if (str_contains($key, 'baja')) return $slaMinutesByCrit['baja'];
        return $slaMinutesByCrit['media'];
    };

    $fmtDuration = function (int $seconds) {
        $seconds = max(0, $seconds);
        $d = intdiv($seconds, 86400);
        $h = intdiv($seconds % 86400, 3600);
        $m = intdiv($seconds % 3600, 60);
        $s = $seconds % 60;
        return sprintf('%dd %02dh %02dm %02ds', $d, $h, $m, $s);
    };

    $now = now();

    if (Schema::hasTable('casos')) {
        $rows = DB::table('casos')
            ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
            ->select('casos.*', 'areas.nombre as area_nombre')
            ->whereNull('casos.fecha_cierre')
            ->orderByDesc('casos.fecha_apertura')
            ->limit(800)
            ->get();
    } else {
        $rows = DB::table('casos_maxgp as c')
            ->leftJoin('integrantes as ia', 'ia.id', '=', 'c.asignado_integrante_id')
            ->leftJoin('areas as aa', 'aa.id', '=', 'ia.area_id')
            ->select('c.*', 'aa.nombre as area_nombre')
            ->whereNull('c.fecha_cierre')
            ->orderByDesc('c.fecha_apertura')
            ->limit(800)
            ->get();
    }

    $alerts = [];
    foreach ($rows as $c) {
        if (!$c->fecha_apertura) continue;
        $opened = Carbon::parse($c->fecha_apertura);
        $secondsOpen = $opened->diffInSeconds($now);
        $minutesOpen = intdiv($secondsOpen, 60);
        $slaMinutes = $slaMinutesFor($c->criticidad);
        if ($slaMinutes <= 0) continue;

        $ratio = $minutesOpen / $slaMinutes;
        $breached = $minutesOpen > $slaMinutes;
        $near = !$breached && ($ratio >= $SLA_WARN_RATIO);
        if (!$breached && !$near) continue;

        $overdueMinutes = $breached ? ($minutesOpen - $slaMinutes) : 0;
        $overdueSeconds = $breached ? ($overdueMinutes * 60) : 0;

        $alerts[] = [
            'nro' => $c->nro_caso,
            'cliente' => $c->cliente,
            'area' => $c->area_nombre,
            'criticidad' => $c->criticidad,
            'apertura' => $opened->format('Y-m-d H:i:s'),
            'secondsOpen' => $secondsOpen,
            'minutesOpen' => $minutesOpen,
            'elapsed' => $fmtDuration($secondsOpen),
            'slaMinutes' => $slaMinutes,
            'slaText' => $slaMinutes < 60
                ? sprintf('%d min', $slaMinutes)
                : ($slaMinutes < 1440
                    ? sprintf('%dh %dm', intdiv($slaMinutes, 60), $slaMinutes % 60)
                    : sprintf('%dd %dh', intdiv($slaMinutes, 1440), intdiv(($slaMinutes % 1440), 60))),
            'ratio' => round($ratio * 100, 1),
            'state' => $breached ? 'bad' : 'warn',
            'overdue' => $breached ? $fmtDuration($overdueSeconds) : null,
            'overdueDays' => $breached ? round($overdueMinutes / 1440, 2) : 0,
            'reason' => $breached
                ? sprintf('Incumplido: transcurrido %s supera SLA %s. Vencido hace %s.', $fmtDuration($secondsOpen), ($slaMinutes < 60 ? ($slaMinutes . ' min') : ($slaMinutes < 1440 ? (intdiv($slaMinutes,60) . 'h') : (intdiv($slaMinutes,1440) . 'd'))), $fmtDuration($overdueSeconds))
                : sprintf('Por vencer: %.1f%% del SLA consumido (%s de %s).', ($ratio * 100), $fmtDuration($secondsOpen), ($slaMinutes < 60 ? ($slaMinutes . ' min') : ($slaMinutes < 1440 ? (intdiv($slaMinutes,60) . 'h') : (intdiv($slaMinutes,1440) . 'd')))),
        ];
    }

    $porVencer = array_values(array_filter($alerts, fn ($a) => ($a['state'] ?? '') === 'warn'));
    $incumplidos = array_values(array_filter($alerts, fn ($a) => ($a['state'] ?? '') === 'bad'));

    return response()->json([
        'consultaAt' => $now->format('Y-m-d H:i:s'),
        'porVencer' => $porVencer,
        'incumplidos' => $incumplidos,
        'totals' => [
            'porVencer' => count($porVencer),
            'incumplidos' => count($incumplidos),
        ],
    ]);
})->name('alertas.data');
