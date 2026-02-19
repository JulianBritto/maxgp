@extends('layouts.maxgp')

@section('title', 'Análisis de datos · ' . config('app.name'))
@section('topbar', 'Análisis de datos')

@section('content')
    <div class="page">
        <div class="page-head">
            <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                <div class="h1" style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Análisis de datos</div>
                <button class="btn" type="button" data-summary-open style="padding:6px 12px; border-radius:999px;">Resumen</button>
            </div>
            <div class="muted">Datos calculados desde casos</div>
        </div>

        @php
            $kpis = $kpis ?? [];
            $general = $general ?? ['total' => 0, 'abiertosPct' => 0, 'cerradosPct' => 0];
            $categoryCounts = $categoryCounts ?? [];
            $areaCounts = $areaCounts ?? [];
            $ans = $ans ?? ['cumple' => 0, 'no_cumple' => 0];
            $tipoCounts = $tipoCounts ?? [];
            $cases = $cases ?? [];
            $generalCounts = $generalCounts ?? ['abiertos' => 0, 'cerrados' => 0];
            $byArea = $byArea ?? [];
            $range = $range ?? ['minApertura' => null, 'maxApertura' => null, 'generado' => null];

            $ansTotal = (int) (($ans['cumple'] ?? 0) + ($ans['no_cumple'] ?? 0));
            $ansCumplePct = $ansTotal ? round((($ans['cumple'] ?? 0) / $ansTotal) * 100, 2) : 0;
            $ansNoCumplePct = $ansTotal ? round((($ans['no_cumple'] ?? 0) / $ansTotal) * 100, 2) : 0;

            $topCatName = '';
            $topCatCount = 0;
            foreach ($categoryCounts as $n => $c) { $topCatName = (string) $n; $topCatCount = (int) $c; break; }

            $topAreaName = '';
            $topAreaCount = 0;
            foreach ($areaCounts as $n => $c) { $topAreaName = (string) $n; $topAreaCount = (int) $c; break; }
        @endphp

        <div class="panel" style="padding:14px;">
            <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                <div>
                    <div style="font-weight:800;">Resumen</div>
                    <div class="muted" style="font-size:12px;">Total casos: {{ number_format((int) ($general['total'] ?? 0)) }}</div>
                </div>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <span class="chip">% Abiertos: {{ number_format((float) ($general['abiertosPct'] ?? 0), 2) }}%</span>
                    <span class="chip">% Cerrados: {{ number_format((float) ($general['cerradosPct'] ?? 0), 2) }}%</span>
                </div>
            </div>

            <div class="analysis-kpi-grid" style="margin-top:12px; display:grid; grid-template-columns: repeat(5, minmax(180px, 1fr)); gap:12px;">
                @foreach($kpis as $k)
                    <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px; background: var(--c-surface);">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
                            <div style="font-weight:900; font-size:12px; color: var(--c-muted); letter-spacing:.3px;">{{ strtoupper($k['area'] ?? '') }}</div>
                            <button class="btn" type="button" data-detail-btn data-scope="area" data-area="{{ $k['area'] ?? '' }}" style="padding:6px 10px; border-radius:999px;">Ver detalles</button>
                        </div>
                        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-top:10px;">
                            <div>
                                <div class="muted" style="font-size:12px;">% Abiertos</div>
                                <div style="font-weight:900; font-size:18px;">{{ number_format((float) ($k['abiertosPct'] ?? 0), 2) }}%</div>
                            </div>
                            <div>
                                <div class="muted" style="font-size:12px;">% Cerrados</div>
                                <div style="font-weight:900; font-size:18px;">{{ number_format((float) ($k['cerradosPct'] ?? 0), 2) }}%</div>
                            </div>
                        </div>
                        <div class="muted" style="font-size:12px; margin-top:8px;">Total: {{ (int) ($k['total'] ?? 0) }}</div>
                    </div>
                @endforeach

                <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px; background: var(--c-surface);">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
                        <div style="font-weight:900; font-size:12px; color: var(--c-muted); letter-spacing:.3px;">GENERAL</div>
                        <button class="btn" type="button" data-detail-btn data-scope="all" style="padding:6px 10px; border-radius:999px;">Ver detalles</button>
                    </div>
                    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px; margin-top:10px;">
                        <div>
                            <div class="muted" style="font-size:12px;">% Abiertos</div>
                            <div style="font-weight:900; font-size:18px;">{{ number_format((float) ($general['abiertosPct'] ?? 0), 2) }}%</div>
                        </div>
                        <div>
                            <div class="muted" style="font-size:12px;">% Cerrados</div>
                            <div style="font-weight:900; font-size:18px;">{{ number_format((float) ($general['cerradosPct'] ?? 0), 2) }}%</div>
                        </div>
                    </div>
                    <div class="muted" style="font-size:12px; margin-top:8px;">Total: {{ (int) ($general['total'] ?? 0) }}</div>
                </div>
            </div>

            <div class="analysis-charts-top" style="margin-top:14px; display:grid; grid-template-columns: 2fr 1fr; gap:12px; align-items:stretch;">
                <div class="panel" style="padding:12px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px;">
                        <div style="font-weight:900;">Categoría</div>
                        <button class="btn" type="button" data-detail-btn data-scope="categoria" style="padding:6px 10px; border-radius:999px;">Ver detalles</button>
                    </div>
                    <div class="muted" style="font-size:12px; margin-bottom:8px;">Recuento por actividad/tipo (top)</div>
                    <div style="height:320px;">
                        <canvas id="chartCategoria"></canvas>
                    </div>
                </div>
                <div class="panel" style="padding:12px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px;">
                        <div style="font-weight:900;">Cumplimiento de ANS</div>
                        <button class="btn" type="button" data-detail-btn data-scope="ans" style="padding:6px 10px; border-radius:999px;">Ver detalles</button>
                    </div>
                    <div class="muted" style="font-size:12px; margin-bottom:8px;">Cumple vs No cumple</div>
                    <div style="height:320px;">
                        <canvas id="chartAns"></canvas>
                    </div>
                </div>
            </div>

            <div class="analysis-charts-bottom" style="margin-top:12px; display:grid; grid-template-columns: 1fr 1fr; gap:12px; align-items:stretch;">
                <div class="panel" style="padding:12px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px;">
                        <div style="font-weight:900;">Casos asignados por área</div>
                        <button class="btn" type="button" data-detail-btn data-scope="areas" style="padding:6px 10px; border-radius:999px;">Ver detalles</button>
                    </div>
                    <div class="muted" style="font-size:12px; margin-bottom:8px;">Distribución de casos</div>
                    <div style="height:320px;">
                        <canvas id="chartAreas"></canvas>
                    </div>
                </div>
                <div class="panel" style="padding:12px;">
                    <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; margin-bottom:8px;">
                        <div style="font-weight:900;">Tipo de caso creado</div>
                        <button class="btn" type="button" data-detail-btn data-scope="tipo" style="padding:6px 10px; border-radius:999px;">Ver detalles</button>
                    </div>
                    <div class="muted" style="font-size:12px; margin-bottom:8px;">Distribución por tipo</div>
                    <div style="height:320px;">
                        <canvas id="chartTipo"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="analysisSummaryModal" style="display:none; position:fixed; inset:0; z-index:10000; background: var(--c-focus); padding: 18px; overflow:auto;" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="panel" style="max-width: 1100px; margin: 30px auto;">
            <div class="toolbar">
                <div style="min-width:0;">
                    <div style="font-weight:900; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">Resumen para gerencia</div>
                    <div class="muted" style="font-size:12px;">
                        Generado: {{ $range['generado'] ?? '—' }}
                        @if(($range['minApertura'] ?? null) || ($range['maxApertura'] ?? null))
                            • Rango aperturas: {{ $range['minApertura'] ?? '—' }} → {{ $range['maxApertura'] ?? '—' }}
                        @endif
                    </div>
                </div>
                <button type="button" class="icon-btn" data-summary-close aria-label="Cerrar">✕</button>
            </div>
            <div style="padding:14px;">
                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                    <span class="chip">Total casos: {{ number_format((int) ($general['total'] ?? 0)) }}</span>
                    <span class="chip">Abiertos: {{ number_format((int) ($generalCounts['abiertos'] ?? 0)) }} ({{ number_format((float) ($general['abiertosPct'] ?? 0), 2) }}%)</span>
                    <span class="chip">Cerrados: {{ number_format((int) ($generalCounts['cerrados'] ?? 0)) }} ({{ number_format((float) ($general['cerradosPct'] ?? 0), 2) }}%)</span>
                    <span class="chip">ANS cumple: {{ number_format((int) ($ans['cumple'] ?? 0)) }} ({{ number_format($ansCumplePct, 2) }}%)</span>
                    <span class="chip">ANS no cumple: {{ number_format((int) ($ans['no_cumple'] ?? 0)) }} ({{ number_format($ansNoCumplePct, 2) }}%)</span>
                </div>

                <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px; background: #fbfcfd;">
                    <div style="font-weight:900; margin-bottom:8px;">1) Panorama general</div>
                    <div class="muted" style="line-height:1.5;">
                        En el conjunto analizado se registran <b>{{ number_format((int) ($general['total'] ?? 0)) }}</b> casos.
                        Actualmente, el <b>{{ number_format((float) ($general['abiertosPct'] ?? 0), 2) }}%</b> se encuentra abierto
                        y el <b>{{ number_format((float) ($general['cerradosPct'] ?? 0), 2) }}%</b> cerrado.
                        En cumplimiento de ANS, <b>{{ number_format($ansCumplePct, 2) }}%</b> cumple y <b>{{ number_format($ansNoCumplePct, 2) }}%</b> no cumple.
                    </div>
                </div>

                <div style="margin-top:12px; display:grid; grid-template-columns: 1fr 1fr; gap:12px;">
                    <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px;">
                        <div style="font-weight:900; margin-bottom:8px;">2) Distribución por áreas (resumen)</div>
                        <div class="muted" style="font-size:12px; margin-bottom:10px;">
                            Área con mayor volumen: <b>{{ $topAreaName ?: '—' }}</b> ({{ (int) $topAreaCount }})
                        </div>
                        <div class="muted" style="line-height:1.6;">
                            @foreach($kpis as $k)
                                @php
                                    $areaName = $k['area'] ?? '';
                                    $a = $byArea[$areaName] ?? ['total' => 0, 'abiertos' => 0, 'cerrados' => 0];
                                @endphp
                                <div>
                                    <b>{{ $areaName }}</b> — Total: {{ (int) ($a['total'] ?? 0) }}, Abiertos: {{ (int) ($a['abiertos'] ?? 0) }} ({{ number_format((float) ($k['abiertosPct'] ?? 0), 2) }}%), Cerrados: {{ (int) ($a['cerrados'] ?? 0) }} ({{ number_format((float) ($k['cerradosPct'] ?? 0), 2) }}%).
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div style="border:1px solid var(--c-border); border-radius:10px; padding:12px;">
                        <div style="font-weight:900; margin-bottom:8px;">3) Categorías principales</div>
                        <div class="muted" style="font-size:12px; margin-bottom:10px;">
                            Categoría más frecuente: <b>{{ $topCatName ?: '—' }}</b> ({{ (int) $topCatCount }})
                        </div>
                        <div class="muted" style="line-height:1.6;">
                            @foreach($categoryCounts as $name => $count)
                                <div>• {{ $name }}: <b>{{ (int) $count }}</b></div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div style="margin-top:12px; border:1px solid var(--c-border); border-radius:10px; padding:12px;">
                    <div style="font-weight:900; margin-bottom:8px;">4) Tipología de casos</div>
                    <div class="muted" style="line-height:1.6;">
                        @foreach($tipoCounts as $name => $count)
                            <div>• {{ $name }}: <b>{{ (int) $count }}</b></div>
                        @endforeach
                    </div>
                </div>

                <div style="margin-top:12px; border:1px dashed var(--c-border); border-radius:10px; padding:12px;">
                    <div style="font-weight:900; margin-bottom:8px;">5) Lecturas clave</div>
                    <div class="muted" style="line-height:1.6;">
                        <div>• El mayor volumen se concentra en <b>{{ $topAreaName ?: '—' }}</b>.</div>
                        <div>• La categoría con más recurrencia es <b>{{ $topCatName ?: '—' }}</b>.</div>
                        <div>• Los casos <b>no cumplen ANS</b> representan <b>{{ number_format($ansNoCumplePct, 2) }}%</b> del total evaluado para ANS.</div>
                    </div>
                </div>

                <div class="muted" style="margin-top:10px; font-size:12px;">
                    Nota: Este resumen se calcula con los últimos registros disponibles (hasta 5000) y el cumplimiento ANS se evalúa con la criticidad y el tiempo transcurrido desde apertura (o cierre si aplica).
                </div>
            </div>
        </div>
    </div>

    <div id="analysisDetailModal" style="display:none; position:fixed; inset:0; z-index:10000; background: var(--c-focus); padding: 18px; overflow:auto;" aria-hidden="true" role="dialog" aria-modal="true">
        <div class="panel" style="max-width: 1100px; margin: 30px auto;">
            <div class="toolbar">
                <div style="min-width:0;">
                    <div style="font-weight:900; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" data-detail-title>Detalles</div>
                    <div class="muted" style="font-size:12px;" data-detail-subtitle></div>
                </div>
                <button type="button" class="icon-btn" data-detail-close aria-label="Cerrar">✕</button>
            </div>
            <div style="padding:12px;">
                <div class="muted" style="font-size:12px; margin-bottom:10px;" data-detail-count></div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Nro caso</th>
                                <th>Criticidad</th>
                                <th>Días abiertos</th>
                                <th>Cumple SLA</th>
                            </tr>
                        </thead>
                        <tbody data-detail-tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const summaryModal = document.getElementById('analysisSummaryModal');
            const summaryOpen = document.querySelector('[data-summary-open]');
            const summaryClose = summaryModal?.querySelector('[data-summary-close]');
            const prevBodyOverflowSummary = document.body.style.overflow;

            function openSummary(){
                if (!summaryModal) return;
                summaryModal.style.display = 'block';
                summaryModal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeSummary(){
                if (!summaryModal) return;
                summaryModal.style.display = 'none';
                summaryModal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = prevBodyOverflowSummary;
            }

            summaryOpen?.addEventListener('click', function(e){
                e.preventDefault();
                openSummary();
            });
            summaryClose?.addEventListener('click', closeSummary);
            summaryModal?.addEventListener('click', function(e){
                if (e.target === summaryModal) closeSummary();
            });

            const categoryCounts = @json($categoryCounts);
            const areaCounts = @json($areaCounts);
            const ans = @json($ans);
            const tipoCounts = @json($tipoCounts);
            const cases = @json($cases);

            const modal = document.getElementById('analysisDetailModal');
            const closeBtn = modal?.querySelector('[data-detail-close]');
            const titleEl = modal?.querySelector('[data-detail-title]');
            const subtitleEl = modal?.querySelector('[data-detail-subtitle]');
            const countEl = modal?.querySelector('[data-detail-count]');
            const tbody = modal?.querySelector('[data-detail-tbody]');
            const prevBodyOverflow = document.body.style.overflow;

            function norm(s){
                return String(s || '').trim().toLowerCase();
            }

            function openDetailModal(title, subtitle, rows) {
                if (!modal || !titleEl || !subtitleEl || !countEl || !tbody) return;

                titleEl.textContent = title || 'Detalles';
                subtitleEl.textContent = subtitle || '';
                countEl.textContent = `Casos: ${rows.length}`;

                // ordenar por días abiertos desc
                rows = rows.slice().sort((a, b) => Number(b.dias || 0) - Number(a.dias || 0));

                tbody.innerHTML = '';
                for (const r of rows) {
                    const tr = document.createElement('tr');
                    const nro = String(r.nro || '—');
                    const crit = String(r.criticidad || '—');
                    const dias = Number.isFinite(Number(r.dias)) ? String(r.dias) : '—';
                    const slaOk = !!r.slaOk;
                    tr.innerHTML = `
                        <td style="font-weight:800;">${escapeHtml(nro)}</td>
                        <td>${escapeHtml(crit)}</td>
                        <td>${escapeHtml(dias)}</td>
                        <td><span class="chip ${slaOk ? 'sla-ok' : 'sla-bad'}">${slaOk ? 'Cumple' : 'No cumple'}</span></td>
                    `;
                    tbody.appendChild(tr);
                }

                modal.style.display = 'block';
                modal.setAttribute('aria-hidden', 'false');
                document.body.style.overflow = 'hidden';
            }

            function closeDetailModal() {
                if (!modal) return;
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
                document.body.style.overflow = prevBodyOverflow;
            }

            function escapeHtml(str) {
                return String(str)
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            closeBtn?.addEventListener('click', closeDetailModal);
            modal?.addEventListener('click', function (e) {
                if (e.target === modal) closeDetailModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeDetailModal();
            });

            document.addEventListener('click', function (e) {
                const btn = e.target.closest('[data-detail-btn]');
                if (!btn) return;
                e.preventDefault();

                const scope = String(btn.getAttribute('data-scope') || '');
                let rows = Array.isArray(cases) ? cases : [];

                if (scope === 'area') {
                    const area = String(btn.getAttribute('data-area') || '').trim();
                    rows = rows.filter(r => String(r.area || '').trim() === area);
                    openDetailModal(`Detalles · ${area}`, 'Casos asignados a esta área', rows);
                    return;
                }

                if (scope === 'ans') {
                    openDetailModal('Detalles · Cumplimiento de ANS', 'Cumple vs No cumple', rows);
                    return;
                }

                if (scope === 'categoria') {
                    openDetailModal('Detalles · Categoría', 'Casos usados en el recuento de categoría', rows);
                    return;
                }

                if (scope === 'areas') {
                    openDetailModal('Detalles · Casos por área', 'Casos usados en la distribución por área', rows);
                    return;
                }

                if (scope === 'tipo') {
                    openDetailModal('Detalles · Tipo de caso', 'Casos usados en la distribución por tipo', rows);
                    return;
                }

                openDetailModal('Detalles · General', 'Todos los casos usados en el dashboard', rows);
            });

            const styles = getComputedStyle(document.documentElement);
            const cText = styles.getPropertyValue('--c-text').trim() || '#111827';
            const cMuted = styles.getPropertyValue('--c-muted').trim() || '#6b7280';
            const cPrimary = styles.getPropertyValue('--c-primary').trim() || '#2f7ea6';
            const cPrimary2 = styles.getPropertyValue('--c-primary-2').trim() || '#2a6f93';
            const cOk = styles.getPropertyValue('--c-sla-ok').trim() || '#16a34a';
            const cWarn = styles.getPropertyValue('--c-sla-warn').trim() || '#f59e0b';
            const cBad = styles.getPropertyValue('--c-sla-bad').trim() || '#dc2626';

            Chart.defaults.color = cText;
            Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
            Chart.defaults.plugins.legend.labels.color = cMuted;
            Chart.defaults.scale.ticks.color = cMuted;
            Chart.defaults.scale.grid.color = 'rgba(107,114,128,.20)';

            function makeDonutColors(n) {
                const palette = [cPrimary, cPrimary2, cOk, cWarn, cBad];
                const out = [];
                for (let i = 0; i < n; i++) out.push(palette[i % palette.length]);
                return out;
            }

            function buildBar(canvasId, labels, values) {
                const el = document.getElementById(canvasId);
                if (!el) return;
                if (!labels.length) {
                    el.parentElement.innerHTML = '<div class="muted">Sin datos</div>';
                    return;
                }
                new Chart(el.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Recuento',
                            data: values,
                            backgroundColor: cPrimary,
                            borderRadius: 8,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { enabled: true }
                        },
                        scales: {
                            x: { ticks: { maxRotation: 0, autoSkip: true } },
                            y: { beginAtZero: true }
                        }
                    }
                });
            }

            function buildDonut(canvasId, labels, values, colors) {
                const el = document.getElementById(canvasId);
                if (!el) return;
                if (!labels.length) {
                    el.parentElement.innerHTML = '<div class="muted">Sin datos</div>';
                    return;
                }
                new Chart(el.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels,
                        datasets: [{
                            data: values,
                            backgroundColor: colors,
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                            tooltip: { enabled: true }
                        },
                        cutout: '65%'
                    }
                });
            }

            const catLabels = Object.keys(categoryCounts);
            const catValues = Object.values(categoryCounts);
            buildBar('chartCategoria', catLabels, catValues);

            buildDonut('chartAns', ['Cumple', 'No cumple'], [Number(ans.cumple || 0), Number(ans.no_cumple || 0)], [cOk, cBad]);

            const areaLabels = Object.keys(areaCounts);
            const areaValues = Object.values(areaCounts);
            buildDonut('chartAreas', areaLabels, areaValues, makeDonutColors(areaLabels.length));

            const tipoLabels = Object.keys(tipoCounts);
            const tipoValues = Object.values(tipoCounts);
            buildDonut('chartTipo', tipoLabels, tipoValues, makeDonutColors(tipoLabels.length));
        })();
    </script>

    <style>
        @media (max-width: 1200px){
            .analysis-kpi-grid{grid-template-columns: repeat(2, minmax(180px, 1fr)) !important;}
        }
        @media (max-width: 960px){
            .analysis-charts-top{grid-template-columns: 1fr !important;}
            .analysis-charts-bottom{grid-template-columns: 1fr !important;}
        }
    </style>
@endsection
