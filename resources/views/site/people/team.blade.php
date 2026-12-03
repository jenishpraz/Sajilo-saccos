@extends('layouts.site')
@section('title', ui('nav.team'))

@section('content')
<x-page-hero :title="ui('nav.team')" :crumbs="[[ui('nav.about'), route('about')]]" />

<section class="section">
    <div class="container-x space-y-16">
        @if (count($sections))
            <div id="board-members" class="scroll-mt-28">
                <h2 class="mb-8 text-2xl font-extrabold sm:text-3xl">{{ ui('nav.board') }}</h2>
                <div class="space-y-12">
                    @foreach ($sections as $key => $people)
                        <div>
                            <div class="mb-6 flex items-center gap-4">
                                <h3 class="text-lg font-bold sm:text-xl">{{ \App\Support\Committee::label($key) }}</h3>
                                <span class="h-px flex-1 bg-brand-200"></span>
                                <span class="badge badge-green">{{ num($people->count()) }}</span>
                            </div>
                            <div class="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
                                @foreach ($people as $p)<x-person-card :person="$p" :zoom="true" />@endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        @foreach ([['staff', 'nav.employees', $staff], ['advisors', 'nav.advisors', $advisors]] as [$id, $label, $list])
            @if ($list->isNotEmpty())
                <div id="{{ $id }}" class="scroll-mt-28">
                    <div class="mb-6 flex items-center gap-4">
                        <h2 class="text-2xl font-extrabold sm:text-3xl">{{ ui($label) }}</h2>
                        <span class="h-px flex-1 bg-brand-200"></span>
                        <span class="badge badge-green">{{ num($list->count()) }}</span>
                    </div>
                    <div class="grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
                        @foreach ($list as $p)<x-person-card :person="$p" :zoom="true" />@endforeach
                    </div>
                </div>
            @endif
        @endforeach
        @if (! count($sections) && $staff->isEmpty() && $advisors->isEmpty())
            <x-empty-state icon="users" :title="ui('people.none')" :text="ui('people.none_hint')" />
        @endif
    </div>
</section>
@endsection