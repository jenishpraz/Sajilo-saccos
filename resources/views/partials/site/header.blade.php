@php
    $link = fn ($routeName, $label, $patterns = null) => ['label' => ui($label), 'url' => route($routeName), 'active' => request()->routeIs($patterns ?? $routeName)];
    $about = [
        ['label' => ui('nav.about'), 'url' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => ui('nav.team'), 'url' => route('team'), 'active' => request()->routeIs('team', 'people.*'), 'children' => [$link('people.board', 'nav.board'), $link('people.employees', 'nav.employees'), $link('people.advisors', 'nav.advisors')]],
    ];
    $activitiesNav = [$link('events.index', 'nav.events', 'events.*')];
    $galleryNav = [
        $link('gallery.photos', 'nav.photos'), $link('gallery.videos', 'nav.videos'), $link('calendar', 'nav.calendar'),
    ];
    $hr = [
        $link('people.board', 'nav.board'), $link('people.employees', 'nav.employees'), $link('people.advisors', 'nav.advisors'),
    ];
    $activities = [
        $link('gallery.photos', 'nav.photos'), $link('gallery.videos', 'nav.videos'),
        $link('events.index', 'nav.events', ['events.*']), $link('calendar', 'nav.calendar'),
    ];
    $notices = [
        ['label' => ui('nav.general_notices'), 'url' => route('notices.index'), 'active' => request()->routeIs('notices.index')],
        ['label' => ui('nav.auction_notices'), 'url' => route('notices.auction'), 'active' => request()->routeIs('notices.auction')],
    ];
    $newsCats = \App\Services\ContentCache::remember('nav.news_categories.'.app()->getLocale(), function () {
        $used = \App\Models\Notice::where('type', \App\Models\Notice::AUCTION)->pluck('category_id')->diff(\App\Models\Notice::where('type', \App\Models\Notice::GENERAL)->pluck('category_id'))->filter()->values();
        return \App\Models\Category::ofType('notice')->whereNotIn('id', $used)->get()->map(fn ($c) => ['id' => $c->id, 'label' => $c->name()])->all();
    }, 600);
    $notices[0]['active'] = request()->routeIs('notices.index') && ! request()->filled('category');
    $newsItems = [];
    foreach ($newsCats as $nc) {
        $newsItems[] = ['label' => $nc['label'], 'url' => route('notices.index', ['category' => $nc['id']]), 'active' => request()->routeIs('notices.index') && (int) request('category') === $nc['id']];
    }
    $notices = $newsItems; /* AUCTION-HIDDEN: was array_merge($newsItems, array_slice($notices, 1)) */
    $servicesActive = request()->routeIs('saving.*', 'loans.*', 'calculators');
    $name = setting_t('site_name', 'Sajilo Bachat');
