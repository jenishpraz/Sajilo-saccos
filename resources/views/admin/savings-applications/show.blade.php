@extends('layouts.admin')
@section('title', 'Savings application '.$application->reference_no)

@section('content')
<style>
.lr-reject{background:#dc2626!important;color:#fff!important}
.lr-reject:hover{background:#b91c1c!important}
</style>
@php
    $map = ['pending' => 'badge-gold', 'under_review' => 'badge-blue', 'approved' => 'badge-green', 'rejected' => 'badge-red'];
    $d = (array) $application->details;
    $known = $fields->pluck('key')->all();
    $orphans = array_diff_key($d, array_flip($known));
    $isImage = fn ($p) => is_string($p) && preg_match('/\.(jpe?g|png)$/i', $p);
@endphp
<div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-3">
    <div class="card p-6 lg:col-span-2">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div><p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Reference</p><p class="text-2xl font-extrabold text-brand-700">{{ $application->reference_no }}</p></div>
            <span class="badge {{ $map[$application->status] ?? 'badge-gray' }}">{{ \App\Models\SavingsApplication::STATUSES[$application->status] ?? $application->status }}</span>
        </div>
        <p class="mb-4 text-sm text-slate-500">Submitted {{ $application->created_at->format('d M Y, H:i') }}</p>

        @foreach ($sections as $sec)
            @php $sf = $fields->where('section_key', $sec->key); @endphp
            @if ($sf->isNotEmpty())
                <h3 class="mb-3 mt-6 border-b border-slate-100 pb-2 font-extrabold text-brand-800">{{ $sec->title_en }} @if ($sec->title_ne)<span class="font-semibold text-slate-400">/ {{ $sec->title_ne }}</span>@endif</h3>
                <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                    @foreach ($sf as $f)
                        @php $v = $d[$f->key] ?? null; @endphp
                        <div class="{{ in_array($f->type, ['textarea', 'checks'], true) ? 'sm:col-span-2' : '' }}">
                            <dt class="text-xs font-bold text-slate-500">{{ $f->label_en }} @if ($f->label_ne)<span class="font-medium text-slate-400">/ {{ $f->label_ne }}</span>@endif</dt>
                            <dd class="mt-0.5 whitespace-pre-line font-semibold">
                                @if ($f->type === 'file')
                                    @if ($v)
                                        <a href="{{ route('admin.savings-applications.file', [$application, $f->key]) }}" target="_blank" rel="noopener">
                                            @if ($isImage($v))<img src="{{ route('admin.savings-applications.file', [$application, $f->key]) }}" alt="" class="h-24 rounded-lg border border-slate-200 object-contain">@endif
                                            <span class="text-sm text-brand-700 underline">View file</span>
                                        </a>
                                    @else - @endif
                                @elseif ($f->type === 'check')
                                    {{ $v ? 'Yes' : 'No' }}
                                @elseif (is_array($v))
                                    {{ $v ? implode(', ', $v) : '-' }}
                                @else
                                    {{ $v !== null && $v !== '' ? $v : '-' }}
                                @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        @endforeach

        @if ($orphans)
            <h3 class="mb-3 mt-6 border-b border-slate-100 pb-2 font-extrabold text-brand-800">Other answers</h3>
            <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                @foreach ($orphans as $k => $v)
                    <div><dt class="text-xs font-bold text-slate-500">{{ $k }}</dt><dd class="mt-0.5 font-semibold">{{ is_array($v) ? implode(', ', $v) : (is_bool($v) ? ($v ? 'Yes' : 'No') : $v) }}</dd></div>
                @endforeach
            </dl>
        @endif
        <p class="mt-6 text-xs text-slate-400">IP address {{ $application->ip_address ?: 'unknown' }}</p>
    </div>

    <div class="space-y-6">
        <div class="card p-6">
            <h2 class="mb-3 font-extrabold">Decision</h2>
            <div class="grid grid-cols-2 gap-3">
                <form method="POST" action="{{ route('admin.savings-applications.update', $application) }}" onsubmit="return confirm('Approve this application?')">@csrf @method('PUT')<input type="hidden" name="status" value="approved"><button class="btn btn-primary w-full" @disabled($application->status === 'approved')>Approve</button></form>
                <form method="POST" action="{{ route('admin.savings-applications.update', $application) }}" onsubmit="return confirm('Reject this application?')">@csrf @method('PUT')<input type="hidden" name="status" value="rejected"><button class="btn w-full lr-reject" @disabled($application->status === 'rejected')>Reject</button></form>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.savings-applications.update', $application) }}" class="card space-y-4 p-6">
            @csrf @method('PUT')
            <h2 class="font-extrabold">Review</h2>
            <div><label class="label" for="status">Status</label>
                <select id="status" name="status" class="field">@foreach (\App\Models\SavingsApplication::STATUSES as $k => $l)<option value="{{ $k }}" @selected(old('status', $application->status) === $k)>{{ $l }}</option>@endforeach</select></div>
            <div><label class="label" for="admin_note">Internal note</label><textarea id="admin_note" name="admin_note" rows="5" class="field">{{ old('admin_note', $application->admin_note) }}</textarea></div>
            <button class="btn btn-primary w-full">Save review</button>
            @if ($application->reviewed_at)<p class="text-xs text-slate-400">Last reviewed {{ $application->reviewed_at->diffForHumans() }}</p>@endif
        </form>
        <form method="POST" action="{{ route('admin.savings-applications.destroy', $application) }}" onsubmit="return confirm('Delete this application and its files permanently?')">@csrf @method('DELETE')<button class="btn w-full lr-reject">Delete application</button></form>
        <a href="{{ route('admin.savings-applications.index') }}" class="btn w-full bg-slate-100 text-slate-700 hover:bg-slate-200">&larr; All savings applications</a>
    </div>
</div>
@endsection