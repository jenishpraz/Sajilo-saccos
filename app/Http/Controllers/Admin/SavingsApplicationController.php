<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SavingsApplication;
use App\Models\SavingsFormField;
use App\Models\SavingsFormSection;
use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SavingsApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = SavingsApplication::latest();

        if (($term = trim((string) $request->input('q'))) !== '') {
            $like = '%'.addcslashes($term, '%_\\').'%';
            $query->where(fn ($w) => $w->where('full_name', 'like', $like)
                ->orWhere('reference_no', 'like', $like)
                ->orWhere('phone', 'like', $like));
        }
        if (array_key_exists((string) $request->input('status'), SavingsApplication::STATUSES)) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->date('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->date('to'));
        }

        return view('admin.savings-applications.index', [
            'applications' => $query->paginate(15)->withQueryString(),
        ]);
    }

    public function show(SavingsApplication $savingsApplication)
    {
        if (empty($savingsApplication->read_at)) { $savingsApplication->forceFill(['read_at' => now()])->saveQuietly(); }
        return view('admin.savings-applications.show', [
            'application' => $savingsApplication,
            'sections' => SavingsFormSection::orderBy('sort_order')->orderBy('id')->get(),
            'fields' => SavingsFormField::orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function update(Request $request, SavingsApplication $savingsApplication)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(SavingsApplication::STATUSES))],
            'admin_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $payload = ['status' => $data['status']];
        if ($request->has('admin_note')) {
            $payload['admin_note'] = $data['admin_note'] ?? null;
        }
        if ($request->has('admin_note') || $data['status'] !== $savingsApplication->status) {
            $payload['reviewed_at'] = now();
        }
        $savingsApplication->update($payload);

        return redirect()->back()->with('success', 'Application updated.');
    }

    public function file(SavingsApplication $savingsApplication, string $key)
    {
        abort_unless(preg_match('/^[A-Za-z0-9_]+$/', $key), 404);
        $path = data_get($savingsApplication->details, $key);
        abort_unless(is_string($path) && $path !== '', 404);
        $absolute = MediaService::absolutePath($path);
        abort_unless(is_file($absolute), 404);

        return response()->file($absolute);
    }

    public function destroy(SavingsApplication $savingsApplication)
    {
        $fileKeys = SavingsFormField::where('type', 'file')->pluck('key');
        foreach ($fileKeys as $key) {
            $path = data_get($savingsApplication->details, $key);
            if (is_string($path) && $path !== '') {
                MediaService::delete($path);
            }
        }
        $savingsApplication->delete();

        return redirect()->route('admin.savings-applications.index')->with('success', 'Application deleted.');
    }
}