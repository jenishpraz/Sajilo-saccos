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