@endphp
<header data-sticky-header class="sticky top-0 z-50 border-b border-brand-100/70 bg-white/90 shadow-sm shadow-brand-900/5 backdrop-blur-md transition-shadow">
    <div class="container-x flex items-center justify-between gap-3 py-2 min-[1100px]:grid min-[1100px]:grid-cols-[auto_minmax(0,1fr)] min-[1100px]:gap-4">
        <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2" aria-label="{{ $name }}">
            <img src="{{ site_logo() }}" alt="" class="h-10 w-10 shrink-0 object-contain sm:h-12 sm:w-12">
            <span class="min-w-0">
                <span class="block truncate text-xs font-extrabold leading-tight text-brand-800 sm:text-sm xl:max-w-[15rem] xl:whitespace-normal 2xl:max-w-none">{{ $name }}</span>
                @if (setting_t('tagline'))<span class="hidden w-0 min-w-full truncate text-[10px] text-slate-500 sm:block">{{ setting_t('tagline') }}</span>@endif
            </span>
        </a>

        {{-- Desktop navigation --}}
        <nav class="hidden min-w-0 items-center justify-between gap-4 min-[1100px]:flex" aria-label="{{ ui('common.main_menu') }}">
            <div class="flex min-w-0 items-center justify-start gap-1 xl:gap-1.5">
            <a href="{{ route('home') }}" @class(['nav-link', 'active' => request()->routeIs('home')])>{{ ui('nav.home') }}</a>
            

            @foreach ([
                ['nav.about', $about, request()->routeIs('about', 'team', 'people.*')],
                
                ['nav.activities', $activitiesNav, request()->routeIs('events.*')],
            ] as [$label, $children, $active])
                <div class="group relative" data-dropdown>
                    <button type="button" data-dropdown-btn aria-haspopup="true" aria-expanded="false" @class(['nav-link', 'active' => $active])>
                        {{ ui($label) }}<x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 transition group-hover:rotate-180" />
                    </button>
                    <div class="invisible absolute left-0 top-full z-50 w-60 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-[.is-open]:visible group-[.is-open]:translate-y-0 group-[.is-open]:opacity-100">
                        <ul class="{{ collect($children)->contains(fn ($c) => ! empty($c['children'])) ? '' : 'overflow-hidden' }} rounded-2xl border border-brand-100 bg-white p-2 shadow-xl shadow-brand-900/10">
                            @foreach ($children as $c)
                                @if (! empty($c['children']))
                                    <li class="group/sub relative">
                                        <a href="{{ $c['url'] }}" @class(['flex items-center justify-between gap-2 rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => $c['active']])>{{ $c['label'] }}<x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 -rotate-90" /></a>
                                        <div class="invisible absolute -top-2 left-full z-50 w-56 pl-2 opacity-0 transition group-hover/sub:visible group-hover/sub:opacity-100 group-focus-within/sub:visible group-focus-within/sub:opacity-100">
                                            <ul class="rounded-2xl border border-brand-100 bg-white p-2 shadow-xl shadow-brand-900/10">
                                                @foreach ($c['children'] as $cc)
                                                    <li><a href="{{ $cc['url'] }}" @class(['block rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => $cc['active']])>{{ $cc['label'] }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </li>
                                    @continue
                                @endif
                                <li><a href="{{ $c['url'] }}" @class(['block rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'text-brand-700 bg-brand-50' => $c['active'], 'text-slate-700' => ! $c['active']])>{{ $c['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endforeach

            {{-- Services: simple two-item dropdown --}}
            <div class="group relative" data-dropdown>
                <button type="button" data-dropdown-btn aria-haspopup="true" aria-expanded="false" @class(['nav-link', 'active' => $servicesActive])>
                    {{ ui('nav.services') }}<x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 transition group-hover:rotate-180" />
                </button>
                <div class="invisible absolute left-0 top-full z-50 w-56 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-[.is-open]:visible group-[.is-open]:translate-y-0 group-[.is-open]:opacity-100">
                    <ul class="overflow-hidden rounded-2xl border border-brand-100 bg-white py-2 shadow-xl">
                        <li><a href="{{ route('saving.index') }}" @class(['block px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => request()->routeIs('saving.*'), 'text-slate-700' => ! request()->routeIs('saving.*')])>{{ ui('nav.saving') }}</a></li>
                        <li><a href="{{ route('loans.index') }}" @class(['block px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => request()->routeIs('loans.*'), 'text-slate-700' => ! request()->routeIs('loans.*')])>{{ ui('nav.loans') }}</a></li>
                    </ul>
                </div>
            </div>

            {{-- BRANCHES-HIDDEN <a href="{{ route('branches') }}" @class(['nav-link', 'active' => request()->routeIs('branches')])>{{ ui('nav.branches') }}</a> --}}


            <div class="group relative" data-dropdown>
                <button type="button" data-dropdown-btn aria-haspopup="true" aria-expanded="false" @class(['nav-link', 'active' => request()->routeIs('notices.*')])>
                    {{ ui('nav.notices') }}<x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 transition group-hover:rotate-180" />
                </button>
                <div class="invisible absolute right-0 top-full z-50 w-56 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-[.is-open]:visible group-[.is-open]:translate-y-0 group-[.is-open]:opacity-100">
                    <ul class="overflow-hidden rounded-2xl border border-brand-100 bg-white p-2 shadow-xl shadow-brand-900/10">
                        @foreach ($notices as $c)
                            <li><a href="{{ $c['url'] }}" @class(['block rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => $c['active'], 'text-slate-700' => ! $c['active']])>{{ $c['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="group relative" data-dropdown>
                <button type="button" data-dropdown-btn aria-haspopup="true" aria-expanded="false" @class(['nav-link', 'active' => request()->routeIs('downloads*')])>
                    {{ ui('nav.downloads') }}<x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 transition group-hover:rotate-180" />
                </button>
                <div class="invisible absolute right-0 top-full z-50 w-56 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-[.is-open]:visible group-[.is-open]:translate-y-0 group-[.is-open]:opacity-100">
                    <ul class="overflow-hidden rounded-2xl border border-brand-100 bg-white p-2 shadow-xl shadow-brand-900/10">
                        <li><a href="{{ route('downloads.forms') }}" @class(['block rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => request()->routeIs('downloads.forms'), 'text-slate-700' => ! request()->routeIs('downloads.forms')])>{{ app()->getLocale() === 'ne' ? 'आवेदन फारमहरू' : 'Application Forms' }}</a></li>
                        <li><a href="{{ route('downloads.raw') }}" @class(['block rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => request()->routeIs('downloads.raw'), 'text-slate-700' => ! request()->routeIs('downloads.raw')])>{{ app()->getLocale() === 'ne' ? ' सदस्य सूची' : 'Member List' }}</a></li>
                    </ul>
                </div>
            </div>

            <div class="group relative" data-dropdown>
                <button type="button" data-dropdown-btn aria-haspopup="true" aria-expanded="false" @class(['nav-link', 'active' => request()->routeIs('gallery.*', 'calendar')])>
                    {{ ui('nav.gallery') }}<x-icon name="chevron-down" class="h-3.5 w-3.5 shrink-0 transition group-hover:rotate-180" />
                </button>
                <div class="invisible absolute right-0 top-full z-50 w-56 translate-y-1 pt-2 opacity-0 transition group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-[.is-open]:visible group-[.is-open]:translate-y-0 group-[.is-open]:opacity-100">
                    <ul class="overflow-hidden rounded-2xl border border-brand-100 bg-white p-2 shadow-xl shadow-brand-900/10">
                        @foreach ($galleryNav as $c)
                            <li><a href="{{ $c['url'] }}" @class(['block rounded-lg px-4 py-2 text-sm font-medium hover:bg-brand-50 hover:text-brand-700', 'bg-brand-50 text-brand-700' => $c['active'], 'text-slate-700' => ! $c['active']])>{{ $c['label'] }}</a></li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <a href="{{ route('contact') }}" @class(['nav-link', 'active' => request()->routeIs('contact')])>{{ ui('nav.contact') }}</a>
            </div>
            <a href="{{ route('membership.create') }}" class="btn btn-primary whitespace-nowrap rounded-full shadow-md shadow-brand-600/25 hover:-translate-y-0.5">{{ ui('nav.member') }}</a>
        </nav>

        <button type="button" data-mobile-toggle class="rounded-full border border-brand-100 bg-brand-50 p-2.5 text-brand-800 min-[1100px]:hidden" aria-expanded="false" aria-controls="mobile-panel" aria-label="{{ ui('common.menu') }}">
            <x-icon name="menu" class="h-6 w-6" />
        </button>
    </div>

    {{-- Mobile navigation --}}
    <div id="mobile-panel" data-mobile-panel class="hidden max-h-[calc(100vh-5rem)] overflow-y-auto rounded-b-3xl border-t border-brand-100 bg-white shadow-xl shadow-brand-900/10 min-[1100px]:hidden">
        <nav class="container-x py-4" aria-label="{{ ui('common.main_menu') }}">
            <ul class="space-y-1 text-base font-semibold">
                <li><a class="block rounded-xl px-3 py-2.5 hover:bg-brand-50" href="{{ route('home') }}">{{ ui('nav.home') }}</a></li>
                

                @php
                    $mobileGroups = [
                        ['m-about', 'nav.about', $about],
                        
                        ['m-services', 'nav.services', [['label' => ui('nav.saving'), 'url' => route('saving.index')], ['label' => ui('nav.loans'), 'url' => route('loans.index')]]],
                        ['m-activities', 'nav.activities', $activitiesNav],
                        ['m-gallery', 'nav.gallery', $galleryNav],
                    ];
                @endphp
                @foreach ($mobileGroups as [$id, $label, $children])
                    <li>
                        <button type="button" data-accordion aria-expanded="false" aria-controls="{{ $id }}" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left hover:bg-brand-50">
                            {{ ui($label) }}<x-icon name="chevron-down" data-chevron class="h-4 w-4 transition" />
                        </button>
                        <ul id="{{ $id }}" class="mb-1 ml-3 hidden space-y-0.5 border-l-2 border-brand-100 pl-3 text-sm font-medium">
                            @foreach ($children as $c)
                                @if (! empty($c['children']))
                                    <li><a class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700" href="{{ $c['url'] }}">{{ $c['label'] }}</a>
                                        <ul class="ml-3 space-y-0.5 border-l-2 border-brand-100 pl-3">
                                            @foreach ($c['children'] as $cc)<li><a class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700" href="{{ $cc['url'] }}">{{ $cc['label'] }}</a></li>@endforeach
                                        </ul>
                                    </li>
                                    @continue
                                @endif
                                <li><a class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700" href="{{ $c['url'] }}">{{ $c['label'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach

                {{-- BRANCHES-HIDDEN <li><a class="block rounded-xl px-3 py-2.5 hover:bg-brand-50" href="{{ route('branches') }}">{{ ui('nav.branches') }}</a></li> --}}

                <li>
                    <button type="button" data-accordion aria-expanded="false" aria-controls="m-notices" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left hover:bg-brand-50">
                        {{ ui('nav.notices') }}<x-icon name="chevron-down" data-chevron class="h-4 w-4 transition" />
                    </button>
                    <ul id="m-notices" class="mb-1 ml-3 hidden space-y-0.5 border-l-2 border-brand-100 pl-3 text-sm font-medium">
                        @foreach ($notices as $c)
                            <li><a class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700" href="{{ $c['url'] }}">{{ $c['label'] }}</a></li>
                        @endforeach
                    </ul>
                </li>
                <li>
                    <button type="button" data-accordion aria-expanded="false" aria-controls="m-downloads" class="flex w-full items-center justify-between rounded-xl px-3 py-2.5 text-left hover:bg-brand-50">
                        {{ ui('nav.downloads') }}<x-icon name="chevron-down" data-chevron class="h-4 w-4 transition" />
                    </button>
                    <ul id="m-downloads" class="mb-1 ml-3 hidden space-y-0.5 border-l-2 border-brand-100 pl-3 text-sm font-medium">
                        <li><a class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700" href="{{ route('downloads.forms') }}">{{ app()->getLocale() === 'ne' ? 'आवेदन फारमहरू' : 'Application Forms' }}</a></li>
                        <li><a class="block rounded-lg px-3 py-2 text-slate-600 hover:bg-brand-50 hover:text-brand-700" href="{{ route('downloads.raw') }}">{{ app()->getLocale() === 'ne' ? ' सदस्य सूची' : 'Member List' }}</a></li>
                    </ul>
                </li>
                <li><a class="block rounded-xl px-3 py-2.5 hover:bg-brand-50" href="{{ route('contact') }}">{{ ui('nav.contact') }}</a></li>
                <li class="pt-3"><a class="btn btn-primary w-full py-3" href="{{ route('membership.create') }}">{{ ui('nav.member') }}</a></li>
            </ul>
        </nav>
    </div>
</header>
