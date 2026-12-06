@extends('layouts.admin')
@section('title', 'Loan application '.$application->reference_no)

@section('content')
<style>
.lr-reject{background:#dc2626!important;color:#fff!important}
.lr-reject:hover{background:#b91c1c!important}
</style>
@php $map = ['pending' => 'badge-gold', 'under_review' => 'badge-blue', 'approved' => 'badge-green', 'rejected' => 'badge-red']; @endphp
<div class="mx-auto grid max-w-6xl gap-6 lg:grid-cols-3">
    <div class="card p-6 lg:col-span-2">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div><p class="text-xs font-bold tracking-wider text-slate-500 uppercase">Reference</p><p class="text-2xl font-extrabold text-brand-700">{{ $application->reference_no }}</p></div>
            <span class="badge {{ $map[$application->status] ?? 'badge-gray' }}">{{ \App\Models\LoanApplication::STATUSES[$application->status] ?? $application->status }}</span>
        </div>
        <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
            @foreach ([
                'Full name' => $application->full_name,
                'Mobile number' => $application->phone,
                'Email' => $application->email,
                'Loan type' => $application->loan_type,
                'Requested amount' => 'NPR '.number_format((float) $application->amount, 2),
                'Monthly income' => 'NPR '.number_format((float) $application->monthly_income, 2),
                'Repayment period' => $application->repayment_period,
                'Submitted' => $application->created_at->format('d M Y, H:i'),
                'Permanent address' => $application->address,
            ] as $label => $val)
                <div><dt class="text-xs font-bold text-slate-500">{{ $label }}</dt><dd class="mt-0.5 font-semibold">{{ $val ?: '-' }}</dd></div>
            @endforeach
            <div class="sm:col-span-2"><dt class="text-xs font-bold text-slate-500">Loan purpose</dt><dd class="mt-0.5 whitespace-pre-line">{{ $application->purpose ?: '-' }}</dd></div>
            <div class="sm:col-span-2"><dt class="text-xs font-bold text-slate-500">Additional message</dt><dd class="mt-0.5 whitespace-pre-line">{{ $application->message ?: '-' }}</dd></div>
        </dl>
        <p class="mt-6 text-xs text-slate-400">IP address {{ $application->ip_address ?: 'unknown' }}</p>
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