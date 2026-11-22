<section class="section section-warm">
    <div class="container-x">
        <x-section-head :eyebrow="ui('nav.calendar')" :title="ui('home.calendar_title')" :href="route('calendar')" :cta="ui('common.open_full')" />
        <div class="home-cards">@include('site._calendar')</div>
    </div>
</section>
