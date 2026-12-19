<x-layouts.site>
    @push('head')
        <script type="application/ld+json">{!! json_encode([
            '@context' => 'https://schema.org',
            '@graph' => [
                ['@type' => 'WebSite', 'name' => 'Frozen Rites', 'url' => route('home'), 'inLanguage' => 'es-CL'],
                ['@type' => 'Organization', 'name' => 'Frozen Rites', 'url' => route('home'), 'sameAs' => array_values(array_filter([
                    setting('contact_instagram') ? 'https://www.instagram.com/'.ltrim(setting('contact_instagram'), '@') : null,
                    setting('contact_facebook_url'),
                ]))],
            ],
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endpush
    <div class="flex flex-col gap-11">

        {{-- Hero --}}
        <section class="flex flex-wrap items-center gap-8">
            <div class="flex min-w-0 flex-[1_1_520px] flex-col gap-3.5">
                <p class="m-0 text-[15px] tracking-[0.4em]">{{ setting('home_kicker') }}</p>
                <h1 class="m-0 font-fraktur text-[clamp(56px,15vw,104px)] font-normal leading-[0.95] text-ink">{{ setting('home_title', 'Frozen Rites') }}</h1>
                <p class="m-0 max-w-[580px] text-[17px]">{{ setting('home_intro') }}</p>
                <div class="mt-1.5 flex flex-wrap gap-3">
                    @if (setting('home_btn_primary'))
                        <a href="{{ route('rituales.index') }}" class="btn btn-solid max-sm:w-full">{{ setting('home_btn_primary') }}</a>
                    @endif
                    @if (setting('home_btn_secondary'))
                        <a href="{{ route('comunidad') }}" class="btn btn-outline max-sm:w-full">{{ setting('home_btn_secondary') }}</a>
                    @endif
                </div>
            </div>
            @if ($latestRitual)
                <a href="{{ route('rituales.show', $latestRitual->slug()) }}" class="stamp shrink-0 px-[22px] py-2.5 no-underline max-sm:hidden" aria-label="Ritual {{ $latestRitual->number }}, el último">
                    <span class="text-[13px] tracking-[0.45em]">{{ setting('home_stamp_top') }}</span>
                    <span class="font-fell text-[72px] leading-none">{{ $latestRitual->number }}</span>
                    <span class="text-xs tracking-[0.3em]">{{ setting('home_stamp_bottom') }}</span>
                </a>
            @endif
        </section>

        {{-- Featured shop banner --}}
        @if (\App\Models\Setting::enabled('home_show_featured'))
        <section class="flex flex-col gap-2.5" aria-labelledby="destacada">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <x-site.tag id="destacada">{{ setting('home_featured_tag') }}</x-site.tag>
                @if (setting('home_banner_caption'))
                    <span class="text-[13px] text-muted">{{ setting('home_banner_caption') }}</span>
                @endif
            </div>

            @if ($featuredShops->isNotEmpty())
                <div x-data="banner({{ $featuredShops->count() }})" @mouseenter="stop()" @mouseleave="count > 1 && start()" @focusin="stop()"
                     class="on-dark relative flex flex-wrap items-center gap-7 bg-ink-2 px-5 py-10 text-bone shadow-[4px_4px_0_var(--color-drop)] sm:px-8"
                     aria-roledescription="carrusel" aria-label="Tiendas destacadas">
                    <div class="tape -top-3 left-10 -rotate-6"></div>
                    <div class="tape -bottom-3 right-[60px] rotate-[5deg]"></div>

                    @foreach ($featuredShops as $i => $shop)
                        <div x-show="index === {{ $i }}" @if ($i > 0) x-cloak @endif
                             class="flex min-w-0 flex-[1_1_480px] flex-wrap items-center gap-7"
                             role="group" aria-roledescription="tienda" aria-label="{{ $i + 1 }} de {{ $featuredShops->count() }}">
                            @if ($shop->logoUrl())
                                <img src="{{ $shop->logoUrl() }}" alt="Logo de {{ $shop->name }}" class="size-[116px] shrink-0 rounded-full border-2 border-bone object-cover">
                            @else
                                <div class="flex size-[116px] shrink-0 items-center justify-center rounded-full border-2 border-bone font-fraktur text-[58px]" aria-hidden="true">{{ $shop->initial() }}</div>
                            @endif
                            <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-2">
                                <span class="text-[13px] tracking-[0.2em] text-bone-2">{{ mb_strtoupper($shop->category->name) }} · {{ mb_strtoupper($shop->commune->name) }}</span>
                                <p class="m-0 font-fraktur text-[clamp(36px,6vw,50px)] leading-none">{{ $shop->name }}</p>
                                @if ($shop->tagline)
                                    <p class="m-0 text-bone-2">{{ $shop->tagline }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="flex flex-col items-end gap-2.5">
                        @foreach ($featuredShops as $i => $shop)
                            <a href="{{ route('tiendas.show', $shop) }}" x-show="index === {{ $i }}" @if ($i > 0) x-cloak @endif class="btn btn-light">{{ setting('home_featured_button') }}</a>
                        @endforeach
                        @if ($featuredShops->count() > 1)
                            <div class="flex gap-1.5">
                                <button type="button" @click="prev()" aria-label="Tienda anterior" class="size-11 border border-ash bg-transparent text-lg text-bone">‹</button>
                                <button type="button" @click="next()" aria-label="Tienda siguiente" class="size-11 border border-ash bg-transparent text-lg text-bone">›</button>
                            </div>
                            <span class="text-[13px] text-ash" aria-live="polite"><span x-text="index + 1">1</span> de {{ $featuredShops->count() }}</span>
                        @endif
                    </div>
                </div>
            @else
                <div class="on-dark relative flex flex-wrap items-center justify-between gap-6 bg-ink-2 px-5 py-10 text-bone shadow-[4px_4px_0_var(--color-drop)] sm:px-8">
                    <div class="tape -top-3 left-10 -rotate-6"></div>
                    <p class="m-0 font-fraktur text-[clamp(32px,5vw,44px)] leading-none">{{ setting('home_featured_empty_title') }}</p>
                    <a href="{{ route('sumate') }}" class="btn btn-light">{{ setting('home_featured_empty_button') }}</a>
                </div>
            @endif
        </section>
        @endif

        {{-- Latest ritual + upcoming concerts --}}
        @php($showRitual = \App\Models\Setting::enabled('home_show_ritual'))
        @php($showConcerts = \App\Models\Setting::enabled('home_show_concerts'))
        @if ($showRitual || $showConcerts)
        <section class="flex flex-wrap gap-8">
            @if ($showRitual)
            <div class="flex min-w-0 flex-[1_1_440px] flex-wrap items-start gap-[22px]">
                @if ($latestRitual)
                    <a href="{{ route('rituales.show', $latestRitual->slug()) }}" class="relative w-[210px] shrink-0 max-sm:w-full max-sm:max-w-[280px]">
                        @if ($latestRitual->imageUrl())
                            <img src="{{ $latestRitual->imageUrl() }}" alt="Ritual {{ $latestRitual->number }}, {{ $latestRitual->band }}, {{ $latestRitual->album }}, como se publicó en Instagram"
                                 class="block aspect-[4/5] w-full object-cover sm:h-[262px] sm:w-[210px] shadow-[0_0_0_1px_var(--color-ink),4px_4px_0_var(--color-drop)]">
                        @else
                            <div class="placeholder-box aspect-[4/5] w-full sm:h-[262px] sm:w-[210px] text-sm tracking-[0.25em] shadow-[0_0_0_1px_var(--color-ink),4px_4px_0_var(--color-drop)]">
                                <span class="font-fell text-6xl tracking-normal text-bone-2">{{ $latestRitual->number }}</span>
                            </div>
                        @endif
                        <div class="tape -left-3.5 -top-2.5 h-[22px] w-20 -rotate-[28deg]"></div>
                    </a>
                    <div class="flex min-w-0 flex-[1_1_200px] flex-col gap-2">
                        <x-site.tag>{{ setting('home_ritual_tag') }}</x-site.tag>
                        <p class="m-0 text-[15px] tracking-[0.4em]">{{ mb_strtoupper($latestRitual->band) }}</p>
                        <p class="m-0 font-fraktur text-[52px] leading-none text-ink">{{ $latestRitual->album }}</p>
                        <p class="year m-0">{{ $latestRitual->year }}</p>
                        @if ($latestRitual->summary)
                            <p class="m-0 text-[15px]">{{ $latestRitual->summary }}</p>
                        @endif
                        <a href="{{ route('rituales.show', $latestRitual->slug()) }}" class="link-underline">{{ setting('home_ritual_link') }}</a>
                    </div>
                @else
                    <p class="empty-state w-full">{{ setting('home_ritual_empty') }}</p>
                @endif
            </div>
            @endif

            @if ($showConcerts)
            <div class="flex min-w-0 flex-[1_1_380px] flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <x-site.tag>{{ setting('home_concerts_tag') }}</x-site.tag>
                    @if ($upcomingCount > 0 && setting('home_concerts_link'))
                        <a href="{{ route('conciertos.index') }}" class="link-arrow shrink-0 whitespace-nowrap">{{ str_replace(':count', (string) $upcomingCount, setting('home_concerts_link')) }}</a>
                    @endif
                </div>
                @forelse ($upcoming as $concert)
                    <x-site.concert-row :concert="$concert" compact />
                @empty
                    <p class="empty-state mt-2">{{ setting('home_concerts_empty') }}</p>
                @endforelse
            </div>
            @endif
        </section>
        @endif

        {{-- Rituals grid --}}
        @if ($rituals->isNotEmpty() && \App\Models\Setting::enabled('home_show_rituals_grid'))
            <section class="flex flex-col gap-3">
                <x-site.tag>{{ setting('home_rituals_tag') }}</x-site.tag>
                <div class="grid grid-cols-[repeat(auto-fill,minmax(112px,1fr))] gap-3">
                    @foreach ($rituals as $r)
                        <a href="{{ route('rituales.show', $r->slug()) }}" class="flex min-h-11 flex-col items-center gap-0.5 border-[3px] border-double border-stamp px-1.5 py-2.5 text-stamp no-underline transition-transform duration-300 hover:-translate-y-0.5">
                            @if ($cover = $r->coverUrl())
                                <img src="{{ $cover }}" alt="{{ $r->band }}, {{ $r->album }}" loading="lazy"
                                     class="ritual-card-img mb-1.5 block aspect-square w-full object-cover shadow-[0_0_0_1px_var(--color-ink)]">
                            @endif
                            <span class="text-[10px] tracking-[0.35em]">RITUAL</span>
                            <span class="font-fell text-[34px] leading-none">{{ $r->number }}</span>
                            <span class="text-center text-xs">{{ $r->band }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Community wall preview --}}
        @if (\App\Models\Setting::enabled('home_show_wall'))
        <section class="flex flex-col gap-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <x-site.tag>{{ setting('home_wall_tag') }}</x-site.tag>
                @if ($posts->isNotEmpty() && setting('home_wall_link'))
                    <a href="{{ route('muro') }}" class="link-arrow shrink-0 whitespace-nowrap">{{ setting('home_wall_link') }}</a>
                @endif
            </div>
            @if ($posts->isNotEmpty())
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(290px,100%),1fr))] gap-[18px]">
                    @foreach ($posts as $post)
                        <x-site.post-card :post="$post" :show-image="false" :show-shop-link="false" />
                    @endforeach
                </div>
            @else
                <p class="empty-state">{{ setting('home_wall_empty') }}</p>
            @endif
        </section>
        @endif

        {{-- Join CTA --}}
        @if (\App\Models\Setting::enabled('home_show_cta'))
        <section class="flex flex-col gap-[18px] border-y-2 border-ink py-7">
            <div class="flex flex-col gap-1.5">
                <h2 class="m-0 font-fraktur text-[clamp(34px,6vw,44px)] font-normal leading-[1.05] text-ink">{{ setting('home_cta_title') }}</h2>
                <p class="m-0">{{ setting('home_cta_text') }}</p>
            </div>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1.3fr_1fr_1fr]">
                <div class="flex flex-col gap-1.5 bg-ink p-[18px] text-bone">
                    <span class="text-xs tracking-[0.25em] text-bone-2">{{ setting('home_tier_1_label') }}</span>
                    <span>{{ setting('home_tier_1_title') }}</span>
                    <span class="text-sm text-bone-2">{{ setting('home_tier_1_text') }}</span>
                </div>
                @foreach ([2, 3] as $tier)
                    <div class="flex flex-col gap-1.5 border border-body p-[18px]">
                        <span class="text-xs tracking-[0.25em] text-muted">{{ setting("home_tier_{$tier}_label") }}</span>
                        <span class="text-ink">{{ setting("home_tier_{$tier}_title") }}</span>
                        <span class="text-sm text-muted">{{ setting("home_tier_{$tier}_text") }}</span>
                    </div>
                @endforeach
            </div>
            @if (setting('home_cta_button'))
                <a href="{{ route('sumate') }}" class="btn btn-solid self-start">{{ setting('home_cta_button') }}</a>
            @endif
        </section>
        @endif
    </div>
</x-layouts.site>
