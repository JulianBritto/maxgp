@extends('layouts.maxgp')

@section('title', 'Inicio · ' . config('app.name'))
@section('topbar', 'Inicio')

@section('content')
    @php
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

        $slaStateFor = function ($minutesOpen, $slaMinutes) use ($SLA_WARN_RATIO) {
            if ($minutesOpen === null || $slaMinutes <= 0) return 'ok';
            if ($minutesOpen > $slaMinutes) return 'bad';
            if ($minutesOpen >= ($slaMinutes * $SLA_WARN_RATIO)) return 'warn';
            return 'ok';
        };
    @endphp

    <div class="page">
        <div class="col" style="width:100%; overflow: visible;">
            <div class="col-head">
                @php
                    $areaOptions = collect($casos ?? [])->pluck('area_nombre')->filter()->unique()->sort()->values()->all();
                    $consultaAt = now();
                @endphp
                <div style="display:flex; align-items:center; justify-content:space-between; gap:14px; width:100%; min-width:0;">
                    <div style="display:flex; align-items:center; gap:14px; min-width:0; flex-wrap:wrap;">
                        <div style="font-weight:900;">Resumen de casos</div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="font-size:12px; color: var(--c-muted); font-weight:800;">Área</div>
                            <div class="dropdown" data-area-dd>
                                <input type="hidden" id="f-area" value="" />
                                <button type="button" class="dropdown-btn" data-dd-btn aria-haspopup="listbox" aria-expanded="false">
                                    <span class="dd-label" data-dd-label>Todas</span>
                                    <span class="dd-caret">▾</span>
                                </button>
                                <div class="dropdown-menu" data-dd-menu role="listbox" style="display:none;">
                                    <button class="dropdown-item" type="button" role="option" aria-selected="true" data-value="">Todas</button>
                                    @foreach($areaOptions as $a)
                                        <button class="dropdown-item" type="button" role="option" aria-selected="false" data-value="{{ $a }}">{{ $a }}</button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="font-size:12px; color: var(--c-muted); font-weight:800;">Fecha consulta</div>
                            <span class="chip" id="consultaAt" data-consulta-iso="{{ $consultaAt->toIso8601String() }}">{{ $consultaAt->format('Y-m-d H:i:s') }}</span>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px; flex:0 0 auto;">
                        <button class="btn" type="button" id="btnActualizar">Actualizar</button>
                    </div>
                </div>
            </div>
            <div class="col-body" style="padding:0;">
                <div style="display:flex; align-items:stretch; gap:0;">
                    <div style="flex:1 1 auto; min-width:0;">
                        <table style="width:100%; border-collapse: collapse;">
                            <thead>
                            <tr style="background:#fbfcfd; border-bottom: 1px solid var(--c-border);">
                                <th style="text-align:center; padding:12px; font-size:12px; color: var(--c-surface);">Nro. Caso</th>
                                <th style="text-align:center; padding:12px; font-size:12px; color: var(--c-surface);">Área asignada</th>
                                <th style="text-align:center; padding:12px; font-size:12px; color: var(--c-surface);">Criticidad</th>
                                <th style="text-align:center; padding:12px; font-size:12px; color: var(--c-surface);">Días abiertos</th>
                                <th style="text-align:center; padding:12px; font-size:12px; color: var(--c-surface);">SLA</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach(($casos ?? []) as $c)
                                @php
                                    $opened = \Illuminate\Support\Carbon::parse($c->fecha_apertura);
                                    $end = $c->fecha_cierre ? \Illuminate\Support\Carbon::parse($c->fecha_cierre) : now();
                                    $minutesOpen = $opened->diffInMinutes($end);
                                    $secondsOpen = $opened->diffInSeconds($end);
                                    $daysPart = intdiv($secondsOpen, 86400);
                                    $hoursPart = intdiv($secondsOpen % 86400, 3600);
                                    $minsPart = intdiv($secondsOpen % 3600, 60);
                                    $secsPart = $secondsOpen % 60;
                                    $elapsedText = sprintf('%dd %02dh %02dm %02ds', $daysPart, $hoursPart, $minsPart, $secsPart);
                                    $slaMinutes = $slaMinutesFor($c->criticidad);
                                    $state = $slaStateFor($minutesOpen, $slaMinutes);
                                    $slaText = $state === 'bad' ? 'Incumplido' : ($state === 'warn' ? 'Por vencer' : 'OK');
                                    $slaClass = $state === 'bad' ? 'sla-bad' : ($state === 'warn' ? 'sla-warn' : 'sla-ok');

                                    $openedIso = $opened->toIso8601String();
                                    $closedIso = $c->fecha_cierre ? \Illuminate\Support\Carbon::parse($c->fecha_cierre)->toIso8601String() : '';
                                @endphp
                                <tr style="border-bottom: 1px solid var(--c-border);" data-row data-area="{{ $c->area_nombre ?? '' }}" data-opened="{{ $openedIso }}" data-closed="{{ $closedIso }}" data-crit="{{ $c->criticidad ?? '' }}" data-sla-state="{{ $state }}">
                                    <td style="padding:12px; font-weight:900; font-size:12px; color: var(--c-muted); text-align:center;" data-caso>{{ $c->nro_caso }}</td>
                                    <td style="padding:12px; text-align:center;" data-area-cell>
                                        <span class="chip">{{ $c->area_nombre ?? '—' }}</span>
                                    </td>
                                    <td style="padding:12px; text-align:center;">
                                        <span class="chip">{{ $c->criticidad ?? '—' }}</span>
                                    </td>
                                    <td style="padding:12px; text-align:center;">
                                        <span class="chip" data-elapsed>{{ $elapsedText }}</span>
                                    </td>
                                    <td style="padding:12px; text-align:center;">
                                        <span class="chip {{ $slaClass }}" data-sla>{{ $slaText }}</span>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div style="flex:0 0 340px; border-left: 1px solid var(--c-border); padding: 12px; background: var(--c-surface);">
                        <div style="font-weight:900; font-size: 12px; color: var(--c-muted); margin-bottom: 10px;">SLA</div>
                        <div style="position:relative; height: 240px;">
                            <canvas id="slaPie"></canvas>
                        </div>
                        <div style="font-size:12px; color: var(--c-muted); margin-top: 10px;">
                            Clic en un segmento para ver el detalle.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="slaModal" style="display:none; position:fixed; inset:0; background: var(--c-focus); padding: 18px; overflow:auto;">
        <div class="col" style="max-width: 900px; margin: 30px auto;">
            <div class="col-head">
                <div style="font-weight:900;" id="slaModalTitle">Detalle</div>
                <button type="button" class="icon-btn" id="slaModalClose" aria-label="Cerrar">✕</button>
            </div>
            <div class="col-body" style="padding:0;">
                <table style="width:100%; border-collapse: collapse;">
                    <thead>
                    <tr style="background:#fbfcfd; border-bottom: 1px solid var(--c-border);">
                        <th style="text-align:left; padding:12px; font-size:12px; color: var(--c-surface);">Nro. Caso</th>
                        <th style="text-align:left; padding:12px; font-size:12px; color: var(--c-surface);">Área asignada</th>
                        <th style="text-align:left; padding:12px; font-size:12px; color: var(--c-surface);">Días abiertos</th>
                        <th style="text-align:left; padding:12px; font-size:12px; color: var(--c-surface);">SLA</th>
                    </tr>
                    </thead>
                    <tbody id="slaModalTbody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const areaValue = document.getElementById('f-area');
            const ddRoot = document.querySelector('[data-area-dd]');
            const ddBtn = ddRoot?.querySelector('[data-dd-btn]');
            const ddLabel = ddRoot?.querySelector('[data-dd-label]');
            const ddMenu = ddRoot?.querySelector('[data-dd-menu]');
            const consultaEl = document.getElementById('consultaAt');
            const btnActualizar = document.getElementById('btnActualizar');
            const pieCanvas = document.getElementById('slaPie');
            const modal = document.getElementById('slaModal');
            const modalTitle = document.getElementById('slaModalTitle');
            const modalTbody = document.getElementById('slaModalTbody');
            const modalClose = document.getElementById('slaModalClose');
            if (!areaValue || !ddRoot || !ddBtn || !ddLabel || !ddMenu || !consultaEl || !btnActualizar || !pieCanvas || !modal || !modalTitle || !modalTbody || !modalClose) return;

            const SLA_WARN_RATIO = 0.8;
            const SLA_MINUTOS_POR_CRITICIDAD = {
                critica: 3 * 60,
                alta: 7 * 60,
                media: 36 * 60,
                baja: 72 * 60,
            };
            const SLA_MINUTOS_DEFAULT = SLA_MINUTOS_POR_CRITICIDAD.media;

            function closeMenu(){
                ddMenu.style.display = 'none';
                ddBtn.setAttribute('aria-expanded', 'false');
            }

            function openMenu(){
                ddMenu.style.display = 'block';
                ddBtn.setAttribute('aria-expanded', 'true');
            }

            function toggleMenu(){
                if (ddMenu.style.display === 'block') closeMenu();
                else openMenu();
            }

            function apply() {
                const v = String(areaValue.value || '').trim();
                const rows = Array.from(document.querySelectorAll('[data-row]'));
                rows.forEach(tr => {
                    const area = String(tr.getAttribute('data-area') || '').trim();
                    tr.style.display = (!v || area === v) ? '' : 'none';
                });

                updateChart();
            }

            function parseLocalDate(dateStr) {
                if (!dateStr) return null;
                const normalized = String(dateStr).trim().replace(' ', 'T');
                const d = new Date(normalized);
                return isNaN(d.getTime()) ? null : d;
            }

            function pad2(n){
                return String(n).padStart(2, '0');
            }

            function formatNow(d){
                const y = d.getFullYear();
                const m = pad2(d.getMonth() + 1);
                const day = pad2(d.getDate());
                const hh = pad2(d.getHours());
                const mm = pad2(d.getMinutes());
                const ss = pad2(d.getSeconds());
                return `${y}-${m}-${day} ${hh}:${mm}:${ss}`;
            }

            function normCriticidad(c){
                const v = String(c || '').trim().toLowerCase();
                return v
                    .replaceAll('í', 'i')
                    .replaceAll('á', 'a')
                    .replaceAll('é', 'e')
                    .replaceAll('ó', 'o')
                    .replaceAll('ú', 'u');
            }

            function getSlaMinutes(crit){
                const key = normCriticidad(crit);
                if (key.includes('crit')) return SLA_MINUTOS_POR_CRITICIDAD.critica;
                if (key.includes('alta')) return SLA_MINUTOS_POR_CRITICIDAD.alta;
                if (key.includes('media') || key.includes('medio')) return SLA_MINUTOS_POR_CRITICIDAD.media;
                if (key.includes('baja')) return SLA_MINUTOS_POR_CRITICIDAD.baja;
                return SLA_MINUTOS_DEFAULT;
            }

            function formatElapsedSeconds(totalSeconds){
                if (totalSeconds == null) return '—';
                const seconds = Math.max(0, Math.floor(totalSeconds));
                const d = Math.floor(seconds / 86400);
                const h = Math.floor((seconds % 86400) / 3600);
                const m = Math.floor((seconds % 3600) / 60);
                const s = seconds % 60;
                return `${d}d ${pad2(h)}h ${pad2(m)}m ${pad2(s)}s`;
            }

            function computeSlaState(minutesOpen, slaMinutes){
                if (minutesOpen == null || slaMinutes <= 0) return 'ok';
                if (minutesOpen > slaMinutes) return 'bad';
                if (minutesOpen >= (slaMinutes * SLA_WARN_RATIO)) return 'warn';
                return 'ok';
            }

            function updateTimes(){
                const now = new Date();
                consultaEl.textContent = formatNow(now);

                const rows = Array.from(document.querySelectorAll('[data-row]'));
                rows.forEach(tr => {
                    const opened = parseLocalDate(tr.getAttribute('data-opened'));
                    const closedRaw = String(tr.getAttribute('data-closed') || '').trim();
                    const closed = closedRaw ? parseLocalDate(closedRaw) : null;
                    const end = closed || now;
                    if (!opened) return;

                    const secondsOpen = Math.max(0, Math.floor((end.getTime() - opened.getTime()) / 1000));
                    const minutesOpen = Math.floor(secondsOpen / 60);

                    const elapsedEl = tr.querySelector('[data-elapsed]');
                    if (elapsedEl) elapsedEl.textContent = formatElapsedSeconds(secondsOpen);

                    const slaEl = tr.querySelector('[data-sla]');
                    if (slaEl) {
                        const crit = tr.getAttribute('data-crit') || '';
                        const slaMinutes = getSlaMinutes(crit);
                        const st = computeSlaState(minutesOpen, slaMinutes);
                        tr.setAttribute('data-sla-state', st);
                        slaEl.classList.remove('sla-ok', 'sla-warn', 'sla-bad');
                        slaEl.classList.add(st === 'bad' ? 'sla-bad' : (st === 'warn' ? 'sla-warn' : 'sla-ok'));
                        slaEl.textContent = st === 'bad' ? 'Incumplido' : (st === 'warn' ? 'Por vencer' : 'OK');
                    }
                });

                updateChart();
            }

            function cssVar(name){
                return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
            }

            function getVisibleRows(){
                return Array.from(document.querySelectorAll('[data-row]')).filter(tr => tr.style.display !== 'none');
            }

            function isFulfilledRow(tr){
                const st = String(tr.getAttribute('data-sla-state') || '').trim();
                return st !== 'bad';
            }

            function computeCounts(){
                const rows = getVisibleRows();
                let ok = 0;
                let bad = 0;
                rows.forEach(tr => {
                    if (isFulfilledRow(tr)) ok++;
                    else bad++;
                });
                return { ok, bad };
            }

            function openModal(kind){
                // kind: 'ok' | 'bad'
                const rows = getVisibleRows().filter(tr => (kind === 'ok') ? isFulfilledRow(tr) : !isFulfilledRow(tr));
                modalTitle.textContent = kind === 'ok' ? 'Casos cumplidos' : 'Casos vencidos';
                modalTbody.innerHTML = '';

                rows.forEach(tr => {
                    const nro = tr.querySelector('[data-caso]')?.textContent?.trim() || '';
                    const area = tr.querySelector('[data-area-cell]')?.textContent?.trim() || '—';
                    const elapsed = tr.querySelector('[data-elapsed]')?.textContent?.trim() || '—';
                    const slaText = tr.querySelector('[data-sla]')?.textContent?.trim() || '—';
                    const slaClass = tr.querySelector('[data-sla]')?.classList.contains('sla-bad') ? 'sla-bad' : (tr.querySelector('[data-sla]')?.classList.contains('sla-warn') ? 'sla-warn' : 'sla-ok');

                    const href = `/casos?nro=${encodeURIComponent(nro)}`;

                    const row = document.createElement('tr');
                    row.style.borderBottom = '1px solid var(--c-border)';
                    row.innerHTML = `
                        <td style="padding:12px; font-weight:900; font-size:12px;">
                            <a href="${href}" style="display:flex; flex-direction:column; gap:2px; text-decoration:none;">
                                <span style="font-size:11px; color: var(--c-muted); font-weight:800;">Ver</span>
                                <span style="color: var(--c-muted);">${nro}</span>
                            </a>
                        </td>
                        <td style="padding:12px;"><span class="chip">${area}</span></td>
                        <td style="padding:12px;"><span class="chip">${elapsed}</span></td>
                        <td style="padding:12px;"><span class="chip ${slaClass}">${slaText}</span></td>
                    `;
                    modalTbody.appendChild(row);
                });

                modal.style.display = 'block';
            }

            function closeModal(){
                modal.style.display = 'none';
            }

            let pieChart = null;
            function ensureChart(){
                if (pieChart) return pieChart;
                const okColor = cssVar('--c-sla-ok') || cssVar('--c-primary');
                const badColor = cssVar('--c-sla-bad') || cssVar('--c-primary-2');
                const ctx = pieCanvas.getContext('2d');
                pieChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Cumplidos', 'Vencidos'],
                        datasets: [{
                            data: [0, 0],
                            backgroundColor: [okColor, badColor],
                            borderColor: [okColor, badColor],
                            borderWidth: 1,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' },
                        },
                        onClick: function (_evt, elements) {
                            if (!elements || !elements.length) return;
                            const idx = elements[0].index;
                            if (idx === 0) openModal('ok');
                            if (idx === 1) openModal('bad');
                        }
                    }
                });
                return pieChart;
            }

            function updateChart(){
                const chart = ensureChart();
                const counts = computeCounts();
                chart.data.datasets[0].data = [counts.ok, counts.bad];
                chart.update();
            }

            ddBtn.addEventListener('click', function (e) {
                e.preventDefault();
                toggleMenu();
            });

            ddMenu.addEventListener('click', function (e) {
                const item = e.target.closest('[data-value]');
                if (!item) return;
                const value = String(item.getAttribute('data-value') || '');
                const label = item.textContent?.trim() || 'Todas';
                areaValue.value = value;
                ddLabel.textContent = label;

                ddMenu.querySelectorAll('.dropdown-item').forEach(btn => btn.setAttribute('aria-selected', 'false'));
                item.setAttribute('aria-selected', 'true');

                closeMenu();
                apply();
            });

            document.addEventListener('click', function (e) {
                if (!ddRoot.contains(e.target)) closeMenu();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeMenu();
            });

            modalClose.addEventListener('click', function () {
                closeModal();
            });
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });

            btnActualizar.addEventListener('click', function () {
                updateTimes();
            });

            apply();
            updateTimes();
        })();
    </script>
@endsection
