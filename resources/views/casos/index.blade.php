@extends('layouts.maxgp')

@section('title', 'Casos · ' . config('app.name'))
@section('topbar', 'Casos')

@section('content')
    @php
        $areas = $areas ?? collect($rows ?? [])->pluck('area')->filter()->unique()->values()->all();
    @endphp

    <div class="split-3" data-issue-navigator style="grid-template-columns: 280px 1fr;">
        <section class="col" aria-label="Filtros">
            <div class="col-head">
                <div style="font-weight:800;">Filtros</div>
                <button class="btn" type="button" data-reset>Limpiar</button>
            </div>
            <div class="col-body">
                <div class="field">
                    <label for="f-q">Buscar</label>
                    <input id="f-q" type="search" placeholder="ID, asunto, cliente…" data-filter="q" />
                </div>

                <div class="field">
                    <label>Estado</label>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <label style="display:flex; gap:8px; align-items:center; font-weight:600; color: var(--c-text);">
                            <input type="checkbox" checked data-filter-status value="abierto" /> Abierto
                        </label>
                        <label style="display:flex; gap:8px; align-items:center; font-weight:600; color: var(--c-text);">
                            <input type="checkbox" checked data-filter-status value="en progreso" /> En progreso
                        </label>
                        <label style="display:flex; gap:8px; align-items:center; font-weight:600; color: var(--c-text);">
                            <input type="checkbox" checked data-filter-status value="cerrado" /> Cerrado
                        </label>
                    </div>
                </div>

                <div class="field">
                    <label for="f-area">Área</label>
                    <select id="f-area" data-filter="area">
                        <option value="">Todas</option>
                        @foreach($areas as $a)
                            <option value="{{ $a }}">{{ $a }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="col" aria-label="Lista de casos">
            <div class="col-head">
                <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                    <div style="font-weight:800;">Casos</div>
                    <span class="chip" data-count>0</span>
                </div>
                <button class="btn primary" type="button">Crear</button>
            </div>
            <ul class="list" data-list>
                @foreach(($rows ?? []) as $r)
                    <li class="list-item" data-item data-id="{{ $r['id'] }}">
                        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px;">
                            <div class="key">{{ $r['nro'] }}</div>
                            <button class="btn" type="button" data-view-details>Ver detalles</button>
                        </div>
                        <div class="summary">{{ $r['asunto'] }}</div>
                        <div class="meta">
                            <span>{{ $r['cliente'] }}</span>
                            <span>•</span>
                            <span class="chip primary" data-status-chip>{{ $r['estado'] }}</span>
                            <span class="chip">{{ $r['area'] ?? '—' }}</span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>

    <div id="caseModal" style="display:none; position:fixed; inset:0; background: var(--c-focus); padding: 18px; overflow:auto;" aria-hidden="true">
        <div class="col" style="max-width: 980px; margin: 30px auto;">
            <div class="col-head">
                <div style="min-width:0;">
                    <div class="key" data-detail-key>—</div>
                    <div style="font-weight:900; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" data-detail-title>Seleccione un caso</div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="chip primary" data-detail-status>—</span>
                    <button type="button" class="icon-btn" id="caseModalClose" aria-label="Cerrar">✕</button>
                </div>
            </div>
            <div class="col-body">
                <div class="field">
                    <label>Transición de estado</label>
                    <select data-detail-transition>
                        <option value="Abierto">Abierto</option>
                        <option value="En progreso">En progreso</option>
                        <option value="Cerrado">Cerrado</option>
                    </select>
                </div>

                <div class="field">
                    <label>Asignación</label>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <span class="chip" data-detail-area>Área: —</span>
                        <span class="chip" data-detail-assignee>Asignado: —</span>
                    </div>
                </div>

                <div class="field">
                    <label>SLA / Días abiertos</label>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <span class="chip" data-detail-crit>Criticidad: —</span>
                        <span class="chip" data-detail-days>Días: —</span>
                        <span class="chip" data-detail-sla>SLA: —</span>
                    </div>
                    <div class="muted" style="font-size:12px; margin-top:6px;" data-detail-sla-meta></div>
                </div>

                <div class="field">
                    <label>Descripción</label>
                    <textarea readonly data-detail-desc></textarea>
                </div>

                <div class="field">
                    <label>Actividad / historial</label>
                    <div style="display:flex; flex-direction:column; gap:8px;" data-detail-activity></div>
                </div>

                <div class="field">
                    <label>Comentarios</label>
                    <div style="display:flex; flex-direction:column; gap:8px;" data-detail-comments></div>
                    <div style="display:flex; gap:8px; margin-top:10px;">
                        <input type="text" placeholder="Agregar comentario…" style="flex:1;" data-new-comment />
                        <button class="btn" type="button" data-add-comment>Agregar</button>
                    </div>
                    <div class="muted" style="font-size:12px; margin-top:8px;">Comentarios y transiciones son UI.</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const SLA_WARN_RATIO = 0.8;
            const SLA_MINUTOS_POR_CRITICIDAD = {
                critica: 3 * 60,
                alta: 7 * 60,
                media: 36 * 60,
                baja: 72 * 60,
            };
            const SLA_MINUTOS_DEFAULT = SLA_MINUTOS_POR_CRITICIDAD.media;

            const initialItems = @json($rows ?? []);
            const items = initialItems.map(i => ({
                ...i,
                comments: [],
                activityLog: [
                    { at: i.apertura, text: `Creado por ${i.creador || '—'}` },
                    i.actividad ? { at: i.ultima || i.apertura, text: i.actividad } : null,
                    i.cierre ? { at: i.cierre, text: 'Cierre' } : null,
                ].filter(Boolean),
            }));

            const root = document.querySelector('[data-issue-navigator]');
            if (!root) return;

            const qInput = root.querySelector('[data-filter="q"]');
            const areaSelect = root.querySelector('[data-filter="area"]');
            const statusChecks = Array.from(root.querySelectorAll('[data-filter-status]'));
            const resetBtn = root.querySelector('[data-reset]');

            const listEl = root.querySelector('[data-list]');
            const countEl = root.querySelector('[data-count]');

            const modal = document.getElementById('caseModal');
            const modalClose = document.getElementById('caseModalClose');
            const detailKey = modal?.querySelector('[data-detail-key]');
            const detailTitle = modal?.querySelector('[data-detail-title]');
            const detailStatus = modal?.querySelector('[data-detail-status]');
            const detailTransition = modal?.querySelector('[data-detail-transition]');
            const detailArea = modal?.querySelector('[data-detail-area]');
            const detailAssignee = modal?.querySelector('[data-detail-assignee]');
            const detailCrit = modal?.querySelector('[data-detail-crit]');
            const detailDays = modal?.querySelector('[data-detail-days]');
            const detailSla = modal?.querySelector('[data-detail-sla]');
            const detailSlaMeta = modal?.querySelector('[data-detail-sla-meta]');
            const detailDesc = modal?.querySelector('[data-detail-desc]');
            const detailActivity = modal?.querySelector('[data-detail-activity]');
            const detailComments = modal?.querySelector('[data-detail-comments]');
            const newComment = modal?.querySelector('[data-new-comment]');
            const addComment = modal?.querySelector('[data-add-comment]');

            if (!modal || !modalClose || !detailKey || !detailTitle || !detailStatus || !detailTransition || !detailArea || !detailAssignee || !detailCrit || !detailDays || !detailSla || !detailSlaMeta || !detailDesc || !detailActivity || !detailComments || !newComment || !addComment) return;

            let selectedId = null;

            function norm(s){
                return String(s || '').trim().toLowerCase();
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

            function getSlaMinutes(item){
                const key = normCriticidad(item.criticidad);
                if (key.includes('crit')) return SLA_MINUTOS_POR_CRITICIDAD.critica;
                if (key.includes('alta')) return SLA_MINUTOS_POR_CRITICIDAD.alta;
                if (key.includes('media') || key.includes('medio')) return SLA_MINUTOS_POR_CRITICIDAD.media;
                if (key.includes('baja')) return SLA_MINUTOS_POR_CRITICIDAD.baja;
                return SLA_MINUTOS_DEFAULT;
            }

            function parseLocalDate(dateStr) {
                if (!dateStr) return null;
                const normalized = String(dateStr).trim().replace(' ', 'T');
                const date = new Date(normalized);
                return isNaN(date.getTime()) ? null : date;
            }

            function minutesDiff(fromDate, toDate) {
                if (!fromDate || !toDate) return null;
                const ms = toDate.getTime() - fromDate.getTime();
                return Math.max(0, Math.floor(ms / 60000));
            }

            function daysDiff(fromDate, toDate) {
                if (!fromDate || !toDate) return null;
                const ms = toDate.getTime() - fromDate.getTime();
                return Math.max(0, Math.floor(ms / 86400000));
            }

            function fmtSlaMinutes(totalMinutes){
                if (totalMinutes == null) return '—';
                if (totalMinutes < 60) return `${totalMinutes} min`;
                const hours = Math.floor(totalMinutes / 60);
                const mins = totalMinutes % 60;
                if (hours < 24) return mins ? `${hours}h ${mins}m` : `${hours}h`;
                const days = Math.floor(hours / 24);
                const remH = hours % 24;
                if (remH) return `${days}d ${remH}h`;
                return `${days}d`;
            }

            function nowStamp() {
                const now = new Date();
                const y = now.getFullYear();
                const m = String(now.getMonth() + 1).padStart(2, '0');
                const d = String(now.getDate()).padStart(2, '0');
                const hh = String(now.getHours()).padStart(2, '0');
                const mm = String(now.getMinutes()).padStart(2, '0');
                return `${y}-${m}-${d} ${hh}:${mm}`;
            }

            function computeSla(item) {
                const openedAt = parseLocalDate(item.apertura);
                const closedAt = parseLocalDate(item.cierre);
                const now = new Date();
                const effectiveEnd = closedAt || now;
                const minutesOpen = minutesDiff(openedAt, effectiveEnd);
                const daysOpen = daysDiff(openedAt, effectiveEnd);
                const slaMinutes = getSlaMinutes(item);
                const ratio = (minutesOpen != null && slaMinutes > 0) ? (minutesOpen / slaMinutes) : 0;
                const breached = (minutesOpen !== null) ? (minutesOpen > slaMinutes) : false;
                const warn = !breached && (ratio >= SLA_WARN_RATIO);
                const state = breached ? 'bad' : (warn ? 'warn' : 'ok');
                return { minutesOpen, daysOpen, slaMinutes, state };
            }

            function getSelectedStatuses(){
                return new Set(statusChecks.filter(c => c.checked).map(c => norm(c.value)));
            }

            function filteredItems(){
                const q = norm(qInput?.value);
                const area = String(areaSelect?.value || '').trim();
                const st = getSelectedStatuses();

                return items.filter(i => {
                    const matchText = !q || [i.nro, i.asunto, i.cliente, i.contacto, i.tipo].some(v => norm(v).includes(q));
                    const matchArea = !area || (i.area || '') === area;
                    const matchStatus = st.size === 0 ? true : st.has(norm(i.estado));
                    return matchText && matchArea && matchStatus;
                });
            }

            function ensureListSlaChips(li, item) {
                const meta = li.querySelector('.meta');
                if (!meta) return;
                const { minutesOpen, slaMinutes, state } = computeSla(item);

                let daysChip = meta.querySelector('[data-days-chip]');
                if (!daysChip) {
                    daysChip = document.createElement('span');
                    daysChip.className = 'chip';
                    daysChip.setAttribute('data-days-chip', '');
                    meta.appendChild(daysChip);
                }
                const { daysOpen } = computeSla(item);
                daysChip.textContent = (daysOpen === null) ? 'Días: —' : `Días: ${daysOpen}`;

                let slaChip = meta.querySelector('[data-sla-chip]');
                if (!slaChip) {
                    slaChip = document.createElement('span');
                    slaChip.className = 'chip';
                    slaChip.setAttribute('data-sla-chip', '');
                    meta.appendChild(slaChip);
                }
                const transLabel = `SLA: ${fmtSlaMinutes(minutesOpen)} / ${fmtSlaMinutes(slaMinutes)}`;
                slaChip.className = `chip ${state === 'bad' ? 'sla-bad' : (state === 'warn' ? 'sla-warn' : 'sla-ok')}`;
                slaChip.textContent = state === 'bad' ? `${transLabel} (Incumplido)` : (state === 'warn' ? `${transLabel} (Por vencer)` : `${transLabel} (OK)`);
            }

            function renderList(){
                const visible = filteredItems();
                if (countEl) countEl.textContent = String(visible.length);

                Array.from(listEl.querySelectorAll('[data-item]')).forEach(li => {
                    const id = Number(li.getAttribute('data-id'));
                    const show = visible.some(v => v.id === id);
                    li.style.display = show ? '' : 'none';
                    if (show) {
                        const item = items.find(v => v.id === id);
                        if (item) ensureListSlaChips(li, item);
                    }
                });
            }

            function renderDetail(item){
                if (!item) {
                    detailKey.textContent = '—';
                    detailTitle.textContent = 'Seleccione un caso';
                    detailStatus.textContent = '—';
                    detailArea.textContent = 'Área: —';
                    detailAssignee.textContent = 'Asignado: —';
                    detailCrit.textContent = 'Criticidad: —';
                    detailDays.textContent = 'Días: —';
                    detailSla.textContent = 'SLA: —';
                    detailSla.className = 'chip';
                    detailSlaMeta.textContent = '';
                    detailDesc.value = '';
                    detailActivity.innerHTML = '';
                    detailComments.innerHTML = '';
                    return;
                }

                const { minutesOpen, daysOpen, slaMinutes, state } = computeSla(item);

                detailKey.textContent = item.nro;
                detailTitle.textContent = item.asunto;
                detailStatus.textContent = item.estado;
                detailTransition.value = item.estado;
                detailArea.textContent = `Área: ${item.area || '—'}`;
                detailAssignee.textContent = `Asignado: ${item.asignado || '—'}`;

                detailCrit.textContent = `Criticidad: ${item.criticidad || '—'}`;
                detailDays.textContent = (daysOpen === null) ? 'Días: —' : `Días: ${daysOpen}`;
                detailSla.className = `chip ${state === 'bad' ? 'sla-bad' : (state === 'warn' ? 'sla-warn' : 'sla-ok')}`;
                detailSla.textContent = state === 'bad'
                    ? `SLA ${fmtSlaMinutes(slaMinutes)}: Incumplido`
                    : (state === 'warn' ? `SLA ${fmtSlaMinutes(slaMinutes)}: Por vencer` : `SLA ${fmtSlaMinutes(slaMinutes)}: OK`);
                detailSlaMeta.textContent = `Transcurrido: ${fmtSlaMinutes(minutesOpen)} • Apertura: ${item.apertura || '—'}${item.cierre ? ` • Cierre: ${item.cierre}` : ''}`;

                detailDesc.value = `${item.tipo || ''}\n\nCliente: ${item.cliente || ''}\nContacto: ${item.contacto || ''}\nApertura: ${item.apertura || ''}${item.cierre ? `\nCierre: ${item.cierre}` : ''}`;

                detailActivity.innerHTML = '';
                item.activityLog.slice().reverse().forEach(a => {
                    const row = document.createElement('div');
                    row.className = 'muted';
                    row.style.display = 'flex';
                    row.style.justifyContent = 'space-between';
                    row.style.gap = '10px';
                    row.innerHTML = `<span>${a.text}</span><span>${a.at || ''}</span>`;
                    detailActivity.appendChild(row);
                });

                detailComments.innerHTML = '';
                if (item.comments.length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'muted';
                    empty.textContent = 'Sin comentarios.';
                    detailComments.appendChild(empty);
                } else {
                    item.comments.slice().reverse().forEach(c => {
                        const row = document.createElement('div');
                        row.style.border = '1px solid var(--c-border)';
                        row.style.borderRadius = '10px';
                        row.style.padding = '10px';
                        row.innerHTML = `<div style="font-weight:800; font-size:12px; color: var(--c-muted);">${c.at}</div><div style="margin-top:4px;">${c.text}</div>`;
                        detailComments.appendChild(row);
                    });
                }
            }

            function select(id){
                selectedId = id;
                Array.from(listEl.querySelectorAll('[data-item]')).forEach(li => {
                    const isActive = Number(li.getAttribute('data-id')) === Number(id);
                    li.classList.toggle('active', isActive);
                });
                renderDetail(items.find(i => i.id === id) || null);
            }

            function openModal(){
                modal.style.display = 'block';
                modal.setAttribute('aria-hidden', 'false');
            }

            function closeModal(){
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
            }

            listEl.addEventListener('click', function (e) {
                const li = e.target.closest('[data-item]');
                if (!li) return;
                const viewBtn = e.target.closest('[data-view-details]');
                if (viewBtn) {
                    e.preventDefault();
                    e.stopPropagation();
                    const id = Number(li.getAttribute('data-id'));
                    select(id);
                    openModal();
                    return;
                }
                const id = Number(li.getAttribute('data-id'));
                select(id);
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

            detailTransition.addEventListener('change', function () {
                if (!selectedId) return;
                const item = items.find(i => i.id === selectedId);
                if (!item) return;
                const next = String(detailTransition.value);
                if (item.estado === next) return;
                item.estado = next;

                if (next === 'Cerrado') {
                    if (!item.cierre) item.cierre = nowStamp();
                } else {
                    item.cierre = null;
                }

                item.activityLog.push({ at: nowStamp(), text: `Transición a: ${next}` });

                const li = listEl.querySelector(`[data-id="${selectedId}"]`);
                const chip = li?.querySelector('[data-status-chip]');
                if (chip) chip.textContent = next;
                if (li) ensureListSlaChips(li, item);

                renderList();
                renderDetail(item);
            });

            addComment.addEventListener('click', function () {
                if (!selectedId) return;
                const text = String(newComment.value || '').trim();
                if (!text) return;
                const item = items.find(i => i.id === selectedId);
                if (!item) return;
                item.comments.push({ at: nowStamp(), text });
                newComment.value = '';
                renderDetail(item);
            });

            function bindFilter(el){
                el?.addEventListener('input', renderList);
                el?.addEventListener('change', renderList);
            }

            bindFilter(qInput);
            bindFilter(areaSelect);
            statusChecks.forEach(c => bindFilter(c));

            resetBtn?.addEventListener('click', function () {
                if (qInput) qInput.value = '';
                if (areaSelect) areaSelect.value = '';
                statusChecks.forEach(c => c.checked = true);
                renderList();
            });

            function applyIncomingSelection(){
                const params = new URLSearchParams(window.location.search || '');
                const targetNro = String(params.get('nro') || '').trim();
                if (!targetNro) return false;

                if (qInput) qInput.value = targetNro;
                if (areaSelect) areaSelect.value = '';
                statusChecks.forEach(c => c.checked = true);

                renderList();

                const match = items.find(i => String(i.nro || '').trim() === targetNro);
                if (match) {
                    select(match.id);
                    const li = listEl.querySelector(`[data-id="${match.id}"]`);
                    li?.scrollIntoView({ block: 'nearest' });
                    openModal();
                    return true;
                }
                return false;
            }

            renderList();
            if (!applyIncomingSelection()) {
                select(items[0]?.id ?? null);
            }
        })();
    </script>
@endsection
