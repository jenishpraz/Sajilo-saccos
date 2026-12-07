@extends('layouts.admin')
@section('title', 'Savings applications')

@section('content')
<style>
.lt-filter{display:grid;grid-template-columns:minmax(0,2fr) repeat(3,minmax(0,1fr)) auto;gap:12px;align-items:center}
.lt-wrap{overflow-x:auto}
.lt{width:100%;border-collapse:collapse;min-width:820px}
.lt th{text-align:left;font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:#64748b;padding:14px 16px;border-bottom:1px solid #e2e8f0;white-space:nowrap}
.lt td{padding:14px 16px;border-bottom:1px solid #f1f5f9;vertical-align:middle;font-size:14px}
.lt tr:last-child td{border-bottom:0}
.lt-ref{font-weight:800;color:#1b5e35;white-space:nowrap}
.lt-actions{display:flex;flex-wrap:wrap;gap:6px;align-items:center}
.lt-actions form{margin:0}
.lt-act{display:inline-flex;align-items:center;min-height:32px;padding:0 12px;border-radius:10px;border:0;font-weight:700;font-size:13px;cursor:pointer;background:#eef2f6;color:#334155;transition:filter .15s}
.lt-act:hover{filter:brightness(.95)}
.lt-act.ok{background:#dcfce7;color:#166534}
.lt-act.no{background:#fee2e2;color:#991b1b}
@media (max-width:900px){.lt-filter{grid-template-columns:minmax(0,1fr) minmax(0,1fr)}.lt-filter input[type=search]{grid-column:1/-1}}
</style>
@php $map = ['pending' => 'badge-gold', 'under_review' => 'badge-blue', 'approved' => 'badge-green', 'rejected' => 'badge-red']; @endphp

<form method="GET" action="{{ route('admin.savings-applications.index') }}" class="card mb-6 p-4 lt-filter">
    <input type="search" name="q" value="{{ request('q') }}" class="field" placeholder="Name, reference, phone...">
    <select name="status" class="field">
        <option value="">All statuses</option>
        @foreach (\App\Models\SavingsApplication::STATUSES as $k => $l)
            <option value="{{ $k }}" @selected(request('status') === $k)>{{ $l }}</option>
        @endforeach
    </select>
    <input type="date" name="from" value="{{ request('from') }}" class="field" aria-label="From date">
    <input type="date" name="to" value="{{ request('to') }}" class="field" aria-label="To date">
    <button class="btn btn-primary">Filter</button>
</form>

<div class="card lt-wrap">
    <table class="lt">
        <thead>
            <tr><th>Reference</th><th>Applicant</th><th>Phone</th><th>Status</th><th>Submitted</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @forelse ($applications as $a)
            <tr>
                <td class="lt-ref">{{ $a->reference_no }}</td>
                <td><strong>{{ $a->full_name ?: '-' }}</strong></td>
                <td>{{ $a->phone ?: '-' }}</td>
                <td><span class="badge {{ $map[$a->status] ?? 'badge-gray' }}">{{ \App\Models\SavingsApplication::STATUSES[$a->status] ?? $a->status }}</span></td>
                <td style="white-space:nowrap">{{ $a->created_at->format('d M Y, H:i') }}</td>
                <td>
                    <div class="lt-actions">
                        <a class="lt-act" href="{{ route('admin.savings-applications.show', $a) }}">View</a>
                        @if ($a->status !== 'approved')
                            <form method="POST" action="{{ route('admin.savings-applications.update', $a) }}" onsubmit="return confirm('Approve this application?')">@csrf @method('PUT')<input type="hidden" name="status" value="approved"><button class="lt-act ok">Approve</button></form>
                        @endif
                        @if ($a->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.savings-applications.update', $a) }}" onsubmit="return confirm('Reject this application?')">@csrf @method('PUT')<input type="hidden" name="status" value="rejected"><button class="lt-act no">Reject</button></form>
                        @endif
                        <form method="POST" action="{{ route('admin.savings-applications.destroy', $a) }}" onsubmit="return confirm('Delete this application permanently?')">@csrf @method('DELETE')<button class="lt-act no">Delete</button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" style="text-align:center;padding:40px;color:#64748b">No savings applications yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $applications->links() }}</div>
@endsection