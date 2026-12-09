<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Support\LoanForm;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LoanApplicationController extends Controller
{
    private const MOBILE = '/^(?:\+?977)?9[78]\d{8}$/';

    public function create(Request $request)
    {
        $token = $request->session()->get('loan_form_token') ?: Str::random(40);
        $request->session()->put('loan_form_token', $token);

        return view('site.loan.apply', [
            'token' => $token,
            'sections' => LoanForm::sections(),
        ]);
    }

    public function store(Request $request)
    {
        $token = (string) $request->input('form_token');
        $expected = (string) $request->session()->get('loan_form_token');
        if ($token === '' || $expected === '' || ! hash_equals($expected, $token)) {
            $last = $request->session()->get('loan_last_ref');

            return back()->withInput()->withErrors(['form' => $last
                ? ui('loan.msg.already_submitted', ['ref' => $last])
                : ui('loan.msg.expired')]);
        }

        $fields = LoanForm::all();

        // Clean up values before validating.
        $clean = [];
        foreach ($fields as $f) {
            if (! $request->has($f['key']) || $f['type'] === 'file') {
                continue;
            }
            $v = $request->input($f['key']);
            if (! is_string($v)) {
                continue;
            }
            if ($f['type'] === 'money') {
                $v = preg_replace('/[,\s]/', '', $v);
            } elseif ($f['type'] === 'letters') {
                $v = strtoupper(trim(preg_replace('/\s+/', ' ', $v)));
            } elseif ($f['key'] === 'mobile1' || $f['key'] === 'mobile2') {
                $v = preg_replace('/[\s-]/', '', $v);
            }
            $clean[$f['key']] = $v;
        }
        $request->merge($clean);

        $rules = LoanForm::rules();
        $rules['amount'] = ['required', 'numeric', 'min:1', 'max:99999999999'];
        $rules['mobile1'] = ['required', 'regex:'.self::MOBILE];
        $rules['mobile2'] = ['nullable', 'regex:'.self::MOBILE];
        $np = app()->getLocale() === 'ne' ? "\u{0915}\u{0943}\u{092A}\u{092F}\u{093E} \u{0928}\u{0947}\u{092A}\u{093E}\u{0932}\u{0940}\u{092E}\u{093E} (\u{0926}\u{0947}\u{0935}\u{0928}\u{093E}\u{0917}\u{0930}\u{0940}) \u{092E}\u{093E}\u{0924}\u{094D}\u{0930} \u{0932}\u{0947}\u{0916}\u{094D}\u{0928}\u{0941}\u{0939}\u{094B}\u{0938}\u{094D}\u{0964}" : 'Please type in Nepali (Devanagari) only.';
        $en = app()->getLocale() === 'ne' ? "\u{0915}\u{0943}\u{092A}\u{092F}\u{093E} \u{0905}\u{0902}\u{0917}\u{094D}\u{0930}\u{0947}\u{091C}\u{0940}\u{092E}\u{093E} \u{092E}\u{093E}\u{0924}\u{094D}\u{0930} \u{0932}\u{0947}\u{0916}\u{094D}\u{0928}\u{0941}\u{0939}\u{094B}\u{0938}\u{094D}\u{0964}" : 'Please type in English letters only.';
        foreach (['name_np' => '/^[\x{0900}-\x{097F}\x{200C}\x{200D}\s.,()\-\/]+$/u', 'name_en' => '/^[A-Za-z\s.\'\-]+$/'] as $k => $re) {
            if (isset($rules[$k])) { $rules[$k] = array_merge(is_array($rules[$k]) ? $rules[$k] : explode('|', $rules[$k]), ['regex:'.$re]); }
        }

        // Field names and messages follow the language the visitor is using.
        $attributes = [];
        $messages = [
            'name_np.regex' => $np, 'name_en.regex' => $en,
            'required' => ui('loan.msg.required'),
            'accepted' => ui('loan.msg.accepted'),
            'regex' => ui('loan.msg.regex'),
            'string' => ui('loan.msg.string'),
            'email' => ui('loan.msg.email'),
            'numeric' => ui('loan.msg.numeric'),
            'min' => ui('loan.msg.min'),
            'max' => ui('loan.msg.max'),
            'date' => ui('loan.msg.date'),
            'array' => ui('loan.msg.array'),
            'in' => ui('loan.msg.in'),
            'file' => ui('loan.msg.file'),
            'uploaded' => ui('loan.msg.uploaded'),
            'mobile1.regex' => ui('loan.msg.mobile'),
            'mobile2.regex' => ui('loan.msg.mobile'),
            'name_en.regex' => ui('loan.msg.name_en_regex'),
        ];
        foreach ($fields as $f) {
            $attributes[$f['key']] = mb_strtolower($f['label']);
            if ($f['type'] === 'file') {
                $types = strtoupper(str_replace(',', ', ', $f['mimes'] ?? 'jpg,jpeg,png'));
                $messages[$f['key'].'.max'] = ui('loan.msg.file_max');
                $messages[$f['key'].'.mimes'] = ui('loan.msg.file_type', ['types' => $types]);
            }
        }

        $data = $request->validate($rules, $messages, $attributes);

        $recent = LoanApplication::where('phone', $data['mobile1'])
            ->where('amount', $data['amount'])
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();
        if ($recent) {
            return back()->withInput()->withErrors(['form' => ui('loan.msg.duplicate_recent')]);
        }

        do {
            $ref = 'LN-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (LoanApplication::where('reference_no', $ref)->exists());

        // Everything except files goes into the details JSON. Keys and option
        // values are language independent (English values are stored).
        $details = [];
        foreach ($fields as $f) {
            if ($f['type'] === 'file') {
                continue;
            }
            $v = $data[$f['key']] ?? null;
            if ($f['type'] === 'check') {
                $v = $v ? true : null;
            }
            if ($v === null || $v === '' || $v === []) {
                continue;
            }
            $details[$f['key']] = $v;
        }

        // Files are stored on the private disk with random names.
        $dir = 'loan-applications/'.$ref;
        $stored = [];
        try {
            foreach ($fields as $f) {
                if ($f['type'] === 'file' && $request->hasFile($f['key'])) {
                    $stored[$f['key']] = $request->file($f['key'])->store($dir, 'local');
                }
            }
            $photo = $stored['photo'] ?? null;
            unset($stored['photo']);
            if ($stored) {
                $details['files'] = $stored;
            }

            LoanApplication::create([
                'reference_no' => $ref,
                'submission_token' => hash('sha256', $token),
                'full_name' => $data['name_en'],
                'phone' => $data['mobile1'],
                'email' => $data['email'] ?? null,
                'address' => trim(($data['perm_municipality'] ?? '').'-'.($data['perm_ward'] ?? '').', '.($data['perm_district'] ?? ''), ' ,-'),
                'amount' => $data['amount'],
                'details' => $details,
                'photo' => $photo,
                'status' => 'pending',
                'ip_address' => $request->ip(),
            ]);
        } catch (UniqueConstraintViolationException $e) {
            Storage::disk('local')->deleteDirectory($dir);

            return back()->withInput()->withErrors(['form' => ui('loan.msg.already_generic')]);
        } catch (\Throwable $e) {
            Storage::disk('local')->deleteDirectory($dir);
            report($e);

            return back()->withInput()->withErrors(['form' => ui('loan.msg.save_failed')]);
        }

        $request->session()->forget('loan_form_token');
        $request->session()->put('loan_last_ref', $ref);

        return redirect()->route('loan.thanks')->with('loan_ref', $ref);
    }

    public function thanks(Request $request)
    {
        $ref = $request->session()->get('loan_ref') ?: $request->session()->get('loan_last_ref');

        return $ref ? view('site.loan.thanks', ['ref' => $ref]) : redirect()->route('loan.apply');
    }
}
