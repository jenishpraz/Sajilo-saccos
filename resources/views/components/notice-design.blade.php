@props([
    'title' => '',
    'body' => '',
    'image' => null,
    'noticeLogo' => null,
    'cooperativeName' => null,
    'cooperativeTagline' => null,
    'headerText' => null,
    'signatureName' => null,
    'signatureDesignation' => null,
    'footerText' => null,
    'contactAddress' => null,
    'contactPhone' => null,
    'contactEmail' => null,
    'contactWebsite' => null,
    'preview' => false,
    'titleId' => null,
    'bodyId' => null,
])

@php
    $displayTitle = trim((string) $title);
    $displayBody = trim((string) $body);
    $siteName = trim((string) $cooperativeName) ?: (setting('site_name_ne') ?: setting_t('site_name', 'सजिलो बचत तथा ऋण सहकारी संस्था लि.'));
    $tagline = trim((string) $cooperativeTagline) ?: setting_t('tagline');
    $headerLabel = trim((string) $headerText) ?: 'सूचना';
    $footerCopy = trim((string) $footerText);
    $address = trim((string) $contactAddress) ?: setting_t('address');
    $phone = trim((string) $contactPhone) ?: trim((string) setting('phone', ''));
    $email = trim((string) $contactEmail) ?: trim((string) setting('email', ''));
    $website = trim((string) $contactWebsite);
    $logo = $noticeLogo ? public_url($noticeLogo) : site_logo();
    $designation = trim((string) $signatureDesignation) ?: 'व्यवस्थापक';
@endphp

<article data-notice-template class="relative isolate flex min-h-[18rem] flex-col overflow-hidden border-[7px] border-brand-400 bg-white p-3 text-slate-800 shadow-sm sm:min-h-[20rem] sm:border-[10px] sm:p-5">
    <div aria-hidden="true" class="pointer-events-none absolute inset-[5px] border border-brand-100 sm:inset-[7px]"></div>

    <header class="relative isolate mb-2 overflow-hidden border-b-[3px] border-brand-600 px-3 pb-3 pt-7 sm:px-6 sm:pb-3 sm:pt-8">
        <div aria-hidden="true" class="absolute inset-x-0 top-0 h-3 bg-accent-500"></div>
        <div aria-hidden="true" class="absolute left-0 top-0 h-20 w-3/5 bg-brand-600 [clip-path:polygon(0_0,100%_0,78%_100%,0_100%)]"></div>
        <div aria-hidden="true" class="absolute right-0 top-0 h-3 w-1/4 bg-accent-500"></div>

        <div class="relative flex items-center justify-between gap-3">
            <img data-notice-logo data-default-src="{{ site_logo() }}" src="{{ $logo }}" alt="{{ $siteName }}" class="h-12 w-12 shrink-0 rounded-full bg-white p-1 object-contain sm:h-16 sm:w-16">
            <div class="min-w-0 flex-1 text-center">
                <p data-notice-header-text data-notice-fallback="सूचना" class="mb-1 break-words text-[10px] font-semibold leading-relaxed text-accent-600 sm:text-xs">{{ $headerLabel }}</p>
                <p data-notice-cooperative-name data-notice-fallback="{{ setting('site_name_ne') ?: setting_t('site_name', 'सजिलो बचत तथा ऋण सहकारी संस्था लि.') }}" class="break-words text-base font-extrabold leading-snug text-brand-800 sm:text-xl">{{ $siteName }}</p>
                <p data-notice-tagline data-notice-fallback="{{ setting_t('tagline') }}" @class(['mt-1 break-words text-[10px] font-semibold leading-relaxed text-slate-600 sm:text-xs', 'hidden' => ! $tagline])>{{ $tagline }}</p>
            </div>
        </div>
    </header>

    <main class="relative flex flex-1 flex-col items-center px-2 pb-2 text-center sm:px-5">
        @if ($displayTitle !== '' || $preview)
            <h2 @if ($titleId) id="{{ $titleId }}" @endif data-notice-title class="mb-2 max-w-full break-words text-[clamp(1.05rem,3vw,1.6rem)] font-extrabold leading-snug text-accent-600 sm:mb-3">
                {{ $displayTitle ?: ($preview ? 'सूचना शीर्षक' : '') }}
            </h2>
        @endif

        @if ($displayBody !== '' || $preview)
            <p @if ($bodyId) id="{{ $bodyId }}" @endif data-notice-body class="w-full max-w-3xl whitespace-pre-line break-words text-[clamp(.95rem,2.1vw,1.25rem)] leading-[1.65] text-blue-900">
                {{ $displayBody ?: ($preview ? 'यहाँ सूचना विवरण देखिनेछ।' : '') }}
            </p>
        @endif

        <div data-notice-image-wrap @class(['mt-4 w-full', 'hidden' => ! $image])>
            <img data-notice-image data-default-src="{{ $image }}" @if ($image) src="{{ $image }}" @endif alt="" class="mx-auto max-h-36 max-w-full rounded-lg object-contain sm:max-h-44">
        </div>
    </main>

    <div class="relative mt-auto px-2 pb-2 pt-1 text-right sm:px-5">
        @if ($signatureName || $preview)
            <p data-notice-signature-name class="break-words text-sm font-semibold text-slate-800 sm:text-base">{{ $signatureName ?: ($preview ? 'हस्ताक्षर' : '') }}</p>
        @endif
        <p data-notice-signature-designation class="break-words text-sm font-bold text-slate-900 sm:text-base">{{ $designation }}</p>
    </div>

    <footer class="relative overflow-hidden bg-brand-600 px-4 py-3 text-white sm:px-6">
        <div aria-hidden="true" class="absolute left-0 top-0 h-1.5 w-1/3 bg-accent-500"></div>
        <div class="relative flex flex-col gap-1.5 text-[10px] leading-relaxed sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:text-xs">
            <div class="min-w-0 space-y-1">
                <p data-notice-footer-text data-notice-fallback="" @class(['break-words', 'hidden' => ! $footerCopy])>{{ $footerCopy }}</p>
                <p data-notice-address data-notice-fallback="{{ setting_t('address') }}" @class(['break-words', 'hidden' => ! $address])>{{ $address }}</p>
                <div class="flex flex-wrap gap-x-3 gap-y-1">
                    <span data-notice-phone data-notice-fallback="{{ setting('phone', '') }}" @class(['hidden' => ! $phone])>{{ $phone }}</span>
                    <span data-notice-email data-notice-fallback="{{ setting('email', '') }}" @class(['break-all', 'hidden' => ! $email])>{{ $email }}</span>
                </div>
            </div>
            <p data-notice-website data-notice-fallback="" @class(['shrink-0 break-all font-semibold', 'hidden' => ! $website])>{{ $website }}</p>
        </div>
    </footer>
</article>
