<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LoanApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = LoanApplication::latest();

        if (($term = trim((string) $request->input('q'))) !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(fn ($w) => $w->where('full_name', 'like', $like)
                ->orWhere('reference_no', 'like', $like)
                ->orWhere('phone', 'like', $like)
                ->orWhere('email', 'like', $like)
                ->orWhere('loan_type', 'like', $like));
        }
        if (array_key_exists((string) $request->input('status'), LoanApplication::STATUSES)) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return view('admin.loan-applications.index', [
            'applications' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function show(LoanApplication $loanApplication)
    {
        return view('admin.loan-applications.show', ['application' => $loanApplication]);
    }

    public function update(Request $request, LoanApplication $loanApplication)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(LoanApplication::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $payload = ['status' => $data['status']];
        if ($request->has('admin_note')) {
            $payload['admin_note'] = $data['admin_note'] ?? null;
        }
        if ($request->has('admin_note') || $data['status'] !== $loanApplication->status) {
            $payload['reviewed_at'] = now();
        }
        $loanApplication->update($payload);

        return redirect()->route('admin.loan-applications.show', $loanApplication)
            ->with('success', 'Application updated.');
    }
}