@extends('layouts.site')
@section('title', ui('nav.member'))
@section('description', ui('membership.sub'))
@section('content')
<x-page-hero :title="ui('nav.member')" :subtitle="ui('membership.sub')" />
@php $steps = \App\Support\MembershipForm::steps(); @endphp
<section class="section">
<div class="container-x grid gap-10 lg:grid-cols-3">
<form method="POST" action="{{ route('membership.store') }}" enctype="multipart/form-data" data-msteps data-loading="{{ ui('common.submitting') }}" class="card space-y-6 p-6 shadow-xl lg:col-span-2">
@csrf
<div>
<p data-label class="mb-2 text-sm font-bold text-brand-700"></p>
<div class="h-2 overflow-hidden rounded-full bg-brand-100"><div data-bar class="h-2 rounded-full bg-brand-600 transition-all" style="width:0"></div></div>
</div>
@if ($errors->any())
<div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
<p class="font-bold">{{ ui('common.fix_errors') }}</p>
<ul class="mt-1 list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
</div>
@endif
@foreach ($steps as $key => $step)
<fieldset data-step data-title="{{ $step['title'] }}" class="space-y-5 border-0 p-0">
<legend class="mb-4 text-xl font-extrabold">{{ $step['title'] }}</legend>
<div class="grid gap-5 sm:grid-cols-2">
@foreach ($step['fields'] as $name => $f)
@include('site._mfield', ['name' => $name, 'f' => $f, 'types' => $types])
@endforeach
</div>
@if ($key === 'declaration')
<label class="flex items-start gap-3 text-sm">
<input type="checkbox" name="consent" value="1" required @checked(old('consent')) class="mt-1 h-5 w-5 rounded-md border-slate-300 text-brand-600 focus:ring-brand-600">
<span>{{ ui('membership.consent') }}</span>
</label>
@error('consent')<p class="err">{{ $message }}</p>@enderror
@endif
</fieldset>
@endforeach
<fieldset data-step data-review data-title="{{ ui('membership.review') }}" class="space-y-4 border-0 p-0"><legend class="mb-2 text-xl font-extrabold">{{ ui('membership.review') }}</legend><p class="text-sm text-slate-600">{{ ui('membership.review_help') }}</p><div data-review-body class="space-y-5"></div></fieldset>
<div class="absolute -left-[9999px]" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
<div class="flex items-center justify-between gap-3">
<button type="button" data-prev class="btn btn-outline hidden px-6 py-3">{{ ui('membership.prev') }}</button>
<button type="button" data-next class="btn btn-primary ml-auto hidden px-8 py-3">{{ ui('membership.next') }}</button>
<button type="submit" data-submit class="btn btn-primary ml-auto px-8 py-3">{{ ui('membership.submit') }}<x-icon name="arrow-right" class="h-4 w-4" /></button>
</div>
</form>
<aside class="space-y-6">
<div class="card p-6">
<h2 class="mb-4 text-lg font-extrabold">{{ ui('membership.how') }}</h2>
<ol class="space-y-4 text-sm">
@foreach (['step1', 'step2', 'step3'] as $i => $s)
<li class="flex gap-3"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-700 text-xs font-extrabold text-white ring-4 ring-brand-100">{{ num($i + 1) }}</span><span>{{ ui('membership.'.$s) }}</span></li>
@endforeach
</ol>
</div>
<p class="flex gap-2 rounded-2xl bg-amber-50 p-4 text-xs text-amber-900"><x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />{{ ui('membership.not_account') }}</p>
<a href="{{ route('downloads') }}" class="btn btn-outline w-full"><x-icon name="download" class="h-4 w-4" />{{ ui('membership.download_form') }}</a>
</aside>
</div>
</section>
@push('scripts')
<script>
(function () {
  var form = document.querySelector('[data-msteps]'); if (!form) return;
  var steps = [].slice.call(form.querySelectorAll('[data-step]')), i = 0;
  var bar = form.querySelector('[data-bar]'), label = form.querySelector('[data-label]');
  var prev = form.querySelector('[data-prev]'), next = form.querySelector('[data-next]'), sub = form.querySelector('[data-submit]');
  function show(n) {
    i = n;
    steps.forEach(function (s, k) { s.classList.toggle('hidden', k !== n); });
    prev.classList.toggle('hidden', n === 0);
    next.classList.toggle('hidden', n === steps.length - 1);
    sub.classList.toggle('hidden', n !== steps.length - 1);
    bar.style.width = ((n + 1) / steps.length * 100) + '%';
    label.textContent = (n + 1) + ' / ' + steps.length + ' - ' + steps[n].getAttribute('data-title');
    if (steps[n].hasAttribute('data-review')) buildReview();
    form.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
  function buildReview() {
    var out = '';
    steps.forEach(function (s) {
      if (s.hasAttribute('data-review')) return;
      var rows = '';
      [].slice.call(s.querySelectorAll('.grid > div')).forEach(function (box) {
        var lab = box.querySelector('label.label, p.label'); var val = [];
        [].slice.call(box.querySelectorAll('input,select,textarea')).forEach(function (el) {
          if (el.type === 'file') { if (el.files.length) val.push(el.files[0].name); }
          else if (el.type === 'radio' || el.type === 'checkbox') { if (el.checked) val.push(el.parentNode.textContent.trim()); }
          else if (el.tagName === 'SELECT') { if (el.value) val.push(el.options[el.selectedIndex].text); }
          else if (el.value.trim()) val.push(el.value.trim());
        });
        if (lab && val.length) rows += '<div><dt class="text-xs font-bold text-slate-500"></dt><dd class="font-semibold whitespace-pre-line"></dd></div>'.replace('</dt>', lab.textContent.replace(/\*/g, '').trim().replace(/</g, '&lt;') + '</dt>').replace('</dd>', val.join(', ').replace(/</g, '&lt;') + '</dd>');
      });
      if (rows) out += '<div><h3 class="mb-2 text-sm font-extrabold tracking-wide text-brand-700 uppercase">' + s.getAttribute('data-title') + '</h3><dl class="grid gap-3 sm:grid-cols-2">' + rows + '</dl></div>';
    });
    form.querySelector('[data-review-body]').innerHTML = out;
  }
  next.addEventListener('click', function () {
    var els = [].slice.call(steps[i].querySelectorAll('input,select,textarea'));
    for (var k = 0; k < els.length; k++) { if (!els[k].checkValidity()) { els[k].reportValidity(); return; } }
    show(i + 1);
  });
  prev.addEventListener('click', function () { show(i - 1); });
  form.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.tagName === 'INPUT' && i < steps.length - 1) { e.preventDefault(); next.click(); }
  });
  var bad = steps.findIndex(function (s) { return s.querySelector('.err'); });
  show(bad >= 0 ? bad : 0);
})();
</script>
@endpush
@endsection
