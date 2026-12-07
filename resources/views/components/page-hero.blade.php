@props(['title', 'subtitle' => null, 'crumbs' => []])
@php
    $routeName = request()->route()?->getName() ?? '';
    $bannerMap = ['about' => 'about', 'team' => 'about', 'events.' => 'activities', 'gallery.' => 'gallery', 'calendar' => 'gallery', 'loans.' => 'services', 'loan.' => 'loan_apply', 'savings.' => 'savings_apply', 'saving.' => 'services', 'calc' => 'services', 'notices.' => 'notices', 'reports.' => 'notices', 'people.' => 'hr', 'downloads' => 'downloads', 'branches' => 'branches', 'contact' => 'contact', 'membership' => 'membership'];
    $bannerKey = null;
    foreach ($bannerMap as $prefix => $key) {
        if ($routeName !== '' && str_starts_with($routeName, $prefix)) { $bannerKey = $key; break; }
    }
    $bannerPath = $bannerKey ? setting('banner_'.$bannerKey) : null;
    $bannerUrl = $bannerPath ? public_url($bannerPath) : null;
@endphp
<section class="relative overflow-hidden bg-brand-800 text-white">
    @if ($bannerUrl)
        <img src="{{ $bannerUrl }}" alt="" aria-hidden="true" decoding="async" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:center">
        <div class="absolute inset-0" style="background:linear-gradient(90deg,rgba(15,61,35,.92) 0%,rgba(18,63,38,.78) 50%,rgba(18,63,38,.62) 100%)"></div>
    @else
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_85%_20%,rgba(242,184,75,.22),transparent_45%),linear-gradient(135deg,#123f26,#1f7a43)]"></div>
    @endif
    <div class="pointer-events-none absolute -right-16 -top-16 h-64 w-64 rounded-full border-[28px] border-white/5"></div>
    <div class="container-x relative py-12 sm:py-16" @if ($bannerUrl) style="padding-block:clamp(3.5rem,8vw,6rem);text-shadow:0 2px 12px rgba(0,0,0,.35)" @endif>
        <nav aria-label="Breadcrumb" class="mb-5 inline-block rounded-full bg-white/10 px-4 py-1.5 text-xs text-brand-100 ring-1 ring-white/20 backdrop-blur">
            <ol class="flex flex-wrap items-center gap-1.5">
                <li><a href="{{ route('home') }}" class="hover:text-white">{{ ui('nav.home') }}</a></li>
                @foreach ($crumbs as [$label, $url])
                    <li class="flex items-center gap-1.5"><x-icon name="chevron-right" class="h-3 w-3" />@if ($url)<a href="{{ $url }}" class="hover:text-white">{{ $label }}</a>@else<span>{{ $label }}</span>@endif</li>
                @endforeach
                <li class="flex items-center gap-1.5" aria-current="page"><x-icon name="chevron-right" class="h-3 w-3" /><span class="text-white">{{ $title }}</span></li>
            </ol>
        </nav>
        <h1 class="text-3xl font-extrabold tracking-tight !text-white sm:text-5xl">{{ $title }}</h1>
        @if ($subtitle)<p class="mt-3 max-w-2xl text-brand-100">{{ $subtitle }}</p>@endif
    </div>
</section>