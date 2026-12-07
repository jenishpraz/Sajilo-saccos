@extends('layouts.site')
@section('title', 'Application received')

@section('content')
<x-page-hero title="Application received" subtitle="Thank you for applying to open a savings account." />
<section class="py-12 sm:py-16">
    <div class="container-x mx-auto max-w-2xl">
        <div class="card p-8 text-center">
            <p class="text-sm font-bold uppercase tracking-wider text-slate-500">Your reference number</p>
            <p class="mt-2 text-3xl font-extrabold text-brand-700">{{ $reference }}</p>
            <p class="mt-4 text-slate-600">Please keep this number. The cooperative will review your application and contact you.</p>
            <a href="{{ url('/') }}" class="btn btn-primary mt-6">Back to home</a>
        </div>
    </div>
</section>
@endsection