@if (($socialLinks ?? collect())->isNotEmpty())
<div class="social-float" data-social-float>
    <nav class="sf-list" id="sf-list" aria-label="Social media">
        @foreach ($socialLinks as $s)
            <a href="{{ safe_url($s->url) }}" target="_blank" rel="noopener noreferrer" class="sf-link" data-platform="{{ $s->platform }}" aria-label="{{ \App\Models\SocialLink::PLATFORMS[$s->platform] ?? $s->platform }}" title="{{ \App\Models\SocialLink::PLATFORMS[$s->platform] ?? $s->platform }}"><x-icon :name="$s->platform" class="h-5 w-5" /></a>
        @endforeach
    </nav>
    <button type="button" class="sf-toggle" aria-expanded="false" aria-controls="sf-list" aria-label="Share and follow us">
        <x-icon name="share" class="sf-ico-share h-5 w-5" />
        <svg class="sf-ico-close h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
</div>
@push('scripts')
<script>
(function () {
    var w = document.querySelector('[data-social-float]'); if (!w) return;
    var b = w.querySelector('.sf-toggle');
    function set(o) { w.classList.toggle('is-open', o); b.setAttribute('aria-expanded', o ? 'true' : 'false'); }
    b.addEventListener('click', function (e) { e.stopPropagation(); set(!w.classList.contains('is-open')); });
    document.addEventListener('click', function (e) { if (!w.contains(e.target)) set(false); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') set(false); });
})();
</script>
@endpush
@endif