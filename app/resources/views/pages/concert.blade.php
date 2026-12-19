@php
    $where = collect([$concert->venue, $concert->city])->filter()->implode(', ');
    $dateLong = $concert->date->locale('es')->translatedFormat('l j \d\e F \d\e Y');
@endphp
<x-layouts.site
    :title="$concert->name.' · '.$concert->date->format('d/m/Y')"
    :description="$concert->name.', '.$dateLong.' en '.$where.'.'"
    :image="$concert->imageUrl()">
    @push('head')
        <script type="application/ld+json">{!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'MusicEvent',
            'name' => $concert->name,
            'startDate' => $concert->date->format('Y-m-d').($concert->timeLabel() ? 'T'.$concert->timeLabel().':00'.$concert->date->copy()->setTimeFromTimeString($concert->timeLabel())->format('P') : ''),
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => ['@type' => 'Place', 'name' => $concert->venue, 'address' => ['@type' => 'PostalAddress', 'addressLocality' => $concert->city ?: 'Santiago', 'addressCountry' => 'CL']],
            'image' => $concert->imageUrl(),
            'description' => $concert->description,
            'url' => route('conciertos.show', $concert),
            'offers' => $concert->tickets_url ? ['@type' => 'Offer', 'url' => $concert->tickets_url, 'availability' => 'https://schema.org/InStock'] : null,
        ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    @endpush
    <section class="flex flex-col gap-[22px]">
        <a href="{{ route('conciertos.index') }}" class="link-arrow self-start">← TODOS LOS CONCIERTOS</a>

        <article class="card-lg relative flex flex-wrap gap-8 p-5 sm:p-7">
            <div class="flex min-w-0 flex-[0_1_340px] flex-col gap-2">
                @if ($concert->imageUrl())
                    <img src="{{ $concert->imageUrl() }}" alt="Afiche de {{ $concert->name }}" class="block w-full object-cover shadow-[0_0_0_1px_var(--color-ink)]">
                @else
                    <div class="placeholder-box aspect-square w-full flex-col gap-1 text-bone-2">
                        <span class="font-fraktur text-[96px] leading-none text-bone">{{ $concert->dayLabel() }}</span>
                        <span class="text-base tracking-[0.3em]">{{ $concert->monthLabel() }} · {{ $concert->date->year }}</span>
                    </div>
                @endif
            </div>

            <div class="flex min-w-0 flex-[1_1_380px] flex-col gap-3">
                @if ($isPast)
                    <x-site.tag>YA SE TOCÓ</x-site.tag>
                @endif
                <p class="m-0 tracking-[0.3em]">{{ mb_strtoupper($dateLong) }}</p>
                <h1 class="m-0 font-fraktur text-[clamp(40px,7vw,56px)] font-normal leading-none text-ink">{{ $concert->name }}</h1>
                <x-site.band-logos :concert="$concert" size="lg" class="mt-1" />
                <dl class="m-0 mt-1.5 flex flex-col gap-1.5">
                    <div class="flex flex-wrap gap-3 text-sm">
                        <dt class="w-[118px] shrink-0 self-start bg-ink px-2 text-[11px] tracking-[0.2em] text-bone">LUGAR</dt>
                        <dd class="m-0 min-w-0 flex-[1_1_200px]">{{ $where }}</dd>
                    </div>
                    @if ($concert->timeLabel())
                        <div class="flex flex-wrap gap-3 text-sm">
                            <dt class="w-[118px] shrink-0 self-start bg-ink px-2 text-[11px] tracking-[0.2em] text-bone">HORA</dt>
                            <dd class="m-0 min-w-0 flex-[1_1_200px]">{{ $concert->timeLabel() }}</dd>
                        </div>
                    @endif
                </dl>
                @if ($concert->description)
                    <p class="m-0 whitespace-pre-line text-[15px]">{{ $concert->description }}</p>
                @endif
                @if ($concert->hasExternalTickets() && ! $isPast)
                    <a href="{{ $concert->tickets_url }}" target="_blank" rel="noopener" class="btn btn-solid self-start">COMPRAR ENTRADAS</a>
                @elseif (! $isPast)
                    <p class="m-0 text-sm text-muted">Las entradas se anuncian pronto.</p>
                @endif
                @unless ($isPast)
                    <div class="mt-1 flex flex-col gap-2">
                        <span class="text-xs tracking-[0.25em] text-muted">AGREGAR A MI CALENDARIO</span>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="{{ \App\Support\ConcertCalendar::googleUrl($concert) }}" target="_blank" rel="noopener" class="btn btn-thin">GOOGLE CALENDAR</a>
                            <a href="{{ route('conciertos.calendar', $concert) }}" class="btn btn-thin">IPHONE / OUTLOOK</a>
                        </div>
                    </div>
                @endunless
                @if ($where && ! $isPast)
                    @php
                        $place = urlencode($where.', Chile');
                        $near = fn (string $what) => 'https://www.google.com/maps/search/?api=1&query='.urlencode($what.' cerca de '.$where.', Chile');
                    @endphp
                    <div class="mt-1 flex flex-col gap-2">
                        <span class="text-xs tracking-[0.25em] text-muted">CÓMO LLEGAR</span>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $place }}&travelmode=transit" target="_blank" rel="noopener" class="btn btn-thin">EN TRANSPORTE PÚBLICO</a>
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $place }}&travelmode=driving" target="_blank" rel="noopener" class="btn btn-thin">EN AUTO</a>
                            <a href="https://waze.com/ul?q={{ $place }}&navigate=yes" target="_blank" rel="noopener" class="btn btn-thin">WAZE</a>
                        </div>
                    </div>
                    <div class="mt-1 flex flex-col gap-2">
                        <span class="text-xs tracking-[0.25em] text-muted">ANTES Y DESPUÉS</span>
                        <div class="flex flex-wrap gap-2.5">
                            <a href="{{ $near('bares') }}" target="_blank" rel="noopener" class="btn btn-thin">DÓNDE TOMAR</a>
                            <a href="{{ $near('restaurantes') }}" target="_blank" rel="noopener" class="btn btn-thin">DÓNDE COMER</a>
                            <a href="{{ $near('estacionamientos') }}" target="_blank" rel="noopener" class="btn btn-thin">DÓNDE ESTACIONAR</a>
                        </div>
                    </div>
                @endif
            </div>
        </article>
    </section>
</x-layouts.site>
