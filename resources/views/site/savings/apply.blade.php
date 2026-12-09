@extends('layouts.site')
@section('title', $setting?->tr('title') ?: 'Savings Account Application')

@section('content')
<x-page-hero :title="$setting?->tr('title') ?: 'Savings Account Application'" :subtitle="$setting?->tr('body')" />

<section class="py-10 sm:py-14">
    <div class="container-x mx-auto max-w-4xl">
        @if (! $enabled || $sections->isEmpty())
            <div class="card p-8 text-center text-slate-600">The online application is not available right now. Please contact the cooperative.</div>
        @else
        <form id="svForm" method="POST" action="{{ route('savings.store') }}" enctype="multipart/form-data" class="card relative space-y-8 p-5 sm:p-8" data-loading="{{ ui('common.submitting') }}">
            @csrf
        @php $svDl = app()->getLocale() === 'ne' ? "\u{092C}\u{091A}\u{0924} \u{092B}\u{093E}\u{0930}\u{092E} \u{0921}\u{093E}\u{0909}\u{0928}\u{0932}\u{094B}\u{0921}" : 'Download savings form'; @endphp
        <div class="flex justify-center"><a href="{{ route('downloads.forms') }}" class="btn btn-outline"><x-icon name="download" class="h-4 w-4" />{{ $svDl }}</a></div>
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                    <strong>Please correct the highlighted fields.</strong>
                    <ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $e)@if ($loop->index < 5)<li>{{ $e }}</li>@endif @endforeach</ul>
                </div>
            @endif

            @foreach ($sections as $s)
                <fieldset @if ($s->show_if) data-show-if="{{ $s->show_if }}" hidden @endif class="min-w-0 border-0 border-t border-slate-100 p-0 pt-8 first:border-0 first:pt-0">
                    <legend class="mb-1 text-xl font-extrabold text-brand-900">{{ $s->tr('title') }}</legend>
                    @if ($s->tr('description'))
                        <p class="mb-5 whitespace-pre-line text-sm text-slate-600">{{ $s->tr('description') }}</p>
                    @else
                        <div class="mb-5"></div>
                    @endif
                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ($fields[$s->key] as $f)
                            @include('site.savings._field', ['f' => $f])
                        @endforeach
                    </div>
                </fieldset>
            @endforeach

            <div class="absolute -left-[9999px]" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>

            <div class="border-t border-slate-100 pt-6">
                <button type="submit" class="btn btn-primary w-full px-8 py-3.5 text-base sm:w-auto">Submit application</button>
            </div>
        <script>
document.addEventListener('DOMContentLoaded', function () {
    var f = document.querySelector('form'); if (!f) { return; }
    var ne = document.documentElement.lang === 'ne';
    var D = {'\u0966':0,'\u0967':1,'\u0968':2,'\u0969':3,'\u096A':4,'\u096B':5,'\u096C':6,'\u096D':7,'\u096E':8,'\u096F':9};
    function dig(s) { return s.replace(/[\u0966-\u096F]/g, function (c) { return D[c]; }); }
    function okDate(s) { var m = dig(s).match(/^(\d{4})[-\/](\d{1,2})[-\/](\d{1,2})$/); return !!m && m[1] >= 1900 && m[1] <= 2200 && m[2] >= 1 && m[2] <= 12 && m[3] >= 1 && m[3] <= 32; }
    var mNp = ne ? '\u0915\u0943\u092A\u092F\u093E \u0928\u0947\u092A\u093E\u0932\u0940\u092E\u093E (\u0926\u0947\u0935\u0928\u093E\u0917\u0930\u0940) \u092E\u093E\u0924\u094D\u0930 \u0932\u0947\u0916\u094D\u0928\u0941\u0939\u094B\u0938\u094D\u0964' : 'Please type in Nepali (Devanagari) only.';
    var mEn = ne ? '\u0915\u0943\u092A\u092F\u093E \u0905\u0902\u0917\u094D\u0930\u0947\u091C\u0940\u092E\u093E \u092E\u093E\u0924\u094D\u0930 \u0932\u0947\u0916\u094D\u0928\u0941\u0939\u094B\u0938\u094D\u0964' : 'Please type in English letters only.';
    var rules = {
        name_np: [function (s) { return /^[\u0900-\u097F\u200C\u200D\s.,()\-\/]*$/.test(s); }, mNp],
        name_en: [function (s) { return /^[A-Za-z\s.'\-]*$/.test(s); }, mEn],
        mobile: [function (s) { return s === '' || /^(?:\+?977-?)?9[78]\d{8}$/.test(s); }, 'Enter a valid Nepali mobile number, for example 98XXXXXXXX.'],
        app_date: [function (s) { return s === '' || okDate(s); }, 'Enter a valid B.S. date, for example 2050/01/15.'],
        dob: [function (s) { return s === '' || okDate(s); }, 'Enter a valid B.S. date, for example 2050/01/15.'],
        citizenship_no: [function (s) { return /^[0-9\u0900-\u097F\-\/\s]*$/.test(s); }, 'Use digits, - or / only.'],
        minor_age: [function (s) { return /^[0-9\u0966-\u096F\-\/]{0,10}$/.test(s); }, 'Enter a valid age or date using digits.'],
        nominee_age: [function (s) { return /^[0-9\u0966-\u096F\-\/]{0,10}$/.test(s); }, 'Enter a valid age or date using digits.']
    };
    Object.keys(rules).forEach(function (k) {
        var el = f.querySelector('[name="f[' + k + ']"]'); if (!el) { return; }
        var s = document.createElement('small'); s.style.cssText = 'display:block;color:#b91c1c;margin-top:4px';
        el.insertAdjacentElement('afterend', s);
        function run() { var bad = !rules[k][0](el.value.trim()); el.setCustomValidity(bad ? rules[k][1] : ''); s.textContent = bad ? rules[k][1] : ''; }
        el.addEventListener('input', run); el.addEventListener('blur', run);
    });
});
</script>
</form>
        @endif
    </div>
</section>
@endsection

@push('scripts')
<script>
(function () {
    var form = document.getElementById('svForm');
    if (!form) return;
    var conds = [].slice.call(form.querySelectorAll('[data-show-if]'));
    function met(expr) {
        var p = expr.split('='), name = 'f[' + p[0] + ']';
        if (p.length === 1) { var el = form.querySelector('[name="' + name + '"]'); return !!(el && el.checked); }
        var r = form.querySelector('[name="' + name + '"]:checked');
        return !!r && p[1].split('|').indexOf(r.value) > -1;
    }
    function refresh() {
        conds.forEach(function (s) {
            var on = met(s.getAttribute('data-show-if'));
            s.hidden = !on;
            [].forEach.call(s.querySelectorAll('input,select,textarea'), function (el) { el.disabled = !on; });
        });
    }
    form.addEventListener('change', refresh);
    refresh();
    form.addEventListener('submit', function (e) {
        var groups = form.querySelectorAll('[data-req-group]');
        for (var i = 0; i < groups.length; i++) {
            var g = groups[i];
            if (g.closest('[hidden]')) continue;
            if (!g.querySelector('input:checked')) {
                e.preventDefault(); e.stopImmediatePropagation();
                g.classList.add('ring-2', 'ring-red-300');
                g.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }
            g.classList.remove('ring-2', 'ring-red-300');
        }
    }, true);
    var firstErr = form.querySelector('.field-error');
    if (firstErr) firstErr.scrollIntoView({ block: 'center' });
})();
</script>
@endpush