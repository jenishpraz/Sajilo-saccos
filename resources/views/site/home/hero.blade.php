@php $siteName = setting_t('site_name', 'Sajilo Bachat'); $slides = collect($banners)->flatMap(function ($b) { $imgs = array_values(array_filter(array_merge([$b->image], (array) $b->extra_images))); if (! $imgs) { return [$b]; } return collect($imgs)->map(function ($path) use ($b) { $c = clone $b; $c->image = $path; return $c; }); })->values(); @endphp
<section data-hero class="relative isolate overflow-hidden rounded-b-[2rem] bg-brand-900 text-white sm:rounded-b-[3rem]" aria-roledescription="carousel" aria-label="{{ ui('home.banners') }}">
    <div class="relative min-h-[26rem] sm:min-h-[32rem] lg:min-h-[42rem]">
        @forelse ($slides as $i => $b)
            <div data-slide class="hero-slide absolute inset-0 {{ $i === 0 ? 'is-active' : '' }}">
                @if ($b->image)<img src="{{ public_url($b->image) }}" alt="" class="absolute inset-0 h-full w-full object-cover" @if($i > 0) loading="lazy" @endif decoding="async">@endif
                <div class="absolute inset-0 hero-shade"></div>
                <div class="container-x relative flex h-full min-h-[26rem] items-center pb-28 pt-16 sm:min-h-[32rem] lg:min-h-[42rem]">
                    <div class="hero-copy max-w-2xl">
                        <p class="eyebrow !bg-white/15 !text-white ring-1 ring-white/25 backdrop-blur">{{ $siteName }}</p>
                        @php $hT = trim((string) $b->tr('title')); $hP = mb_strrpos($hT, ' '); @endphp
                        <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight !text-white sm:text-5xl lg:text-6xl">@if ($hP !== false){{ mb_substr($hT, 0, $hP) }} <span class="text-gold-400">{{ mb_substr($hT, $hP + 1) }}</span>@else{{ $hT }}@endif</h1>
                        @if ($b->tr('subtitle'))<p class="mt-4 max-w-xl text-base text-brand-50 sm:text-lg">{{ $b->tr('subtitle') }}</p>@endif
                        <div class="mt-8 flex flex-wrap gap-3">
                            @if ($b->tr('button_text') && $b->button_url)<a href="{{ safe_url($b->button_url) }}" class="btn btn-accent px-6 py-3">{{ $b->tr('button_text') }}</a>@endif
                            @if ($b->tr('button2_text') && $b->button2_url)<a href="{{ safe_url($b->button2_url) }}" class="btn btn-ghost-light px-6 py-3 {{ str_contains((string) $b->button2_url, 'apply-for-loan') ? 'loan-cta' : '' }}">{{ $b->tr('button2_text') }}</a>@endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            {{-- Default hero shown until banners are added in Admin → Homepage Banners --}}
            <div data-slide class="hero-slide is-active absolute inset-0">
                <div class="absolute inset-0 bg-[radial-gradient(circle_at_80%_25%,rgba(242,184,75,.25),transparent_40%),linear-gradient(120deg,#0a2616,#1f7a43)]"></div>
                <div class="absolute -right-24 top-10 hidden h-[28rem] w-[28rem] rounded-full border-[48px] border-white/5 lg:block"></div>
                <div class="container-x relative flex min-h-[26rem] items-center pb-28 pt-16 sm:min-h-[32rem] lg:min-h-[42rem]">
                    <div class="hero-copy max-w-2xl">
                        <p class="eyebrow !bg-white/15 !text-white ring-1 ring-white/25 backdrop-blur">{{ $siteName }}</p>
                        @php $hT = trim((string) setting_t('tagline', ui('home.default_title'))); $hP = mb_strrpos($hT, ' '); @endphp
                        <h1 class="mt-3 text-3xl font-extrabold leading-tight tracking-tight !text-white sm:text-5xl lg:text-6xl">@if ($hP !== false){{ mb_substr($hT, 0, $hP) }} <span class="text-gold-400">{{ mb_substr($hT, $hP + 1) }}</span>@else{{ $hT }}@endif</h1>
                        <p class="mt-4 max-w-xl text-base text-brand-50 sm:text-lg">{{ ui('home.default_subtitle') }}</p>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <a href="{{ route('membership.create') }}" class="btn btn-accent px-6 py-3">{{ ui('nav.member') }}</a>
                            <a href="{{ route('loan.apply') }}" class="btn btn-ghost-light loan-cta px-6 py-3">{{ app()->getLocale() === 'ne' ? "\u{090B}\u{0923}\u{0915}\u{094B} \u{0932}\u{093E}\u{0917}\u{093F} \u{0906}\u{0935}\u{0947}\u{0926}\u{0928} \u{0926}\u{093F}\u{0928}\u{0941}\u{0939}\u{094B}\u{0938}\u{094D}" : 'Apply for a Loan' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if ($slides->count() > 1)
        <button type="button" data-prev class="absolute left-3 top-1/2 hidden -translate-y-1/2 rounded-full bg-white/15 p-2 hover:bg-white/30 sm:block" aria-label="{{ ui('common.previous') }}"><x-icon name="chevron-left" class="h-6 w-6" /></button>
        <button type="button" data-next class="absolute right-3 top-1/2 hidden -translate-y-1/2 rounded-full bg-white/15 p-2 hover:bg-white/30 sm:block" aria-label="{{ ui('common.next') }}"><x-icon name="chevron-right" class="h-6 w-6" /></button>
        <div class="absolute bottom-24 left-0 right-0 flex justify-center gap-2 sm:bottom-28">
            @foreach ($slides as $i => $b)
                <button type="button" data-dot aria-label="{{ $i + 1 }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" class="h-2.5 w-2.5 rounded-full bg-white/50 transition aria-[current=true]:w-7 aria-[current=true]:bg-gold-400"></button>
            @endforeach
        </div>
    @endif
</section>

<style>
.btn.loan-cta{gap:8px;font-weight:700;letter-spacing:.2px;background:#fff!important;color:#0f3d23!important;border:1.5px solid #fff!important;box-shadow:0 6px 16px rgba(0,0,0,.18);transition:transform .25s ease,box-shadow .25s ease}
.btn.loan-cta::after{content:"\2192";display:inline-block;color:#0f3d23;transition:transform .25s ease}
.btn.loan-cta:hover,.btn.loan-cta:focus-visible{background:#fff!important;color:#0f3d23!important;border-color:#fff!important;transform:translateY(-2px);box-shadow:0 12px 26px rgba(0,0,0,.26)}
.btn.loan-cta:hover::after,.btn.loan-cta:focus-visible::after{transform:translateX(5px)}
.btn.loan-cta:active{transform:translateY(0) scale(.97);box-shadow:0 3px 8px rgba(0,0,0,.2);transition-duration:.08s}
.btn.loan-cta:focus-visible{outline:2px solid #e0a526;outline-offset:3px}
@media (max-width:480px){.btn.loan-cta{padding-left:1.1rem;padding-right:1.1rem;font-size:15px}}
@media (prefers-reduced-motion:reduce){.btn.loan-cta,.btn.loan-cta::after{transition:none}}
</style>