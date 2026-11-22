@if ($board->isNotEmpty())
<section class="section">
    <div class="container-x">
        <x-section-head :eyebrow="ui('nav.hr')" :title="ui('home.board_title')" :href="route('people.board')" :cta="ui('common.view_all')" />
        <div class="home-cards grid grid-cols-2 gap-5 md:grid-cols-3 lg:grid-cols-4">
            @foreach ($board as $p)<div class="reveal"><x-person-card :person="$p" :zoom="true" /></div>@endforeach
        </div>
    </div>
</section>
@endif
