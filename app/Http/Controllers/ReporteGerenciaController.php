<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReporteGerenciaController extends Controller
{
    public function __invoke(Request $request)
    {
        $days = (int) ($request->integer('days') ?: 30);
        $days = max(1, min(365, $days));
        $from = now()->subDays($days)->startOfDay();
        $to = now();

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

        $dataSource = 'sample';

        $slaSummary = ['ok' => 0, 'warn' => 0, 'bad' => 0, 'total' => 0];
        $backlogByArea = [];
        $criticidad = [];
        $trend = ['labels' => [], 'opened' => [], 'closed' => []];

        $table = null;
        if (Schema::hasTable('casos')) {
            $table = 'casos';
        } elseif (Schema::hasTable('casos_maxgp')) {
            $table = 'casos_maxgp';
        }

        if ($table) {
            $dataSource = 'db';

            $casesQuery = DB::table($table)
                ->select('criticidad', 'fecha_apertura', 'fecha_cierre')
                ->where(function ($q) use ($from) {
                    $q->where('fecha_apertura', '>=', $from)
                        ->orWhere('fecha_cierre', '>=', $from);
                });

            $cases = $casesQuery->get();

            foreach ($cases as $c) {
                if (!$c->fecha_apertura) continue;
                $opened = Carbon::parse($c->fecha_apertura);
                $end = $c->fecha_cierre ? Carbon::parse($c->fecha_cierre) : $to;
                $minutesOpen = $opened->diffInMinutes($end);
                $slaMinutes = $slaMinutesFor($c->criticidad);
                if ($slaMinutes <= 0) continue;
                $ratio = $slaMinutes > 0 ? ($minutesOpen / $slaMinutes) : 0;
                $breached = $minutesOpen > $slaMinutes;
                $warn = !$breached && ($ratio >= $SLA_WARN_RATIO);
                if ($breached) $slaSummary['bad']++;
                elseif ($warn) $slaSummary['warn']++;
                else $slaSummary['ok']++;
            }
            $slaSummary['total'] = $slaSummary['ok'] + $slaSummary['warn'] + $slaSummary['bad'];

            if ($table === 'casos') {
                $backlogByArea = DB::table('casos')
                    ->leftJoin('areas', 'casos.area_id', '=', 'areas.id')
                    ->selectRaw('COALESCE(areas.nombre, "Sin área") as area, COUNT(*) as total')
                    ->whereNull('casos.fecha_cierre')
                    ->where('casos.fecha_apertura', '>=', $from)
                    ->groupByRaw('area')
                    ->orderByDesc('total')
                    ->get()
                    ->map(fn ($r) => ['area' => $r->area, 'total' => (int) $r->total])
                    ->values()
                    ->all();
            } else {
                $backlogByArea = DB::table('casos_maxgp as c')
                    ->leftJoin('integrantes as ia', 'ia.id', '=', 'c.asignado_integrante_id')
                    ->leftJoin('areas as aa', 'aa.id', '=', 'ia.area_id')
                    ->selectRaw('COALESCE(aa.nombre, "Sin área") as area, COUNT(*) as total')
                    ->whereNull('c.fecha_cierre')
                    ->where('c.fecha_apertura', '>=', $from)
                    ->groupByRaw('area')
                    ->orderByDesc('total')
                    ->get()
                    ->map(fn ($r) => ['area' => $r->area, 'total' => (int) $r->total])
                    ->values()
                    ->all();
            }

            $criticidad = DB::table($table)
                ->selectRaw('LOWER(criticidad) as crit_l, COUNT(*) as total')
                ->where('fecha_apertura', '>=', $from)
                ->groupByRaw('crit_l')
                ->orderByDesc('total')
                ->get()
                ->map(function ($r) {
                    $key = trim((string) ($r->crit_l ?? ''));
                    $label = $key === '' ? 'Sin dato' : $key;
                    return ['label' => $label, 'total' => (int) $r->total];
                })
                ->values()
                ->all();

            $openedByDay = DB::table($table)
                ->selectRaw('DATE(fecha_apertura) as d, COUNT(*) as total')
                ->where('fecha_apertura', '>=', $from)
                ->groupByRaw('d')
                ->orderBy('d')
                ->get();

            $closedByDay = DB::table($table)
                ->selectRaw('DATE(fecha_cierre) as d, COUNT(*) as total')
                ->whereNotNull('fecha_cierre')
                ->where('fecha_cierre', '>=', $from)
                ->groupByRaw('d')
                ->orderBy('d')
                ->get();

            $openedMap = [];
            foreach ($openedByDay as $r) $openedMap[(string) $r->d] = (int) $r->total;
            $closedMap = [];
            foreach ($closedByDay as $r) $closedMap[(string) $r->d] = (int) $r->total;

            $cursor = $from->copy();
            while ($cursor->lte($to)) {
                $key = $cursor->format('Y-m-d');
                $trend['labels'][] = $key;
                $trend['opened'][] = (int) ($openedMap[$key] ?? 0);
                $trend['closed'][] = (int) ($closedMap[$key] ?? 0);
                $cursor->addDay();
            }
        }

        if ($dataSource === 'sample') {
            $slaSummary = ['ok' => 18, 'warn' => 6, 'bad' => 5, 'total' => 29];
            $backlogByArea = [
                ['area' => 'Mesa de ayuda', 'total' => 8],
                ['area' => 'Operaciones nivel 2', 'total' => 7],
                ['area' => 'Especialistas', 'total' => 4],
                ['area' => 'Infraestructura', 'total' => 3],
            ];
            $criticidad = [
                ['label' => 'critica', 'total' => 6],
                ['label' => 'alta', 'total' => 10],
                ['label' => 'media', 'total' => 11],
                ['label' => 'baja', 'total' => 2],
            ];
            $trend = [
                'labels' => collect(range(0, $days))->map(fn ($i) => $from->copy()->addDays($i)->format('Y-m-d'))->all(),
                'opened' => array_map(fn () => rand(0, 6), range(0, $days)),
                'closed' => array_map(fn () => rand(0, 6), range(0, $days)),
            ];
        }

        return view('reportes.gerencia', [
            'dataSource' => $dataSource,
            'days' => $days,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'slaSummary' => $slaSummary,
            'backlogByArea' => $backlogByArea,
            'criticidad' => $criticidad,
            'trend' => $trend,
        ]);
    }
}
