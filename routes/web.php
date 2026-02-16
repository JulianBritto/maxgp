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
    $casos = DB::table('casos')
        ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
        ->select('casos.*', 'areas.nombre as area_nombre')
        ->orderByDesc('casos.fecha_apertura')
        ->limit(200)
        ->get();

    return view('inicio', [
        'casos' => $casos,
    ]);
})->name('inicio');

Route::get('/casos', function () {
    $rows = DB::table('casos')
        ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
        ->select('casos.*', 'areas.nombre as area')
        ->orderByDesc('casos.fecha_apertura')
        ->limit(500)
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

    $areas = DB::table('areas')->orderBy('nombre')->pluck('nombre')->all();

    return view('casos.index', [
        'rows' => $rows,
        'areas' => $areas,
    ]);
})->name('casos.index');

Route::get('/analisis-datos', function () {
    return view('analisis.datos');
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

    $rows = DB::table('casos')
        ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
        ->select('casos.*', 'areas.nombre as area_nombre')
        ->whereNull('casos.fecha_cierre')
        ->orderByDesc('casos.fecha_apertura')
        ->limit(800)
        ->get();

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
