<footer class="mt-7 flex flex-wrap justify-between gap-2 border-t-2 border-ink pt-2.5 text-sm tracking-[0.25em] text-body">
    <span>{{ setting('footer_left') }}</span>
    <span>{{ setting('footer_center') }}</span>
    <span>{{ setting('footer_right') }}</span>
    @if (setting('analytics_ga4_id') && app()->isProduction())
        <a href="#" data-open-consent class="basis-full text-xs tracking-[0.15em] text-muted">Preferencias de cookies</a>
    @endif
</footer>
