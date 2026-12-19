@php($navItems = \App\Support\SiteNav::items())
<header x-data="{ open: false }" @keydown.escape.window="open = false"
        class="on-dark flex flex-wrap items-center justify-between gap-x-2.5 gap-y-1 bg-[#0a0a0a] px-3 py-2 text-bone sm:px-[18px] sm:py-2.5">
    <a href="{{ route('home') }}" aria-label="{{ setting('site_brand', 'Frozen Rites') }}, inicio" class="flex min-h-11 min-w-0 items-baseline gap-3.5 text-bone no-underline">
        <span class="truncate text-base tracking-[0.28em] sm:text-xl sm:tracking-[0.32em]">{{ setting('site_brand', 'FROZEN RITES') }}</span>
        @if (setting('site_tagline'))
            <span class="hidden text-xs tracking-[0.25em] text-ash sm:inline">{{ setting('site_tagline') }}</span>
        @endif
    </a>

    {{-- Phones and tablets: the menu folds behind this button so no section is hidden off-screen. --}}
    <button type="button" @click="open = ! open" :aria-expanded="open.toString()" aria-expanded="false" aria-controls="menu-principal"
            class="inline-flex min-h-11 shrink-0 items-center gap-2 border border-ash/60 bg-transparent px-3 text-[13px] tracking-[0.2em] text-bone active:scale-[0.98] lg:hidden">
        <span x-text="open ? 'CERRAR' : 'MENÚ'">MENÚ</span>
        <svg viewBox="0 0 20 20" class="size-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6">
            <path x-show="! open" d="M3 6h14M3 10h14M3 14h14" />
            <path x-show="open" x-cloak d="M5 5l10 10M15 5L5 15" />
        </svg>
    </button>

    <nav id="menu-principal" aria-label="Secciones" :style="open ? 'display:flex' : ''"
         class="w-full flex-col border-t border-ash/30 pb-1 pt-1 max-lg:hidden lg:flex lg:w-auto lg:flex-row lg:flex-wrap lg:items-center lg:gap-0.5 lg:border-0 lg:p-0">
        @foreach ($navItems as $item)
            <a href="{{ $item['href'] }}"
               @if ($item['active']) aria-current="page" @endif
               @if ($item['external']) target="_blank" rel="noopener" @endif
               @class([
                   'inline-flex min-h-11 shrink-0 items-center px-[11px] py-2 text-[13px] tracking-[0.15em] no-underline',
                   'bg-paper text-ink' => $item['active'],
                   'text-bone hover:underline' => ! $item['active'],
               ])>{{ $item['label'] }}@if ($item['external'])<span aria-hidden="true">&nbsp;↗</span><span class="sr-only"> (abre en otra pestaña)</span>@endif</a>
        @endforeach
        @if (setting('site_brand_word'))
            <span class="ml-2.5 hidden shrink-0 font-fraktur text-[26px] lg:inline" aria-hidden="true">{{ setting('site_brand_word') }}</span>
        @endif
    </nav>
</header>
