@extends('layouts.site')
@section('title', 'Apply for a Loan')

@section('content')
<x-page-hero title="Apply for a Loan" subtitle="Take the next step towards achieving your financial goals. Complete the form below to apply for a loan." :crumbs="[['Our Services', null]]" />

<style>
.la{--g:#1b5e35;--gold:#e0a526;--line:#e2e8f0}
.la-wrap{max-width:860px;margin:0 auto}
.la-card{background:#fff;border:1px solid var(--line);border-top:5px solid var(--g);border-radius:20px;box-shadow:0 14px 40px rgba(15,61,35,.09);padding:32px}
.la-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px 20px}
.la-full{grid-column:1/-1}
.la label{display:block;font-weight:700;font-size:14px;margin-bottom:6px;color:#0f3d23}
.la label i{color:#b91c1c;font-style:normal}
.la input,.la select,.la textarea{width:100%;border:1px solid #cbd5e1;border-radius:12px;padding:12px 14px;font-size:16px;background:#fff;color:#0f172a;transition:border-color .15s,box-shadow .15s}
.la input:focus,.la select:focus,.la textarea:focus{outline:0;border-color:var(--g);box-shadow:0 0 0 3px rgba(27,94,53,.18)}
.la .bad{border-color:#dc2626}
.la small.err{display:block;color:#b91c1c;margin-top:5px;font-size:13px}
.la-amt{position:relative}
.la-amt span{position:absolute;left:14px;top:50%;transform:translateY(-50%);font-weight:700;color:#475569;font-size:14px}
.la-amt input{padding-left:52px}
.la-alert{background:#fef2f2;border:1px solid #fecaca;color:#991b1b;border-radius:12px;padding:12px 14px;margin-bottom:18px;font-weight:600}
.la-actions{display:flex;flex-wrap:wrap;gap:12px;align-items:center;justify-content:space-between;margin-top:26px}
.la-back{display:inline-flex;align-items:center;justify-content:center;min-height:46px;padding:0 20px;border-radius:999px;border:1px solid var(--g);color:var(--g);font-weight:700;background:#fff;transition:background .2s}
.la-back:hover{background:#e8f5ec}
.la-submit{display:inline-flex;align-items:center;justify-content:center;min-height:50px;padding:0 36px;border-radius:999px;border:0;background:var(--g);color:#fff;font-weight:800;font-size:16px;cursor:pointer;box-shadow:0 8px 18px rgba(27,94,53,.28);transition:background .2s,transform .2s}
.la-submit:hover{background:#0f3d23;transform:translateY(-1px)}
.la-submit:disabled{opacity:.6;cursor:wait;transform:none}
.la-note{margin-top:14px;color:#64748b;font-size:13px}
.la-ok{text-align:center}
.la-ok svg{width:64px;height:64px;margin:0 auto 14px;display:block}
.la-ref{display:inline-block;margin:12px 0 4px;padding:8px 18px;border-radius:999px;background:#fef6e0;border:1px solid var(--gold);font-weight:800;color:#6b4a00;letter-spacing:.5px}
@media (max-width:767px){.la-grid{grid-template-columns:minmax(0,1fr)}.la-card{padding:20px}.la-actions{flex-direction:column-reverse;align-items:stretch}.la-submit,.la-back{width:100%}}
</style>

<section class="section la">
<div class="container-x"><div class="la-wrap">
<form id="la-form" method="POST" action="{{ route('loan.store') }}" class="la-card">
    @csrf
    <input type="hidden" name="form_token" value="{{ $token }}">
    @if ($errors->any())
        <div class="la-alert" role="alert">{{ $errors->first('form') ?: 'Please correct the highlighted fields and submit again.' }}</div>
    @endif
    <div class="la-grid">
        <div>
            <label for="full_name">Full Name <i>*</i></label>
            <input id="full_name" name="full_name" type="text" value="{{ old('full_name') }}" required maxlength="190" autocomplete="name" placeholder="Your full name" @class(['bad' => $errors->has('full_name')])>
            @error('full_name')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="phone">Mobile Number <i>*</i></label>
            <input id="phone" name="phone" type="tel" inputmode="tel" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" placeholder="98XXXXXXXX" @class(['bad' => $errors->has('phone')])>
            @error('phone')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="email">Email Address <i>*</i></label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" placeholder="name@example.com" @class(['bad' => $errors->has('email')])>
            @error('email')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="address">Permanent Address <i>*</i></label>
            <input id="address" name="address" type="text" value="{{ old('address') }}" required maxlength="255" autocomplete="street-address" placeholder="Municipality, ward, district" @class(['bad' => $errors->has('address')])>
            @error('address')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="loan_type">Loan Type <i>*</i></label>
            <select id="loan_type" name="loan_type" required @class(['bad' => $errors->has('loan_type')])>
                <option value="">Select a loan type</option>
                @foreach ($loanTypes as $t)
                    <option value="{{ $t }}" @selected(old('loan_type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
            @error('loan_type')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="amount">Requested Loan Amount (NPR) <i>*</i></label>
            <div class="la-amt"><span>NPR</span>
                <input id="amount" name="amount" type="text" inputmode="decimal" value="{{ old('amount') }}" required maxlength="18" placeholder="e.g. 500000" @class(['bad' => $errors->has('amount')])>
            </div>
            @error('amount')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="monthly_income">Monthly Income (NPR) <i>*</i></label>
            <div class="la-amt"><span>NPR</span>
                <input id="monthly_income" name="monthly_income" type="text" inputmode="decimal" value="{{ old('monthly_income') }}" required maxlength="18" placeholder="e.g. 50000" @class(['bad' => $errors->has('monthly_income')])>
            </div>
            @error('monthly_income')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div>
            <label for="repayment_period">Preferred Repayment Period <i>*</i></label>
            <select id="repayment_period" name="repayment_period" required @class(['bad' => $errors->has('repayment_period')])>
                <option value="">Select a period</option>
                @foreach ($periods as $p)
                    <option value="{{ $p }}" @selected(old('repayment_period') === $p)>{{ $p }}</option>
                @endforeach
            </select>
            @error('repayment_period')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div class="la-full">
            <label for="purpose">Loan Purpose <i>*</i></label>
            <textarea id="purpose" name="purpose" rows="3" required maxlength="1000" placeholder="What will the loan be used for?" @class(['bad' => $errors->has('purpose')])>{{ old('purpose') }}</textarea>
            @error('purpose')<small class="err">{{ $message }}</small>@enderror
        </div>
        <div class="la-full">
            <label for="message">Additional Message</label>
            <textarea id="message" name="message" rows="4" maxlength="2000" placeholder="Anything else you would like us to know (optional)" @class(['bad' => $errors->has('message')])>{{ old('message') }}</textarea>
            @error('message')<small class="err">{{ $message }}</small>@enderror
        </div>
    </div>
    <div class="la-actions">
        <a class="la-back" href="{{ route('home') }}">&larr; Back to Home</a>
        <button id="la-submit" class="la-submit" type="submit">Submit Application</button>
    </div>
    <p class="la-note">Fields marked * are required. Our team will contact you after reviewing your application.</p>
</form>
</div></div>
</section>

<script>
(function () {
    var f = document.getElementById('la-form'), b = document.getElementById('la-submit');
    if (!f || !b) return;
    var label = b.textContent;
    f.addEventListener('submit', function (e) {
        if (b.disabled) { e.preventDefault(); return; }
        b.disabled = true; b.textContent = 'Submitting...';
    });
    window.addEventListener('pageshow', function () { b.disabled = false; b.textContent = label; });
})();
</script>
@endsection
