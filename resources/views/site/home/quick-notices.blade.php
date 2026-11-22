<section class="relative z-10 -mt-16 pb-6 sm:-mt-20">
    <div class="container-x grid gap-6">
        {{-- Quick access cards --}}
        @if (($highlights ?? collect())->isNotEmpty())
        <div class="grid grid-cols-1 gap-1 rounded-3xl bg-white p-3 shadow-xl shadow-brand-900/10 ring-1 ring-brand-100 sm:grid-cols-2 sm:p-4 lg:grid-cols-4 lg:divide-x lg:divide-brand-100">
            @foreach ($highlights as $h)
                <div class="group flex items-center gap-4 rounded-2xl p-4 transition duration-300 hover:-translate-y-0.5 hover:bg-gold-400/10">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-brand-800 to-brand-600 text-gold-400 shadow-lg shadow-brand-900/20 transition group-hover:scale-105"><x-icon :name="$h->icon ?: 'award'" class="h-7 w-7" /></span>
                    <span class="min-w-0">
                        <span class="block text-[0.95rem] font-extrabold leading-snug text-brand-900">{{ $h->tr('title') }}</span>
                        @if ($h->tr('description'))<span class="mt-0.5 block text-sm leading-snug text-slate-600">{{ $h->tr('description') }}</span>@endif
                    </span>
                </div>
            @endforeach
        </div>
        @endif

        {{-- Latest notices --}}
        <div class="card p-5 sm:p-6">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="flex items-center gap-2 text-lg font-extrabold"><x-icon name="bell" class="h-5 w-5 text-accent-500" />{{ ui('home.latest_notices') }}</h2>
                <a href="{{ route('notices.index') }}" class="text-sm font-bold text-brand-700 hover:underline">{{ ui('common.view_all') }}</a>
            </div>
            <div class="space-y-3">
                @forelse ($notices as $n)
                    <x-notice-row :notice="$n" />
                @empty
                    <p class="rounded-2xl bg-brand-50/70 p-6 text-center text-sm text-slate-500">{{ ui('notices.none') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</section>
