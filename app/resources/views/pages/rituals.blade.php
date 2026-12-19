<x-layouts.site
    :title="$ritual ? 'Ritual '.$ritual->number.' · '.$ritual->band.', '.$ritual->album : setting('rituals_title', 'Rituales')"
    :description="$ritual ? ($ritual->summary ?: $ritual->band.', '.$ritual->album.' ('.$ritual->year.'). Ritual '.$ritual->number.' de Frozen Rites.') : setting('rituals_intro')"
    :image="$ritual?->imageUrl()">
    <section class="flex flex-col gap-[26px]">
        <x-site.page-header :title="setting('rituals_title', 'Rituales')" :kicker="setting('rituals_kicker')" :intro="setting('rituals_intro')" />

        @if ($ritual)
            @php($hasEn = (filled($ritual->text_es) && filled($ritual->text_en)) || (filled($ritual->image_es) && filled($ritual->image_en)) || $ritual->hasEnglishFactSheet())
            <article x-data="{ lang: 'es' }" id="ritual" class="card-lg relative flex flex-wrap gap-6 p-4 sm:gap-8 sm:p-7">
                <div class="stamp absolute right-3 top-3 z-10 bg-paper/85 px-3.5 py-1 sm:right-6 sm:top-[18px] sm:bg-transparent">
                    <span class="text-[11px] tracking-[0.45em]">RITUAL</span>
                    <span class="font-fell text-[44px] leading-none">{{ $ritual->number }}</span>
                </div>

                <div class="flex min-w-0 flex-[0_1_340px] flex-col gap-2">
                    @if ($ritual->hasCover())
                        <img src="{{ $ritual->coverUrl() }}" alt="Portada de {{ $ritual->album }}, de {{ $ritual->band }}"
                             class="ritual-card-img block aspect-square w-full object-cover shadow-[0_0_0_1px_var(--color-ink)]">
                        <span class="text-[13px]">La portada del disco.</span>
                    @endif
                    @if ($ritual->imageUrl('es'))
                        <img @if ($ritual->image_en && $ritual->image_es) x-show="lang === 'es'" @endif src="{{ $ritual->imageUrl('es') }}" alt="Ritual {{ $ritual->number }} como se publicó en Instagram"
                             class="block aspect-[4/5] w-full object-cover shadow-[0_0_0_1px_var(--color-ink)]">
                        @if ($ritual->image_en && $ritual->image_es)
                            <img x-show="lang === 'en'" x-cloak src="{{ $ritual->imageUrl('en') }}" alt="Ritual {{ $ritual->number }} as posted on Instagram" loading="lazy"
                                 class="block aspect-[4/5] w-full object-cover shadow-[0_0_0_1px_var(--color-ink)]">
                        @endif
                        <span class="text-[13px]">Así salió en Instagram.</span>
                    @elseif (! $ritual->hasCover())
                        <div class="placeholder-box aspect-square w-full text-sm tracking-[0.25em] text-bone-2">PORTADA</div>
                    @endif
                </div>

                <div class="flex min-w-0 flex-[1_1_380px] flex-col gap-3 sm:pt-[70px]">
                    <p class="m-0 tracking-[0.4em]">{{ mb_strtoupper($ritual->band) }}</p>
                    <h2 class="m-0 font-fraktur text-[clamp(40px,7vw,56px)] font-normal leading-none text-ink">{{ $ritual->album }}</h2>
                    <p class="year m-0">{{ $ritual->year }}</p>

                    @foreach ($ritual->hasEnglishFactSheet() ? ['es', 'en'] : ['es'] as $factLang)
                        @php($facts = array_filter($ritual->factSheet($factLang), 'filled'))
                        @if ($facts)
                            <dl lang="{{ $factLang }}" class="m-0 mt-1.5 flex flex-col gap-1.5"
                                @if ($ritual->hasEnglishFactSheet()) x-show="lang === '{{ $factLang }}'" @if ($factLang === 'en') x-cloak @endif @endif>
                                @foreach ($facts as $label => $value)
                                    <div class="flex flex-wrap gap-3 text-sm">
                                        <dt class="w-[118px] shrink-0 self-start bg-ink px-2 text-[11px] tracking-[0.2em] text-bone">{{ $label }}</dt>
                                        <dd class="m-0 min-w-0 flex-[1_1_200px]">{{ $value }}</dd>
                                    </div>
                                @endforeach
                            </dl>
                        @endif
                    @endforeach

                    @if ($hasEn)
                        <div class="flex gap-1.5" role="group" aria-label="Idioma del texto">
                            <button type="button" @click="lang = 'es'" :aria-pressed="(lang === 'es').toString()" aria-pressed="true" class="chip text-[13px] tracking-[0.15em]">ESPAÑOL</button>
                            <button type="button" @click="lang = 'en'" :aria-pressed="(lang === 'en').toString()" aria-pressed="false" class="chip text-[13px] tracking-[0.15em]">ENGLISH</button>
                        </div>
                    @endif

                    @if (filled($ritual->text_es))
                        <p @if (filled($ritual->text_en)) x-show="lang === 'es'" @endif lang="es" class="m-0 whitespace-pre-line text-[15px]">{{ $ritual->text_es }}</p>
                    @endif
                    @if (filled($ritual->text_en) && filled($ritual->text_es))
                        <p x-show="lang === 'en'" x-cloak lang="en" class="m-0 whitespace-pre-line text-[15px]">{{ $ritual->text_en }}</p>
                    @endif
                    @if (blank($ritual->text_es) && filled($ritual->text_en))
                        <p lang="en" class="m-0 whitespace-pre-line text-[15px]">{{ $ritual->text_en }}</p>
                    @endif
                    @if (blank($ritual->text_es) && blank($ritual->text_en))
                        <p class="m-0 text-[15px] text-muted">El texto de este Ritual viene pronto.</p>
                    @endif

                    @if ($embed = $ritual->youtubeEmbedUrl())
                        <section class="mt-2 flex flex-col gap-2" aria-labelledby="escuchalo">
                            <x-site.tag id="escuchalo">ESCÚCHALO</x-site.tag>
                            <div class="aspect-video w-full bg-ink shadow-[0_0_0_1px_var(--color-ink),4px_4px_0_var(--color-drop)]">
                                <iframe src="{{ $embed }}" title="{{ $ritual->band }}, {{ $ritual->album }} en YouTube" loading="lazy"
                                        class="block size-full border-0"
                                        allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </section>
                    @endif

                    <a href="{{ route('rituales.index') }}" class="btn btn-thin self-start">CERRAR</a>
                </div>
            </article>
        @endif

        @if ($rituals->isNotEmpty())
            <div class="grid grid-cols-[repeat(auto-fill,minmax(min(220px,100%),1fr))] gap-[18px]">
                @foreach ($rituals as $r)
                    @php($current = $ritual?->is($r))
                    <a href="{{ route('rituales.show', $r->slug()) }}#ritual"
                       @if ($current) aria-current="true" @endif
                       @class([
                           'ritual-card group relative flex min-h-11 flex-col gap-2 bg-card px-[18px] py-4 text-body no-underline transition-transform duration-300 hover:-translate-y-0.5',
                           'is-current' => $current,
                       ])>
                        @if ($cardImage = $r->coverUrl())
                            <span class="relative block">
                                <img src="{{ $cardImage }}" alt="" loading="lazy" @class(['ritual-card-img block w-full object-cover shadow-[0_0_0_1px_var(--color-ink)]', 'aspect-square' => $r->hasCover(), 'aspect-[4/5]' => ! $r->hasCover()])>
                                <span class="stamp absolute right-2 top-2 bg-paper/85 px-2.5">
                                    <span class="block text-[9px] tracking-[0.4em]">RITUAL</span>
                                    <span class="block font-fell text-[30px] leading-none">{{ $r->number }}</span>
                                </span>
                            </span>
                        @else
                            <span class="stamp self-end px-2.5">
                                <span class="block text-[9px] tracking-[0.4em]">RITUAL</span>
                                <span class="block font-fell text-[30px] leading-none">{{ $r->number }}</span>
                            </span>
                        @endif
                        <span class="text-[13px] tracking-[0.35em]">{{ mb_strtoupper($r->band) }}</span>
                        <span class="font-fraktur text-[26px] leading-[1.05] text-ink">{{ $r->album }}</span>
                        <span class="self-start bg-ink px-2 text-[13px] text-bone">{{ $r->year }}</span>
                    </a>
                @endforeach
            </div>
        @else
            <p class="empty-state">Pronto, el primer Ritual.</p>
        @endif
    </section>
</x-layouts.site>
