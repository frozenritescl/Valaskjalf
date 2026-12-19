<x-layouts.site :title="setting('fairs_title', 'Ferias y juntas')" :description="setting('fairs_intro')">
    <section class="flex flex-col gap-[22px]">
        <x-site.page-header :title="setting('fairs_title', 'Ferias y juntas')" :intro="setting('fairs_intro')" />

        @if ($fairs->isNotEmpty())
            <div class="grid grid-cols-[repeat(auto-fit,minmax(min(320px,100%),1fr))] gap-[22px]">
                @foreach ($fairs as $fair)
                    <article class="relative flex flex-col gap-2 bg-card p-6 shadow-[0_0_0_1px_var(--color-body),4px_4px_0_var(--color-drop)]">
                        <div @class(['tape -top-[11px] h-6 w-[90px]', 'right-[30px] rotate-6' => $loop->odd, 'left-[30px] -rotate-6' => $loop->even])></div>
                        <x-site.tag class="px-2 py-px tracking-[0.2em]">{{ $fair->dateLabel() }}</x-site.tag>
                        <h2 class="m-0 font-fraktur text-[34px] font-normal text-ink">{{ $fair->name }}</h2>
                        <p class="m-0">{{ $fair->venue }}.@if ($fair->description) {{ $fair->description }}@endif</p>
                    </article>
                @endforeach
            </div>
        @else
            <p class="empty-state">No hay ferias anunciadas por ahora.</p>
        @endif

        @if (setting('fairs_other_text'))
            <div class="flex flex-col gap-2">
                <x-site.tag>{{ setting('fairs_other_title', 'OTRAS JUNTAS DE LA ESCENA') }}</x-site.tag>
                <p class="m-0">{{ setting('fairs_other_text') }}</p>
                @if (setting('fairs_other_note'))
                    <p class="m-0 text-sm text-muted">{{ setting('fairs_other_note') }}</p>
                @endif
            </div>
        @endif
    </section>
</x-layouts.site>
