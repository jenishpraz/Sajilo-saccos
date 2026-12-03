@extends('layouts.site')
@section('title', 'Compare Reports')

@section('content')
<x-page-hero title="Compare Reports" :crumbs="[['News Board', null]]" />

<style>
.cr{--g:#1b5e35;--gold:#e0a526;--line:#e2e8f0}
.cr-card{background:#fff;border:1px solid var(--line);border-radius:18px;box-shadow:0 8px 24px rgba(15,61,35,.07);min-width:0}
.cr-pick{display:grid;grid-template-columns:minmax(0,1fr) auto minmax(0,1fr);gap:14px;align-items:center}
.cr-sel{padding:18px;border-top:4px solid var(--g);transition:box-shadow .2s}
.cr-sel:last-child{border-top-color:var(--gold)}
.cr-sel:hover{box-shadow:0 12px 30px rgba(15,61,35,.14)}
.cr-sel label{display:block;font-weight:800;margin-bottom:8px;color:#0f3d23}
.cr select{width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:11px;background:#fff}
.cr-btn{display:inline-flex;align-items:center;justify-content:center;gap:6px;min-height:40px;padding:8px 14px;border-radius:999px;border:1px solid var(--g);background:#fff;color:var(--g);font-weight:700;font-size:14px;cursor:pointer;transition:.2s}
.cr-btn:hover{background:#e8f5ec}
.cr-btn.primary{background:var(--g);color:#fff;padding:12px 34px;font-size:16px}
.cr-btn.primary:hover{background:#0f3d23}
.cr-btn:disabled{opacity:.45;cursor:not-allowed}
.cr-actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;margin:20px 0}
.cr-msg{text-align:center;color:#b91c1c;font-weight:600;min-height:22px}
.cr-empty{padding:48px 20px;text-align:center;color:#64748b;border-style:dashed}
.cr-view{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.cr [hidden]{display:none!important}
.cr-pane{display:flex;flex-direction:column;overflow:hidden}
.cr-pane:fullscreen{border-radius:0;height:100%}
.cr-head{padding:14px 16px;background:#0f3d23;color:#fff}
.cr-head b{display:inline-block;background:var(--gold);color:#1f2937;border-radius:999px;padding:2px 10px;font-size:12px}
.cr-head h3{font-weight:800;margin:6px 0 0;overflow-wrap:anywhere}
.cr-head small{opacity:.8}
.cr-tools{display:flex;flex-wrap:wrap;gap:6px;align-items:center;padding:10px;border-bottom:1px solid var(--line)}
.cr-tools .cr-btn{min-width:40px;padding:6px 12px}
.cr-stage{height:70vh;overflow:auto;background:#eef2f1;padding:10px}
.cr-pane:fullscreen .cr-stage{flex:1;height:auto}
.cr-stage canvas{display:block;margin:0 auto;box-shadow:0 4px 16px rgba(0,0,0,.15)}
.cr-state{text-align:center;padding:40px 12px;color:#475569}
.cr-spin{width:34px;height:34px;margin:0 auto 10px;border:4px solid #cfe5d6;border-top-color:var(--g);border-radius:50%;animation:crspin .8s linear infinite}
@keyframes crspin{to{transform:rotate(360deg)}}
@media (max-width:1023px){.cr-view{gap:10px}.cr-stage{height:60vh}}
@media (max-width:767px){.cr-pick,.cr-view{grid-template-columns:minmax(0,1fr)}.cr-swap{justify-self:center}}
</style>

<section class="section cr">
<div class="container-x">
    <div style="text-align:center;margin-bottom:24px">
        <h2 style="font-size:28px;font-weight:800;color:#0f3d23">Compare Reports</h2>
        <p style="color:#64748b">Choose an earlier report and a newer one, then read them together.</p>
    </div>

    @if ($reports->count() < 2)
        <div class="cr-card cr-empty">At least two published reports are needed for a comparison.</div>
    @else
    <form id="cr-form">
        <div class="cr-pick">
            @foreach (['previous' => 'Previous Report', 'latest' => 'Latest Report'] as $key => $label)
                <div class="cr-card cr-sel">
                    <label for="cr-{{ $key }}">{{ $label }}</label>
                    <select id="cr-{{ $key }}" name="{{ $key }}">
                        <option value="">Select a report</option>
                        @foreach ($reports as $r)
                            <option value="{{ $r['id'] }}">{{ $r['title'] }} ({{ $r['date'] }}){{ $r['url'] ? '' : ' - no PDF' }}</option>
                        @endforeach
                    </select>
                </div>
                @if ($key === 'previous')
                    <button type="button" class="cr-btn cr-swap" id="cr-swap" aria-label="Swap reports">&#8646; Swap</button>
                @endif
            @endforeach
        </div>
        <div class="cr-actions">
            <button class="cr-btn primary" type="submit">Compare Reports</button>
            <button class="cr-btn" type="button" id="cr-reset" hidden>Reset Comparison</button>
        </div>
        <p class="cr-msg" id="cr-msg" role="alert"></p>
    </form>

    <div class="cr-card cr-empty" id="cr-empty">Your two reports will appear here side by side.</div>

    <div class="cr-view" id="cr-view" hidden>
        @foreach (['previous' => 'Previous', 'latest' => 'Latest'] as $key => $label)
            <article class="cr-card cr-pane" data-pane="{{ $key }}">
                <header class="cr-head"><b>{{ $label }}</b><h3 data-title></h3><small data-date></small></header>
                <div class="cr-tools">
                    <button type="button" class="cr-btn" data-act="prev" aria-label="Previous page">&#8249;</button>
                    <span data-page>-</span>
                    <button type="button" class="cr-btn" data-act="next" aria-label="Next page">&#8250;</button>
                    <button type="button" class="cr-btn" data-act="out" aria-label="Zoom out">&minus;</button>
                    <button type="button" class="cr-btn" data-act="in" aria-label="Zoom in">+</button>
                    <button type="button" class="cr-btn" data-act="full">Fullscreen</button>
                    <a class="cr-btn" data-open target="_blank" rel="noopener">Open</a>
                    <a class="cr-btn" data-download download>Download</a>
                </div>
                <div class="cr-stage" tabindex="0"><div class="cr-state" data-state></div><canvas hidden></canvas></div>
            </article>
        @endforeach
    </div>
    @endif
</div>
</section>

@if ($reports->count() >= 2)
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
(function () {
    const reports = @json($reports->keyBy('id'));
    const $ = id => document.getElementById(id);
    const prev = $('cr-previous'), latest = $('cr-latest'), msg = $('cr-msg');
    if (window.pdfjsLib) pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

    function makePane(el) {
        const q = s => el.querySelector(s), canvas = q('canvas'), state = q('[data-state]'), stage = q('.cr-stage');
        let doc = null, page = 1, zoom = 1, run = 0, task = null;
        function say(text, loading) {
            state.hidden = false; canvas.hidden = true; state.textContent = '';
            if (loading) { const s = document.createElement('div'); s.className = 'cr-spin'; state.append(s); }
            state.append(text);
        }
        function buttons() {
            el.querySelectorAll('[data-act]').forEach(b => b.disabled = b.dataset.act !== 'full' && !doc);
            if (doc) { q('[data-act=prev]').disabled = page <= 1; q('[data-act=next]').disabled = page >= doc.numPages; }
            q('[data-page]').textContent = doc ? page + ' / ' + doc.numPages : '-';
        }
        async function draw() {
            if (!doc) return;
            const mine = run, current = doc;
            if (task) task.cancel();
            try {
                const p = await current.getPage(page);
                if (mine !== run) return;
                const fit = Math.max(stage.clientWidth - 24, 200) / p.getViewport({ scale: 1 }).width;
                const view = p.getViewport({ scale: fit * zoom }), ratio = Math.min(window.devicePixelRatio || 1, 2);
                if (task) task.cancel();
                canvas.width = view.width * ratio; canvas.height = view.height * ratio;
                canvas.style.width = view.width + 'px'; canvas.style.height = view.height + 'px';
                state.hidden = true; canvas.hidden = false;
                task = p.render({ canvasContext: canvas.getContext('2d'), viewport: view, transform: [ratio, 0, 0, ratio, 0, 0] });
                await task.promise;
            } catch (e) {
                if (e.name !== 'RenderingCancelledException' && mine === run) say('This page could not be shown. Use Open or Download.');
            }
            buttons();
        }
        async function load(r) {
            const mine = ++run; if (task) task.cancel(); if (doc) doc.destroy();
            doc = null; page = 1; zoom = 1; buttons();
            q('[data-title]').textContent = r.title; q('[data-date]').textContent = r.date;
            ['[data-open]', '[data-download]'].forEach(s => { q(s).hidden = !r.url; if (r.url) q(s).href = r.url; });
            if (!r.url) return say('No PDF is attached to this report yet.');
            if (!window.pdfjsLib) return say('The viewer could not load. Use Open or Download.');
            say('Loading PDF...', true);
            try {
                const d = await pdfjsLib.getDocument({ url: r.url, isEvalSupported: false }).promise;
                if (mine !== run) return d.destroy();
                doc = d; buttons(); await draw();
            } catch (e) {
                if (mine === run) say('This PDF could not be loaded. Try Open or Download.');
            }
        }
        el.addEventListener('click', e => {
            const b = e.target.closest('[data-act]'); if (!b) return;
            const a = b.dataset.act;
            if (a === 'full') {
                if (document.fullscreenElement) document.exitFullscreen();
                else if (el.requestFullscreen) el.requestFullscreen();
                else if (q('[data-open]').href) window.open(q('[data-open]').href, '_blank');
                return;
            }
            if (a === 'prev') page--; if (a === 'next') page++;
            if (a === 'in') zoom = Math.min(zoom + .25, 3); if (a === 'out') zoom = Math.max(zoom - .25, .5);
            if (a === 'prev' || a === 'next') stage.scrollTop = 0;
            buttons(); draw();
        });
        let width = 0;
        if (window.ResizeObserver) new ResizeObserver(() => { if (stage.clientWidth !== width) { width = stage.clientWidth; draw(); } }).observe(stage);
        return { load };
    }

    const panes = {};
    document.querySelectorAll('[data-pane]').forEach(el => panes[el.dataset.pane] = makePane(el));

    function lock() {
        [...prev.options].forEach(o => o.disabled = o.value !== '' && o.value === latest.value);
        [...latest.options].forEach(o => o.disabled = o.value !== '' && o.value === prev.value);
    }
    function compare(scroll) {
        const a = reports[prev.value], b = reports[latest.value];
        if (!a || !b || prev.value === latest.value) { msg.textContent = 'Please choose two different reports.'; return; }
        msg.textContent = '';
        $('cr-empty').hidden = true; $('cr-view').hidden = false; $('cr-reset').hidden = false;
        history.replaceState(null, '', '?previous=' + a.id + '&latest=' + b.id);
        panes.previous.load(a); panes.latest.load(b);
        if (scroll) $('cr-view').scrollIntoView({ behavior: 'smooth' });
    }
    $('cr-form').addEventListener('submit', e => { e.preventDefault(); compare(true); });
    [prev, latest].forEach(s => s.addEventListener('change', lock));
    $('cr-swap').addEventListener('click', () => {
        const a = prev.value, b = latest.value;
        [...prev.options, ...latest.options].forEach(o => o.disabled = false);
        prev.value = b; latest.value = a; lock();
        if (!$('cr-view').hidden) compare(false);
    });
    $('cr-reset').addEventListener('click', () => {
        prev.value = latest.value = ''; lock(); msg.textContent = '';
        $('cr-view').hidden = true; $('cr-reset').hidden = true; $('cr-empty').hidden = false;
        history.replaceState(null, '', location.pathname);
    });
    const params = new URLSearchParams(location.search);
    if (reports[params.get('previous')] && reports[params.get('latest')]) {
        prev.value = params.get('previous'); latest.value = params.get('latest'); lock(); compare(false);
    }
})();
</script>
@endif
@endsection