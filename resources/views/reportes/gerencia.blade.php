@extends('layouts.maxgp')

@section('title', 'Reporte gerencia · ' . config('app.name'))
@section('topbar', 'Reporte gerencia')

@section('content')
    <div class="page">
        <div class="page-head">
            <div class="h1">Reporte gerencia</div>
            <div class="muted">
                @if(($dataSource ?? 'sample') === 'db')
                    Datos desde base de datos
                @else
                    Datos de ejemplo (la BD aún no tiene tabla de casos)
                @endif
                <span>•</span>
                <span>Últimos {{ (int)($days ?? 30) }} días ({{ $from ?? '' }} → {{ $to ?? '' }})</span>
            </div>
        </div>

    @php
        $slaSummary = $slaSummary ?? ['ok' => 0, 'warn' => 0, 'bad' => 0, 'total' => 0];
        $backlogByArea = $backlogByArea ?? [];
        $criticidad = $criticidad ?? [];
        $trend = $trend ?? ['labels' => [], 'opened' => [], 'closed' => []];
    @endphp

        <div class="panel" style="padding:14px;">
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px; align-items:stretch;">
                <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px; background: var(--c-surface);">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px;">
                        <div style="font-weight:700;">Cumplimiento SLA</div>
                        <div class="muted">Total: {{ (int)($slaSummary['total'] ?? 0) }}</div>
                    </div>
                    <div style="position:relative; height: 220px;">
                        <canvas id="chart-sla"></canvas>
                    </div>
                    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:10px;">
                        <span class="chip sla-ok">OK: {{ (int)($slaSummary['ok'] ?? 0) }}</span>
                        <span class="chip sla-warn">Por vencer: {{ (int)($slaSummary['warn'] ?? 0) }}</span>
                        <span class="chip sla-bad">Incumplido: {{ (int)($slaSummary['bad'] ?? 0) }}</span>
                    </div>
                </div>

                <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px; background: var(--c-surface);">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px;">
                        <div style="font-weight:700;">Distribución por criticidad</div>
                        <div class="muted">Casos creados</div>
                    </div>
                    <div style="position:relative; height: 260px;">
                        <canvas id="chart-crit"></canvas>
                    </div>
                </div>

                <div style="grid-column: 1 / span 2; border:1px solid var(--c-border); border-radius:10px; padding:12px; background: var(--c-surface);">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px;">
                        <div style="font-weight:700;">Tendencia diaria (abiertos vs cerrados)</div>
                        <div class="muted">Por fecha de apertura/cierre</div>
                    </div>
                    <div style="position:relative; height: 260px;">
                        <canvas id="chart-trend"></canvas>
                    </div>
                </div>

                <div style="grid-column: 1 / span 2; border:1px solid var(--c-border); border-radius:10px; padding:12px; background: var(--c-surface);">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:10px;">
                        <div style="font-weight:700;">Backlog por área (casos abiertos)</div>
                        <div class="muted">Casos sin cierre</div>
                    </div>
                    <div style="position:relative; height: 300px;">
                        <canvas id="chart-backlog"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
        <script>
        (function () {
            if (!window.Chart) return;

            const sla = @json($slaSummary);
            const backlog = @json($backlogByArea);
            const crit = @json($criticidad);
            const trend = @json($trend);

            function cssVar(name){
                return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
            }

            const cOk = cssVar('--c-sla-ok');
            const cWarn = cssVar('--c-sla-warn');
            const cBad = cssVar('--c-sla-bad');
            const cPrimary = cssVar('--c-primary');
            const cPrimary2 = cssVar('--c-primary-2');
            const cBorder = cssVar('--c-border');

            const ctxSla = document.getElementById('chart-sla');
            if (ctxSla) {
                new Chart(ctxSla, {
                    type: 'doughnut',
                    data: {
                        labels: ['OK', 'Por vencer', 'Incumplido'],
                        datasets: [{
                            data: [Number(sla.ok || 0), Number(sla.warn || 0), Number(sla.bad || 0)],
                            backgroundColor: [cOk, cWarn, cBad],
                            borderColor: [cOk, cWarn, cBad],
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } },
                    }
                });
            }

            const ctxCrit = document.getElementById('chart-crit');
            if (ctxCrit) {
                const labels = (crit || []).map(r => String(r.label || 'Sin dato'));
                const values = (crit || []).map(r => Number(r.total || 0));
                new Chart(ctxCrit, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Casos',
                            data: values,
                            backgroundColor: cPrimary,
                            borderColor: cPrimary2,
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                            x: { ticks: { maxRotation: 0, minRotation: 0 } }
                        }
                    }
                });
            }

            const ctxTrend = document.getElementById('chart-trend');
            if (ctxTrend) {
                const labels = (trend && trend.labels) ? trend.labels : [];
                const opened = (trend && trend.opened) ? trend.opened : [];
                const closed = (trend && trend.closed) ? trend.closed : [];
                new Chart(ctxTrend, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Abiertos',
                                data: opened,
                                borderColor: cOk,
                                backgroundColor: cOk,
                                tension: 0.25,
                                fill: false,
                            },
                            {
                                label: 'Cerrados',
                                data: closed,
                                borderColor: cBad,
                                backgroundColor: cBad,
                                tension: 0.25,
                                fill: false,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { position: 'bottom' } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } },
                            x: { grid: { color: 'transparent' } }
                        }
                    }
                });
            }

            const ctxBacklog = document.getElementById('chart-backlog');
            if (ctxBacklog) {
                const labels = (backlog || []).map(r => String(r.area || 'Sin área'));
                const values = (backlog || []).map(r => Number(r.total || 0));
                new Chart(ctxBacklog, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Casos abiertos',
                            data: values,
                            backgroundColor: cPrimary,
                            borderColor: cBorder,
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        indexAxis: 'y',
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { beginAtZero: true, ticks: { precision: 0 } },
                            y: { ticks: { autoSkip: false } }
                        }
                    }
                });
            }
        })();
        </script>
    </div>
@endsection
