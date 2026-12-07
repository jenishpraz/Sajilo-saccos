@php
    $sc = $content->get('savings_cta');
    $file = $sc->button_file ?? null;
    $href = route('savings.apply');
    $newTab = false;
    $dl = app()->getLocale() === 'ne' ? "\u{921}\u{93e}\u{909}\u{928}\u{932}\u{94b}\u{921} PDF" : 'Download PDF';
@endphp
@if ($sc && $sc->is_active)
<section class="px-4 py-6 sm:py-10">
    <div class="container-x">
        <div class="group relative overflow-hidden rounded-3xl border border-brand-100 bg-gradient-to-r from-brand-50 via-white to-brand-50 px-5 py-6 text-center shadow-md shadow-brand-900/5 transition duration-300 hover:shadow-lg md:flex md:items-center md:rounded-[3rem] md:py-4 md:pl-6 md:pr-8 md:text-left lg:rounded-full">
            <div class="sv-float mx-auto w-44 shrink-0 md:mx-0 md:w-36 lg:w-48">
                    <svg viewBox="0 0 200 120" class="h-auto w-full transition duration-500 group-hover:scale-105" aria-hidden="true"><path d="M20 88C4 70 8 44 34 36c6 24 2 42-14 52z" fill="#3f8f5c"/><path d="M30 100C18 84 24 64 46 58c4 20 0 34-16 42z" fill="#2f6b46"/><path d="M168 96c8-16 22-18 30-12-8 14-18 18-30 12z" fill="#8fc4a0"/><g transform="rotate(-9 100 62)"><rect x="46" y="22" width="112" height="78" rx="8" fill="#cfdcd2"/><rect x="40" y="14" width="112" height="78" rx="8" fill="#f4f6f1" stroke="#b9c9bd" stroke-width="2"/><rect x="40" y="14" width="112" height="9" rx="4" fill="#4f9a6a"/><text x="96" y="48" text-anchor="middle" font-size="15" font-weight="800" fill="#1f5a39">SAVINGS</text><text x="96" y="64" text-anchor="middle" font-size="11" font-weight="700" fill="#1f5a39">ACCOUNT</text><circle cx="96" cy="78" r="8" fill="#fff" stroke="#c9a23a" stroke-width="2"/><circle cx="96" cy="78" r="4" fill="#e9b949"/></g></svg>
            </div>
            <div class="mt-4 md:ml-6 md:mt-0 md:flex-1 md:border-l md:border-brand-700/30 md:pl-6 lg:pl-8">
                <h2 class="text-2xl font-extrabold leading-tight text-brand-900 lg:text-[2rem]">{{ $sc->tr('title') }}</h2>
                @if ($sc->tr('body'))
                    <p class="mt-1 text-sm font-semibold text-slate-700 lg:text-base">{{ $sc->tr('body') }}</p>
                @endif
            </div>
            <div class="mt-5 md:ml-6 md:mt-0 md:shrink-0">
                <a href="{{ $href }}" @if ($newTab) target="_blank" rel="noopener" @endif class="btn btn-primary group/btn rounded-full px-8 py-3.5 text-base shadow-lg shadow-brand-900/25 transition hover:-translate-y-0.5">
                    {{ $sc->tr('button') }}
                    <span class="ml-1 inline-block transition-transform group-hover/btn:translate-x-1">&rarr;</span>
                </a>
                @if ($file)
                    <a href="{{ public_url($file) }}" download class="mt-2 block text-center text-xs font-semibold text-brand-700 hover:underline">{{ $dl }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
@endif
