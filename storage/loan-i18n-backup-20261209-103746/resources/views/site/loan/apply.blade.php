@extends('layouts.site')
@section('title', 'Apply for a Loan')

@section('content')
<x-page-hero title="Apply for a Loan" subtitle="Take the next step towards achieving your financial goals. Complete the form below to apply for a loan." :crumbs="[['Our Services', null]]" />

<style>
.la{--g:#1b5e35;--gold:#e0a526;--line:#e2e8f0}
.la-wrap{max-width:980px;margin:0 auto}
.la-card{background:#fff;border:1px solid var(--line);border-top:5px solid var(--g);border-radius:20px;box-shadow:0 14px 40px rgba(15,61,35,.09);padding:32px}
.la-head{text-align:center;border-bottom:2px solid var(--g);padding-bottom:18px}
.la-reg{text-align:right;font-size:13px;color:#475569;margin:0}
.la-org{font-size:26px;font-weight:800;color:#0f3d23;margin:4px 0 0}
.la-orgen{font-weight:700;margin:0;color:#334155}
.la-addr{margin:2px 0 14px;color:#64748b;font-size:14px}
.la-title{display:inline-block;border:2px solid #0f3d23;border-radius:10px;padding:6px 22px;font-size:22px;font-weight:800;color:#0f3d23;margin:0}
.la-subject{margin:12px 0 0;font-weight:700;text-decoration:underline}
.la-sec{margin-top:26px}
.la-h{display:flex;align-items:baseline;flex-wrap:wrap;gap:8px;font-size:19px;font-weight:800;color:var(--g);border-left:5px solid var(--gold);padding-left:12px;margin-bottom:16px}
.la-h span{font-size:14px;font-weight:600;color:#64748b}
details.la-sec>summary{cursor:pointer;list-style:none}
details.la-sec>summary::-webkit-details-marker{display:none}
details.la-sec>summary::after{content:'+';margin-left:auto;font-size:24px;line-height:1}
details[open].la-sec>summary::after{content:'\2212'}
.la-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px}
.la-full{grid-column:1/-1}
.la-sub{margin:10px 0 0;padding-bottom:6px;border-bottom:1px dashed var(--line);font-size:16px;font-weight:800;color:#0f3d23}
.la-sub span{font-size:13px;font-weight:600;color:#64748b}
.la .la-lab{display:block;font-weight:700;font-size:14px;margin-bottom:6px;color:#0f3d23}
.la .la-lab .en{display:block;font-weight:500;font-size:12px;color:#64748b}
.la .la-lab i{color:#b91c1c;font-style:normal}
.la input,.la select,.la textarea{width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:12px 14px;font-size:16px;background:#fff;color:#0f172a;transition:border-color .15s,box-shadow .15s}
.la input:focus,.la select:focus,.la textarea:focus{outline:0;border-color:var(--g);box-shadow:0 0 0 3px rgba(27,94,53,.18)}
.la .bad{border-color:#dc2626}
.la input[type=file]{padding:10px;background:#f8fafc}
.la input[type=checkbox],.la input[type=radio]{width:18px;height:18px;padding:0;flex:0 0 auto;accent-color:var(--g)}
.la small.err{display:block;color:#b91c1c;margin-top:5px;font-size:13px}
.la small.err:empty{display:none}
.la small.la-hint{display:block;color:#64748b;margin-top:5px;font-size:12px}
.la-amt{position:relative}
.la-amt span{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-weight:700;color:#475569;font-size:14px}
.la-amt input{padding-left:52px}
.la-opts{display:flex;flex-wrap:wrap;gap:10px}
.la label.la-opt{display:inline-flex;align-items:center;gap:8px;margin:0;padding:9px 14px;border:1px solid #cbd5e1;border-radius:999px;font-weight:600;font-size:14px;color:#0f172a;background:#fff;cursor:pointer}
.la label.la-opt:has(input:checked){border-color:var(--g);background:#e8f5ec}
.la label.la-consent{border-radius:14px;align-items:flex-start;width:100%}
.la-boxrow{display:flex;flex-wrap:wrap;gap:4px}
.la .la-box{width:34px;height:40px;padding:0;text-align:center;font-weight:700;font-size:16px;text-transform:uppercase;border-radius:6px}
.la-prev{display:block;max-width:140px;max-height:160px;margin-top:8px;border:1px solid var(--line);border-radius:8px;object-fit:cover}
.la-prev[hidden]{display:none}
.la-alert{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:12px;padding:12px 14px;margin:18px 0;font-weight:600}
.la-actions{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-top:30px}
.la-back{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 20px;border-radius:999px;border:1px solid var(--g);color:var(--g);font-weight:700;background:#fff;transition:background .2s}
.la-back:hover{background:#e8f5ec}
.la-submit{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:0 36px;border-radius:999px;border:0;background:var(--g);color:#fff;font-weight:800;font-size:16px;cursor:pointer;box-shadow:0 8px 18px rgba(27,94,53,.28);transition:background .2s,transform .2s}
.la-submit:hover{background:#0f3d23;transform:translateY(-1px)}
.la-submit:disabled{opacity:.6;cursor:wait;transform:none}
.la-note{margin-top:14px;color:#64748b;font-size:13px}
@media (max-width:767px){.la-grid{grid-template-columns:minmax(0,1fr)}.la-card{padding:20px}.la-actions{flex-direction:column-reverse;align-items:stretch}.la-submit,.la-back{width:100%}.la .la-box{width:28px;height:36px;font-size:15px}.la-org{font-size:21px}.la-title{font-size:18px}}
</style>

@php
    $reg = "\u{926}\u{930}\u{94D}\u{924}\u{93E} \u{928}\u{902}. \u{96B}\u{967}\u{96B}(\u{969}\u{96F}\u{96C})/\u{966}\u{96C}\u{96C}/\u{96C}\u{96D}";
    $org = "\u{938}\u{91C}\u{93F}\u{932}\u{94B} \u{92C}\u{91A}\u{924} \u{924}\u{925}\u{93E} \u{90B}\u{923} \u{938}\u{939}\u{915}\u{93E}\u{930}\u{940} \u{938}\u{902}\u{938}\u{94D}\u{925}\u{93E} \u{932}\u{93F}.";
    $addr = "\u{939}\u{93E}\u{924}\u{94D}\u{924}\u{940}\u{92E}\u{939}\u{93E}\u{901}\u{915}\u{93E}\u{932}, \u{92E}\u{927}\u{94D}\u{92F}\u{92A}\u{941}\u{930} \u{925}\u{93F}\u{92E}\u{93F}-\u{96B}, \u{92D}\u{915}\u{94D}\u{924}\u{92A}\u{941}\u{930}";
    $subj = "\u{935}\u{93F}\u{937}\u{92F} : \u{915}\u{930}\u{94D}\u{91C}\u{93E} \u{930}\u{915}\u{92E} \u{909}\u{92A}\u{932}\u{92C}\u{94D}\u{927} \u{917}\u{930}\u{93E}\u{908} \u{926}\u{93F}\u{928}\u{947} \u{92C}\u{93E}\u{930}\u{947} \u{964}";
    $ph = ['dob' => '2050/01/15', 'g_dob' => '2050/01/15', 'citizenship_date' => '2050/01/15', 'mobile1' => '98XXXXXXXX', 'mobile2' => '98XXXXXXXX', 'email' => 'name@example.com'];
    $fieldErr = fn ($k) => $errors->first($k) ?: $errors->first($k.'.*');
@endphp

<section class="section la">
<div class="container-x"><div class="la-wrap">
<form id="la-form" method="POST" action="{{ route('loan.store') }}" enctype="multipart/form-data" class="la-card">
    @csrf
    <input type="hidden" name="form_token" value="{{ $token }}">

    <div class="la-head">
        <p class="la-reg">{{ $reg }}</p>
        <h2 class="la-org">{{ $org }}</h2>
        <p class="la-orgen">Sajilo Saving and Credit Co-operative Ltd.</p>
        <p class="la-addr">{{ $addr }}</p>
        <div class="la-title">{{ $sections[0]['ne'] }}</div>
        <p class="la-subject">{{ $subj }}</p>
    </div>

    @if ($errors->any())
        <div class="la-alert" role="alert">
            {{ $errors->first('form') ?: 'Please correct the highlighted fields below and submit again. Photo and signature files must be selected again.' }}
        </div>
    @endif

    @foreach ($sections as $sec)
        @php
            $isOpt = ! empty($sec['optional']);
            $open = collect($sec['fields'])->contains(fn ($f) => $errors->has($f['key']) || $errors->has($f['key'].'.*') || filled(old($f['key'])));
            $prevGroup = null;
        @endphp

        @if ($isOpt)
        <details class="la-sec" @if ($open) open @endif>
            <summary class="la-h">{{ $sec['ne'] }} <span>{{ $sec['en'] }}</span></summary>
            <p class="la-note" style="margin:-6px 0 14px">Fill this section only if you are offering personal guarantee or house/land as security for the loan.</p>
        @else
        <div class="la-sec">
            <div class="la-h">{{ $sec['ne'] }} <span>{{ $sec['en'] }}</span></div>
        @endif

        <div class="la-grid">
        @foreach ($sec['fields'] as $f)
            @php
                $k = $f['key']; $t = $f['type']; $req = $f['required']; $err = $fieldErr($k);
                $half = ($f['w'] ?? '') === 'half'; $grp = $f['group'] ?? null;
            @endphp

            @if ($grp && $grp !== $prevGroup)
                <h3 class="la-sub la-full">{{ $grp[0] }} <span>{{ $grp[1] }}</span></h3>
                @php $prevGroup = $grp; @endphp
            @endif

            <div class="la-f {{ $half ? '' : 'la-full' }}">
                @if ($t === 'check')
                @elseif (in_array($t, ['radio', 'checks', 'letters']))
                    <div class="la-lab"><span>{{ $f['ne'] }}</span> <span class="en">{{ $f['en'] }}@if ($req) <i>*</i>@endif</span></div>
                @else
                    <label class="la-lab" for="f_{{ $k }}"><span>{{ $f['ne'] }}</span> <span class="en">{{ $f['en'] }}@if ($req) <i>*</i>@endif</span></label>
                @endif

                @if (in_array($t, ['text', 'tel', 'email', 'date', 'number']))
                    <input id="f_{{ $k }}" name="{{ $k }}" type="{{ $t }}" value="{{ old($k, $k === 'app_date' ? now()->format('Y-m-d') : '') }}"
                        @if ($req) required @endif
                        @if (in_array($t, ['text', 'email'])) maxlength="190" @endif
                        @if ($t === 'tel') maxlength="20" inputmode="tel" @endif
                        @if ($t === 'number') min="0" step="1" inputmode="numeric" @if (isset($f['max'])) max="{{ $f['max'] }}" @endif @endif
                        @if (isset($ph[$k])) placeholder="{{ $ph[$k] }}" @endif
                        @class(['bad' => $err])>

                @elseif ($t === 'money')
                    <div class="la-amt"><span>NPR</span>
                        <input id="f_{{ $k }}" name="{{ $k }}" type="text" inputmode="decimal" maxlength="18" value="{{ old($k) }}" placeholder="e.g. 500000" @if ($req) required @endif @class(['bad' => $err])>
                    </div>

                @elseif ($t === 'letters')
                    @php
                        $n = $f['boxes'] ?? 30;
                        $chars = array_pad(mb_str_split(mb_substr((string) old($k), 0, $n)), $n, '');
                    @endphp
                    <div class="la-boxes" data-letters @if ($req) data-req @endif>
                        <input type="hidden" name="{{ $k }}" value="{{ old($k) }}">
                        <div class="la-boxrow">
                            @foreach ($chars as $i => $c)
                                <input class="la-box @if ($err) bad @endif" type="text" maxlength="30" autocomplete="off" autocapitalize="characters" spellcheck="false" aria-label="{{ $f['en'] }} - letter {{ $i + 1 }}" value="{{ $c }}">
                            @endforeach
                        </div>
                    </div>
                    <small class="la-hint">Write one letter per box (A-Z). Leave a blank box between names.</small>

                @elseif ($t === 'radio')
                    <div class="la-opts" role="radiogroup">
                        @foreach ($f['options'] as $o)
                            <label class="la-opt"><input type="radio" name="{{ $k }}" value="{{ $o['en'] }}" @checked(old($k) === $o['en']) @if ($req) required @endif><span>@if ($o['ne']){{ $o['ne'] }} / @endif{{ $o['en'] }}</span></label>
                        @endforeach
                    </div>

                @elseif ($t === 'checks')
                    <div class="la-opts" data-checks @if ($req) data-req @endif>
                        @foreach ($f['options'] as $o)
                            <label class="la-opt"><input type="checkbox" name="{{ $k }}[]" value="{{ $o['en'] }}" @checked(in_array($o['en'], (array) old($k, []), true))><span>@if ($o['ne']){{ $o['ne'] }} / @endif{{ $o['en'] }}</span></label>
                        @endforeach
                    </div>

                @elseif ($t === 'check')
                    <label class="la-opt la-consent"><input id="f_{{ $k }}" type="checkbox" name="{{ $k }}" value="1" @checked(old($k)) @if ($req) required @endif><span><b>{{ $f['ne'] }}</b><br>{{ $f['en'] }} @if ($req)<i style="color:#b91c1c;font-style:normal">*</i>@endif</span></label>

                @elseif ($t === 'file')
                    <input id="f_{{ $k }}" type="file" name="{{ $k }}" accept="{{ $f['accept'] ?? '.jpg,.jpeg,.png' }}" @if ($req) required @endif @class(['bad' => $err])>
                    <img class="la-prev" alt="" hidden>
                    <small class="la-hint">{{ str_replace(',', ', ', strtoupper($f['mimes'] ?? 'jpg,jpeg,png')) }} - maximum 4 MB</small>
                @endif

                <small class="err" data-err>{{ $err }}</small>
            </div>
        @endforeach
        </div>

        @if ($isOpt)
        </details>
        @else
        </div>
        @endif
    @endforeach

    <div class="la-actions">
        <a class="la-back" href="{{ route('home') }}">&larr; Back to Home</a>
        <button id="la-submit" class="la-submit" type="submit">Submit Application</button>
    </div>
    <p class="la-note">Fields marked * are required. Our team will contact you after reviewing your application.</p>
</form>
</div></div>
</section>

<script>
(function () {
    var f = document.getElementById('la-form'), b = document.getElementById('la-submit');
    if (!f || !b) return;
    var label = b.textContent, MAX = 4 * 1024 * 1024;

    function setErr(wrap, msg) {
        var e = wrap && wrap.querySelector('[data-err]');
        if (e) e.textContent = msg;
    }

    // English name letter boxes
    [].forEach.call(f.querySelectorAll('[data-letters]'), function (w) {
        var hid = w.querySelector('input[type=hidden]');
        var bx = [].slice.call(w.querySelectorAll('.la-box'));
        function sync() {
            hid.value = bx.map(function (x) { return x.value || ' '; }).join('').replace(/\s+$/, '');
        }
        bx.forEach(function (x, i) {
            x.addEventListener('focus', function () { x.select(); });
            x.addEventListener('input', function () {
                var chars = x.value.toUpperCase().replace(/[^A-Z .'\-]/g, '').split('');
                if (!chars.length) { x.value = ''; sync(); return; }
                chars.forEach(function (c, k) { if (bx[i + k]) bx[i + k].value = c; });
                bx[Math.min(i + chars.length, bx.length - 1)].focus();
                sync();
            });
            x.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace' && !x.value && i > 0) { bx[i - 1].value = ''; bx[i - 1].focus(); sync(); e.preventDefault(); }
                else if (e.key === 'ArrowLeft' && i > 0) { bx[i - 1].focus(); e.preventDefault(); }
                else if (e.key === 'ArrowRight' && i < bx.length - 1) { bx[i + 1].focus(); e.preventDefault(); }
            });
        });
        sync();
    });

    // File size check and image preview
    [].forEach.call(f.querySelectorAll('input[type=file]'), function (inp) {
        var wrap = inp.closest('.la-f'), img = wrap.querySelector('.la-prev');
        inp.addEventListener('change', function () {
            setErr(wrap, '');
            if (img) { img.hidden = true; img.removeAttribute('src'); }
            var file = inp.files && inp.files[0];
            if (!file) return;
            if (file.size > MAX) { inp.value = ''; setErr(wrap, 'This file is larger than 4 MB. Please choose a smaller file.'); return; }
            if (img && /^image\//.test(file.type)) { img.src = URL.createObjectURL(file); img.hidden = false; }
        });
    });

    // Clear a field's error when the person edits it
    ['input', 'change'].forEach(function (ev) {
        f.addEventListener(ev, function (e) {
            var w = e.target.closest && e.target.closest('.la-f');
            if (w) { setErr(w, ''); e.target.classList.remove('bad'); }
        });
    });

    f.addEventListener('submit', function (e) {
        if (b.disabled) { e.preventDefault(); return; }
        var first = null;
        function fail(el, msg) {
            var wrap = el.closest('.la-f');
            setErr(wrap, msg);
            if (!first) first = wrap;
        }
        [].forEach.call(f.querySelectorAll('[data-letters][data-req]'), function (w) {
            if (!w.querySelector('input[type=hidden]').value.trim()) fail(w, 'Please write your full name in English, one letter per box.');
        });
        [].forEach.call(f.querySelectorAll('[data-checks][data-req]'), function (w) {
            if (!w.querySelector('input:checked')) fail(w, 'Please choose at least one option.');
        });
        if (first) {
            e.preventDefault();
            first.scrollIntoView({ behavior: 'smooth', block: 'center' });
            var i = first.querySelector('input:not([type=hidden])');
            if (i) i.focus({ preventScroll: true });
            return;
        }
        b.disabled = true; b.textContent = 'Submitting...';
    });
    window.addEventListener('pageshow', function () { b.disabled = false; b.textContent = label; });
})();
</script>
@endsection
