<section class="flex flex-col gap-[22px]">
    <x-site.page-header :title="setting('community_title', 'Comunidad')" :intro="setting('community_intro')" />

    @if ($this->categories->isNotEmpty())
        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar por rubro">
            <span class="tag mr-1.5 self-center px-2 py-px text-[11px]">RUBRO</span>
            <button type="button" wire:click="setCategory('')" aria-pressed="{{ $category === '' ? 'true' : 'false' }}" class="chip">Todos</button>
            @foreach ($this->categories as $c)
                <button type="button" wire:click="setCategory('{{ $c->slug }}')" aria-pressed="{{ $category === $c->slug ? 'true' : 'false' }}" class="chip">{{ $c->name }}</button>
            @endforeach
        </div>
        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="Filtrar por comuna">
            <span class="tag mr-1.5 self-center px-2 py-px text-[11px]">COMUNA</span>
            <button type="button" wire:click="setCommune('')" aria-pressed="{{ $commune === '' ? 'true' : 'false' }}" class="chip">Todas</button>
            @foreach ($this->communes as $c)
                <button type="button" wire:click="setCommune('{{ $c->slug }}')" aria-pressed="{{ $commune === $c->slug ? 'true' : 'false' }}" class="chip">{{ $c->name }}</button>
            @endforeach
        </div>
    @endif

    <div wire:loading.class="opacity-50" class="transition-opacity duration-300">
        @if ($this->shops->isNotEmpty())
            <div class="grid grid-cols-[repeat(auto-fill,minmax(min(260px,100%),1fr))] gap-5">
                @foreach ($this->shops as $shop)
                    <a href="{{ route('tiendas.show', $shop) }}" wire:key="shop-{{ $shop->id }}"
                       class="card flex min-h-11 flex-col text-left text-body no-underline transition-transform duration-300 hover:-translate-y-0.5">
                        @if ($shop->logoUrl())
                            <img src="{{ $shop->logoUrl() }}" alt="" loading="lazy" class="block h-[108px] w-full object-cover">
                        @else
                            <div class="box-border flex h-[108px] w-full items-center justify-center bg-ink-2 px-3 text-center font-fraktur text-[32px] text-bone">{{ $shop->name }}</div>
                        @endif
                        <div class="flex flex-col gap-1 px-4 py-3.5">
                            @if ($shop->logoUrl())
                                <span class="font-fraktur text-2xl leading-tight text-ink">{{ $shop->name }}</span>
                            @endif
                            <span class="text-xs tracking-[0.2em] text-muted">{{ mb_strtoupper($shop->category->name) }}</span>
                            @if ($shop->tagline)
                                <span class="text-[15px]">{{ $shop->tagline }}</span>
                            @endif
                            <span class="text-sm text-muted">{{ $shop->commune->name }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @elseif ($category !== '' || $commune !== '')
            <p class="empty-state">No hay tiendas de ese rubro en esa comuna todavía.</p>
        @else
            <div class="empty-state flex flex-col items-center gap-3">
                <span>Todavía no hay tiendas en el directorio.</span>
                <a href="{{ route('sumate') }}" class="btn btn-solid">SUMAR MI TIENDA</a>
            </div>
        @endif
    </div>
</section>
