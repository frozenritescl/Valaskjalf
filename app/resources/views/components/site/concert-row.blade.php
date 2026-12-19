@props(['concert', 'compact' => false])
@if ($compact)
    <a href="{{ route('conciertos.show', $concert) }}" class="flex items-center gap-4 border-b border-body py-2 no-underline hover:bg-card/60">
        <div class="w-[58px] shrink-0 text-center">
            <div class="font-fraktur text-[32px] leading-none text-ink">{{ $concert->dayLabel() }}</div>
            <div class="text-xs tracking-[0.2em]">{{ $concert->monthLabel() }}</div>
        </div>
        <div class="flex min-w-0 flex-col">
            <x-site.band-logos :concert="$concert" size="sm" class="mb-1" />
            <span class="text-ink">{{ $concert->name }}</span>
            <span class="text-sm text-muted">{{ collect([$concert->venue, $concert->city])->filter()->implode(', ') }}</span>
        </div>
    </a>
@else
    <div class="grid grid-cols-[56px_1fr] items-center gap-x-4 gap-y-2.5 border-b border-body px-1 py-3.5 sm:flex sm:flex-wrap sm:gap-x-5 sm:gap-y-3">
        <div class="w-14 shrink-0 text-center sm:w-[72px]">
            <div class="font-fraktur text-[38px] leading-none text-ink">{{ $concert->dayLabel() }}</div>
            <div class="text-xs tracking-[0.25em]">{{ $concert->monthLabel() }}</div>
        </div>
        <div class="flex min-w-0 flex-[1_1_180px] flex-col gap-0.5">
            <x-site.band-logos :concert="$concert" class="mb-1.5" />
            <a href="{{ route('conciertos.show', $concert) }}" class="text-lg text-ink no-underline hover:underline">{{ $concert->name }}</a>
            <span class="text-sm text-muted">{{ collect([$concert->venue, $concert->city])->filter()->implode(', ') }}</span>
        </div>
        {{-- On phones time + button sit under the name, aligned with it. --}}
        <div class="col-start-2 flex flex-wrap items-center gap-3 sm:contents">
            @if ($concert->timeLabel())
                <span class="bg-ink px-2 text-sm text-bone">{{ $concert->timeLabel() }}</span>
            @endif
            <a href="{{ $concert->ticketsHref() }}"
               @if ($concert->hasExternalTickets()) target="_blank" rel="noopener" @endif
               class="btn btn-thin">{{ $concert->hasExternalTickets() ? 'ENTRADAS' : 'DETALLES' }}</a>
        </div>
    </div>
@endif
