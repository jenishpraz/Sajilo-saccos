<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\LoanApplication;
use App\Models\LoanService;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class LoanApplicationController extends Controller
{
    private const PERIODS = ['Up to 6 months', '1 year', '2 years', '3 years', '5 years', 'More than 5 years'];

    public function create(Request $request)
    {
        $token = $request->session()->get('loan_form_token') ?: Str::random(40);
        $request->session()->put('loan_form_token', $token);

        return view('site.loan.apply', [
            'token' => $token,
            'loanTypes' => $this->loanTypes(),
            'periods' => self::PERIODS,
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

        $request->merge([
            'phone' => preg_replace('/[\s-]/', '', (string) $request->input('phone')),
            'amount' => preg_replace('/[,\s]/', '', (string) $request->input('amount')),
            'monthly_income' => preg_replace('/[,\s]/', '', (string) $request->input('monthly_income')),
        ]);

        $data = $request->validate([
            'full_name' => ['required', 'string', 'min:3', 'max:190'],
            'phone' => ['required', 'regex:/^(?:\+?977)?9[78]\d{8}$/'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'address' => ['required', 'string', 'min:3', 'max:255'],
            'loan_type' => ['required', Rule::in($this->loanTypes())],
            'amount' => ['required', 'numeric', 'min:1', 'max:99999999999'],
            'purpose' => ['required', 'string', 'min:3', 'max:1000'],
            'monthly_income' => ['required', 'numeric', 'min:0', 'max:99999999999'],
            'repayment_period' => ['required', Rule::in(self::PERIODS)],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'full_name.required' => 'Please enter your full name.',
            'phone.required' => 'Please enter your mobile number.',
            'phone.regex' => 'Enter a valid Nepali mobile number, for example 98XXXXXXXX.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Enter a valid email address.',
            'address.required' => 'Please enter your permanent address.',
            'loan_type.required' => 'Please choose a loan type.',
            'loan_type.in' => 'Please choose a loan type from the list.',
            'amount.required' => 'Please enter the loan amount you need.',
            'amount.numeric' => 'The loan amount must be a number.',
            'amount.min' => 'The loan amount must be greater than zero.',
            'purpose.required' => 'Please describe the purpose of the loan.',
            'monthly_income.required' => 'Please enter your monthly income.',
            'monthly_income.numeric' => 'Monthly income must be a number.',
            'repayment_period.required' => 'Please choose a repayment period.',
            'repayment_period.in' => 'Please choose a repayment period from the list.',
        ]);

        $recent = LoanApplication::where('phone', $data['phone'])
            ->where('loan_type', $data['loan_type'])
            ->where('amount', $data['amount'])
            ->where('created_at', '>=', now()->subMinutes(10))
            ->exists();
        if ($recent) {
            return back()->withInput()->withErrors(['form' => 'We already received an application with these details a few minutes ago.']);
        }

        do {
            $ref = 'LN-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
        } while (LoanApplication::where('reference_no', $ref)->exists());

        try {
            LoanApplication::create($data + [
                'reference_no' => $ref,
                'submission_token' => hash('sha256', $token),
                'status' => 'pending',
                'ip_address' => $request->ip(),
            ]);
        } catch (UniqueConstraintViolationException $e) {
            return back()->withInput()->withErrors(['form' => 'This application was already submitted. Reload the page to submit a new one.']);
        } catch (\Throwable $e) {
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

    private function loanTypes(): array
    {
        $q = LoanService::query();
        $table = (new LoanService)->getTable();
        if (Schema::hasColumn($table, 'is_active')) {
            $q->where('is_active', true);
        }
        if (Schema::hasColumn($table, 'sort_order')) {
            $q->orderBy('sort_order');
        }
        $names = $q->get()->map(function ($s) {
            $a = $s->getAttributes();

            return $a['name_en'] ?? $a['title_en'] ?? (method_exists($s, 'title') ? $s->title() : null);
        })->filter()->unique()->values()->all();

        return array_merge($names, ['Other']);
    }
}