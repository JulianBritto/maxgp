@extends('layouts.maxgp')

@section('title', 'Alertas · ' . config('app.name'))
@section('topbar', 'Alertas')

@section('content')
    <div class="page">
        <div class="col" style="width:100%; overflow: visible;">
            <div class="col-head">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:14px; width:100%; min-width:0;">
                    <div style="display:flex; align-items:center; gap:14px; min-width:0; flex-wrap:wrap;">
                        <div style="font-weight:900;">Alertas SLA</div>
                        <div style="display:flex; align-items:center; gap:8px;">
                            <div style="font-size:12px; color: var(--c-muted); font-weight:800;">Fecha consulta</div>
                            <span class="chip" id="consultaAt">—</span>
                        </div>
                    </div>

                    <div style="display:flex; align-items:center; gap:10px; flex:0 0 auto;">
                        <button class="btn" type="button" id="btnActualizar">Actualizar</button>
                    </div>
                </div>
            </div>

            <div class="col-body">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; align-items:start;">
                    <div class="panel" style="overflow:hidden;">
                        <div class="toolbar">
                            <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                                <div style="font-weight:900;">Por vencer</div>
                                <span class="chip" id="countWarn">0</span>
                            </div>
                            <span class="chip sla-warn">Cerca de incumplir</span>
                        </div>
                        <div id="listWarn" style="padding:12px;"></div>
                    </div>

                    <div class="panel" style="overflow:hidden;">
                        <div class="toolbar">
                            <div style="display:flex; align-items:center; gap:10px; min-width:0;">
                                <div style="font-weight:900;">Incumplidos</div>
                                <span class="chip" id="countBad">0</span>
                            </div>
                            <span class="chip sla-bad">SLA vencido</span>
                        </div>
                        <div id="listBad" style="padding:12px;"></div>
                    </div>
                </div>

                <div class="muted" style="font-size:12px; margin-top:10px;">Se actualiza automáticamente cada 5 segundos.</div>
            </div>
        </div>
    </div>

    <div id="alertModal" style="display:none; position:fixed; inset:0; background: var(--c-focus); padding: 18px; overflow:auto;" aria-hidden="true">
        <div class="col" style="max-width: 980px; margin: 30px auto;">
            <div class="col-head">
                <div style="min-width:0;">
                    <div class="key" id="mKey">—</div>
                    <div style="font-weight:900; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" id="mTitle">Detalle de alerta</div>
                </div>
                <div style="display:flex; align-items:center; gap:10px;">
                    <span class="chip" id="mState">—</span>
                    <button type="button" class="icon-btn" id="mClose" aria-label="Cerrar">✕</button>
                </div>
            </div>
            <div class="col-body">
                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom: 12px;">
                    <span class="chip" id="mArea">Área: —</span>
                    <span class="chip" id="mCrit">Criticidad: —</span>
                    <span class="chip" id="mElapsed">Transcurrido: —</span>
                    <span class="chip" id="mSla">SLA: —</span>
                    <span class="chip" id="mRatio">Consumo: —</span>
                    <span class="chip" id="mOverdue" style="display:none;">Vencido: —</span>
                </div>

                <div class="field">
                    <label>¿Por qué se generó la alerta?</label>
                    <textarea readonly id="mReason" style="min-height: 110px;"></textarea>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap;">
                    <div class="muted" style="font-size:12px;">Este tablero muestra solo casos abiertos.</div>
                    <a class="btn primary" id="mLink" href="/casos" style="text-decoration:none;">Ver detalle</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const consultaAt = document.getElementById('consultaAt');
            const btn = document.getElementById('btnActualizar');
            const countWarn = document.getElementById('countWarn');
            const countBad = document.getElementById('countBad');
            const listWarn = document.getElementById('listWarn');
            const listBad = document.getElementById('listBad');

            const modal = document.getElementById('alertModal');
            const mClose = document.getElementById('mClose');
            const mKey = document.getElementById('mKey');
            const mTitle = document.getElementById('mTitle');
            const mState = document.getElementById('mState');
            const mArea = document.getElementById('mArea');
            const mCrit = document.getElementById('mCrit');
            const mElapsed = document.getElementById('mElapsed');
            const mSla = document.getElementById('mSla');
            const mRatio = document.getElementById('mRatio');
            const mOverdue = document.getElementById('mOverdue');
            const mReason = document.getElementById('mReason');
            const mLink = document.getElementById('mLink');

            if (!consultaAt || !btn || !countWarn || !countBad || !listWarn || !listBad || !modal || !mClose || !mKey || !mTitle || !mState || !mArea || !mCrit || !mElapsed || !mSla || !mRatio || !mOverdue || !mReason || !mLink) return;

            let lastData = { porVencer: [], incumplidos: [], totals: { porVencer: 0, incumplidos: 0 } };

            function openModal(alert) {
                modal.style.display = 'block';
                modal.setAttribute('aria-hidden', 'false');

                mKey.textContent = alert.nro || '—';
                mTitle.textContent = (alert.state === 'bad') ? 'Alerta: SLA incumplido' : 'Alerta: SLA por vencer';

                mState.className = `chip ${alert.state === 'bad' ? 'sla-bad' : 'sla-warn'}`;
                mState.textContent = alert.state === 'bad' ? 'Incumplido' : 'Por vencer';

                mArea.textContent = `Área: ${alert.area || '—'}`;
                mCrit.textContent = `Criticidad: ${alert.criticidad || '—'}`;
                mElapsed.textContent = `Transcurrido: ${alert.elapsed || '—'}`;
                mSla.textContent = `SLA: ${alert.slaText || '—'}`;
                mRatio.textContent = `Consumo: ${alert.ratio != null ? (String(alert.ratio) + '%') : '—'}`;

                if (alert.state === 'bad') {
                    mOverdue.style.display = 'inline-flex';
                    mOverdue.className = 'chip sla-bad';
                    mOverdue.textContent = `Vencido: ${alert.overdue || '—'} (${alert.overdueDays || 0} días)`;
                } else {
                    mOverdue.style.display = 'none';
                }

                mReason.value = alert.reason || '';
                const nro = String(alert.nro || '').trim();
                mLink.href = nro ? (`/casos?nro=${encodeURIComponent(nro)}`) : '/casos';
            }

            function closeModal() {
                modal.style.display = 'none';
                modal.setAttribute('aria-hidden', 'true');
            }

            function card(alert) {
                const wrap = document.createElement('div');
                wrap.style.border = '1px solid var(--c-border)';
                wrap.style.borderRadius = '10px';
                wrap.style.padding = '12px';
                wrap.style.marginBottom = '10px';
                wrap.style.background = '#fff';

                const top = document.createElement('div');
                top.style.display = 'flex';
                top.style.alignItems = 'center';
                top.style.justifyContent = 'space-between';
                top.style.gap = '10px';

                const left = document.createElement('div');
                left.style.minWidth = '0';

                const key = document.createElement('div');
                key.className = 'key';
                key.textContent = alert.nro || '—';

                const meta = document.createElement('div');
                meta.className = 'meta';
                meta.style.marginTop = '6px';
                meta.innerHTML = `
                    <span class="chip">${alert.area || '—'}</span>
                    <span class="chip">${alert.criticidad || '—'}</span>
                    <span class="chip">${alert.elapsed || '—'}</span>
                    <span class="chip ${alert.state === 'bad' ? 'sla-bad' : 'sla-warn'}">${alert.state === 'bad' ? 'Incumplido' : 'Por vencer'}</span>
                `;

                left.appendChild(key);
                left.appendChild(meta);

                const btn = document.createElement('button');
                btn.className = 'btn';
                btn.type = 'button';
                btn.textContent = 'Ver detalle';
                btn.addEventListener('click', function () {
                    openModal(alert);
                });

                top.appendChild(left);
                top.appendChild(btn);

                const why = document.createElement('div');
                why.className = 'muted';
                why.style.fontSize = '12px';
                why.style.marginTop = '8px';
                why.textContent = alert.reason || '';

                wrap.appendChild(top);
                wrap.appendChild(why);
                return wrap;
            }

            function render() {
                countWarn.textContent = String(lastData?.totals?.porVencer ?? 0);
                countBad.textContent = String(lastData?.totals?.incumplidos ?? 0);
                consultaAt.textContent = String(lastData?.consultaAt ?? '—');

                listWarn.innerHTML = '';
                listBad.innerHTML = '';

                (lastData.porVencer || []).forEach(a => listWarn.appendChild(card(a)));
                (lastData.incumplidos || []).forEach(a => listBad.appendChild(card(a)));

                if ((lastData.porVencer || []).length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'muted';
                    empty.textContent = 'Sin alertas por vencer.';
                    listWarn.appendChild(empty);
                }
                if ((lastData.incumplidos || []).length === 0) {
                    const empty = document.createElement('div');
                    empty.className = 'muted';
                    empty.textContent = 'Sin alertas incumplidas.';
                    listBad.appendChild(empty);
                }
            }

            async function refresh() {
                const res = await fetch(`/alertas/data?t=${Date.now()}`, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) throw new Error('No se pudo cargar alertas');
                lastData = await res.json();
                render();
            }

            btn.addEventListener('click', function () {
                refresh().catch(() => {});
            });

            mClose.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeModal();
            });

            refresh().catch(() => {});
            setInterval(function () {
                refresh().catch(() => {});
            }, 5000);
        })();
    </script>
@endsection
