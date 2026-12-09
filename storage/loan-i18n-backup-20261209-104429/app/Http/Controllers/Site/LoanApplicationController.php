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
                ? 'This application was already submitted (reference '.$last.'). Reload the page to submit a new one.'
                : 'This form has expired. Please check your details and submit again.']);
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

        $attributes = [];
        foreach ($fields as $f) {
            $attributes[$f['key']] = strtolower($f['en']);
        }

        $data = $request->validate($rules, [
            'required' => 'Please fill in the :attribute.',
            'accepted' => 'You must confirm the declaration to continue.',
            'regex' => 'Please enter a valid :attribute.',
            'mobile1.regex' => 'Enter a valid Nepali mobile number, for example 98XXXXXXXX.',
            'mobile2.regex' => 'Enter a valid Nepali mobile number, for example 98XXXXXXXX.',
            'email' => 'Enter a valid email address.',
            'numeric' => 'The :attribute must be a number.',
            'name_en.regex' => 'Use English letters only (A-Z).',
            'in' => 'Please choose a valid option for :attribute.',
            'mimes' => 'The :attribute must be a JPG, PNG or PDF file as allowed.',
            'max.file' => 'The :attribute must be smaller than 4 MB.',
            'uploaded' => 'The :attribute could not be uploaded. Please use a file under 4 MB.',
        ], $attributes);

        $recent = LoanApplication::where('phone', $data['mobile1'])
            ->where('amount', $data['amount'])
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();
        if ($recent) {
            return back()->withInput()->withErrors(['form' => 'We already received an application with these details a few minutes ago.']);
        }

        do {
            $ref = 'LN-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (LoanApplication::where('reference_no', $ref)->exists());

        // Everything except files goes into the details JSON.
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

            return back()->withInput()->withErrors(['form' => 'This application was already submitted. Reload the page to submit a new one.']);
        } catch (\Throwable $e) {
            Storage::disk('local')->deleteDirectory($dir);
            report($e);

            return back()->withInput()->withErrors(['form' => 'Sorry, we could not save your application. Please try again in a moment.']);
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