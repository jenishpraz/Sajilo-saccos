@extends('layouts.admin')
@section('title', 'Loan application '.$application->reference_no)

@section('content')
<style>
.lr-reject{background:#dc2626!important;color:#fff!important}
.lr-reject:hover{background:#b91c1c!important}
</style>
@php
$map = ['pending' => 'badge-gold', 'under_review' => 'badge-blue', 'approved' => 'badge-green', 'rejected' => 'badge-red'];
$d = $application->details;
if (is_string($d)) { $d = json_decode($d, true); }
$d = is_array($d) ? $d : [];
$files = is_array($d['files'] ?? null) ? $d['files'] : [];
if ($application->photo) { $files = ['photo' => $application->photo] + $files; }
$optLabel = function ($f, $v) {
    foreach (($f['options'] ?? []) as $o) {
        if ((string) $v === (string) ($o['k'] ?? '') || (string) $v === (string) ($o['en'] ?? '')) { return $o['label']; }
    }
    return (string) $v;
};
$fmt = function ($f, $v) use ($optLabel) {
    if (is_array($v)) {
        $v = array_values(array_filter($v, fn ($x) => $x !== null && $x !== ''));
        if (! $v) { return null; }
        return implode(', ', array_map(fn ($x) => is_array($x) ? json_encode($x, JSON_UNESCAPED_UNICODE) : $optLabel($f, $x), $v));
    }
    if ($v === null || $v === '') { return null; }
    $t = $f['type'] ?? '';
    if ($t === 'check') { return in_array($v, [1, '1', true, 'on', 'yes', 'true'], true) ? 'Yes, confirmed' : (string) $v; }
    if ($t === 'money' && is_numeric($v)) { return 'NPR '.number_format((float) $v, 2); }
    if ($t === 'radio') { return $optLabel($f, $v); }
    return (string) $v;
};
$known = ['files'];
$blocks = [];
$empty = [];
$formKeys = [];
foreach (\App\Support\LoanForm::sections('en') as $sec) {
    $rows = [];
    $grp = null;
    foreach ($sec['fields'] as $fl) {
        $known[] = $fl['key'];
        $formKeys[] = $fl['key'];
        $g = $fl['group_label'] ?? null;
        $val = null;
        $path = null;
        if (($fl['type'] ?? '') === 'file') { $path = $files[$fl['key']] ?? null; if (! $path) { continue; } }
        else { $val = $fmt($fl, $d[$fl['key']] ?? null); if ($val === null) { continue; } }
        $head = ($g && $g !== $grp) ? $g : null;
        if ($g) { $grp = $g; }
        $rows[] = ['f' => $fl, 'val' => $val, 'path' => $path, 'head' => $head];
    }
    if ($rows) { $blocks[] = ['label' => $sec['label'], 'rows' => $rows]; } else { $empty[] = $sec['label']; }
}
$extraFiles = array_diff_key($files, array_flip($formKeys));
$extra = array_diff_key($d, array_flip($known));
$summary = [
    'Full name' => $application->full_name,
    'Mobile number' => $application->phone,
    'Email' => $application->email,
    'Loan type' => $application->loan_type,
    'Requested amount' => (float) $application->amount > 0 ? 'NPR '.number_format((float) $application->amount, 2) : null,
    'Monthly income' => (float) $application->monthly_income > 0 ? 'NPR '.number_format((float) $application->monthly_income, 2) : null,
    'Repayment period' => $application->repayment_period,
    'Address' => $application->address,
];
$tile = function ($key, $path) use ($application) {
    $ext = strtolower(pathinfo((string) $path, PATHINFO_EXTENSION));
    return ['url' => route('admin.loan-applications.file', [$application, $key]), 'img' => in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true), 'ext' => strtoupper($ext ?: 'file')];
};
@endphp
<div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-3">
    <div class="min-w-0 space-y-6 lg:col-span-2">
        <div class="card p-5 sm:p-6">
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <div><p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Reference</p><p class="text-2xl font-extrabold text-brand-700">{{ $application->reference_no }}</p></div>
                <span class="badge {{ $map[$application->status] ?? 'badge-gray' }}">{{ \App\Models\LoanApplication::STATUSES[$application->status] ?? $application->status }}</span>
            </div>
            <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                @foreach ($summary as $label => $val)
                    @if ($val)<div class="min-w-0"><dt class="text-xs font-bold text-slate-500">{{ $label }}</dt><dd class="mt-0.5 break-words font-semibold">{{ $val }}</dd></div>@endif
                @endforeach
                <div><dt class="text-xs font-bold text-slate-500">Submitted</dt><dd class="mt-0.5 font-semibold">{{ $application->created_at->format('d M Y, H:i') }}</dd></div>
                @if ($application->purpose)<div class="sm:col-span-2"><dt class="text-xs font-bold text-slate-500">Loan purpose</dt><dd class="mt-0.5 whitespace-pre-line">{{ $application->purpose }}</dd></div>@endif
                @if ($application->message)<div class="sm:col-span-2"><dt class="text-xs font-bold text-slate-500">Additional message</dt><dd class="mt-0.5 whitespace-pre-line">{{ $application->message }}</dd></div>@endif
            </dl>
            <p class="mt-5 text-xs text-slate-400">IP address {{ $application->ip_address ?: 'unknown' }}</p>
        </div>

        @foreach ($blocks as $b)
        <div class="card p-5 sm:p-6">
            <h2 class="mb-4 border-b border-slate-100 pb-2 font-extrabold text-brand-700">{{ $b['label'] }}</h2>
            <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                @foreach ($b['rows'] as $r)
                    @if ($r['head'])<div class="sm:col-span-2 mt-2 text-xs font-extrabold tracking-wider text-slate-400 uppercase">{{ $r['head'] }}</div>@endif
                    @if ($r['path'])
                        @php $t = $tile($r['f']['key'], $r['path']); @endphp
                        <div class="min-w-0"><dt class="text-xs font-bold text-slate-500">{{ $r['f']['label'] }}</dt>
                            <dd class="mt-1.5 flex items-center gap-3">
                                @if ($t['img'])<a href="{{ $t['url'] }}" target="_blank" rel="noopener"><img src="{{ $t['url'] }}" alt="{{ $r['f']['label'] }}" class="h-20 w-20 rounded-lg border border-slate-200 object-cover"></a>@else<span class="badge badge-blue">{{ $t['ext'] }}</span>@endif
                                <span class="flex flex-col gap-1 text-sm font-bold"><a class="text-brand-700 hover:underline" href="{{ $t['url'] }}" target="_blank" rel="noopener">View</a><a class="text-brand-700 hover:underline" href="{{ $t['url'] }}?dl=1">Download</a></span>
                            </dd></div>
                    @else
                        @php $long = str_contains($r['val'], "\n") || mb_strlen($r['val']) > 60; @endphp
                        <div class="min-w-0 {{ $long ? 'sm:col-span-2' : '' }}"><dt class="text-xs font-bold text-slate-500">{{ $r['f']['label'] }}</dt><dd class="mt-0.5 break-words font-semibold whitespace-pre-line {{ ($r['f']['type'] ?? '') === 'letters' ? 'tracking-widest' : '' }}">{{ $r['val'] }}</dd></div>
                    @endif
                @endforeach
            </dl>
        </div>
        @endforeach

        @if ($extra || $extraFiles)
        <div class="card p-5 sm:p-6">
            <h2 class="mb-4 border-b border-slate-100 pb-2 font-extrabold text-brand-700">Other submitted data</h2>
            <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                @foreach ($extra as $k => $v)
                    <div class="min-w-0"><dt class="text-xs font-bold text-slate-500">{{ $k }}</dt><dd class="mt-0.5 break-words font-semibold whitespace-pre-line">{{ is_array($v) ? json_encode($v, JSON_UNESCAPED_UNICODE) : $v }}</dd></div>
                @endforeach
                @foreach ($extraFiles as $k => $p)
                    @php $t = $tile($k, $p); @endphp
                    <div class="min-w-0"><dt class="text-xs font-bold text-slate-500">{{ $k }}</dt><dd class="mt-0.5 text-sm font-bold"><a class="text-brand-700 hover:underline" href="{{ $t['url'] }}" target="_blank" rel="noopener">View</a> &middot; <a class="text-brand-700 hover:underline" href="{{ $t['url'] }}?dl=1">Download</a></dd></div>
                @endforeach
            </dl>
        </div>
        @endif

        @if ($empty)<p class="px-1 text-xs text-slate-400">Left empty by the applicant: {{ implode(' / ', $empty) }}</p>@endif
    </div>
    <div class="space-y-6">
        <div class="card p-6">
            <h2 class="mb-3 font-extrabold">Decision</h2>
            <div class="grid grid-cols-2 gap-3">
                <form method="POST" action="{{ route('admin.loan-applications.update', $application) }}" onsubmit="return confirm('Approve this application?')">@csrf @method('PUT')<input type="hidden" name="status" value="approved"><button class="btn btn-primary w-full" @disabled($application->status === 'approved')>Approve</button></form>
                <form method="POST" action="{{ route('admin.loan-applications.update', $application) }}" onsubmit="return confirm('Reject this application?')">@csrf @method('PUT')<input type="hidden" name="status" value="rejected"><button class="btn w-full lr-reject" @disabled($application->status === 'rejected')>Reject</button></form>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.loan-applications.update', $application) }}" class="card space-y-4 p-6">
            @csrf @method('PUT')
            <h2 class="font-extrabold">Review</h2>
            <div><label class="label" for="status">Status</label>
                <select id="status" name="status" class="field">@foreach (\App\Models\LoanApplication::STATUSES as $k => $l)<option value="{{ $k }}" @selected(old('status', $application->status) === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label" for="admin_note">Internal note</label><textarea id="admin_note" name="admin_note" rows="5" class="field">{{ old('admin_note', $application->admin_note) }}</textarea></div>
            <button class="btn btn-primary w-full">Save review</button>
            @if ($application->reviewed_at)<p class="text-xs text-slate-400">Last reviewed {{ $application->reviewed_at->diffForHumans() }}</p>@endif
        </form>
        <a href="{{ route('admin.loan-applications.index') }}" class="btn w-full bg-slate-100 text-slate-700 hover:bg-slate-200">&larr; All loan applications</a>
    </div>
</div>
@endsection