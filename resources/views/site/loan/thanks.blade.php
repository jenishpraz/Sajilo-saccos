@extends('layouts.site')
@section('title', 'Application Submitted')

@section('content')
<x-page-hero title="Apply for a Loan" subtitle="Take the next step towards achieving your financial goals. Complete the form below to apply for a loan." :crumbs="[['Our Services', null]]" />

<style>
.la{--g:#1b5e35;--gold:#e0a526;--line:#e2e8f0}
.la-wrap{max-width:640px;margin:0 auto}
.la-card{background:#fff;border:1px solid var(--line);border-top:5px solid var(--g);border-radius:20px;box-shadow:0 14px 40px rgba(15,61,35,.09);padding:36px 28px;text-align:center}
.la-card svg{width:64px;height:64px;margin:0 auto 14px;display:block}
.la-card h2{font-size:26px;font-weight:800;color:#0f3d23;margin:0 0 8px}
.la-card p{color:#475569}
.la-ref{display:inline-block;margin:14px 0 6px;padding:8px 18px;border-radius:999px;background:#fef6e0;border:1px solid var(--gold);font-weight:800;color:#6b4a00;letter-spacing:.5px}
.la-back{display:inline-flex;align-items:center;justify-content:center;min-height:48px;margin-top:20px;padding:0 30px;border-radius:999px;background:var(--g);color:#fff;font-weight:800;transition:background .2s}
.la-back:hover{background:#0f3d23}
@media (max-width:767px){.la-card{padding:26px 18px}.la-back{width:100%}}
</style>

<section class="section la">
<div class="container-x"><div class="la-wrap">
<div class="la-card" role="status">
    <svg viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="30" fill="#e8f5ec" stroke="#1b5e35" stroke-width="3"/><path d="M19 33l9 9 17-19" fill="none" stroke="#1b5e35" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></svg>
    <h2>Application submitted</h2>
    <p>Thank you. Your loan application has been received and saved. Our team will review it and contact you.</p>
    <div class="la-ref">Reference: {{ $ref }}</div>
    <p style="font-size:13px">Please keep this reference number for any follow-up.</p>
    <a class="la-back" href="{{ route('home') }}">&larr; Back to Home</a>
</div>
</div></div>
</section>
@endsection