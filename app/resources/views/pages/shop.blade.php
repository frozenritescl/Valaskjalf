<x-layouts.site :title="$shop->name" :description="$shop->tagline ?: $shop->name.', '.$shop->category->name.' en '.$shop->commune->name.'. Parte de la comunidad Frozen Rites.'" :image="$shop->logoUrl()">
    <section class="flex flex-col gap-[22px]">
        <a href="{{ route('comunidad') }}" class="link-arrow self-start">← VOLVER AL DIRECTORIO</a>

        <div class="on-dark relative flex flex-wrap items-center gap-7 bg-ink-2 px-5 py-12 text-bone shadow-[4px_4px_0_var(--color-drop)] sm:px-8">
            <div class="tape -top-3 left-[50px] -rotate-[5deg]"></div>
            @if ($shop->logoUrl())
                <img src="{{ $shop->logoUrl() }}" alt="Logo de {{ $shop->name }}" class="size-[126px] shrink-0 rounded-full border-2 border-bone object-cover">
            @else
                <div class="flex size-[126px] shrink-0 items-center justify-center rounded-full border-2 border-bone font-fraktur text-[64px]" aria-hidden="true">{{ $shop->initial() }}</div>
            @endif
            <div class="flex min-w-0 flex-[1_1_300px] flex-col gap-2">
                <h1 class="m-0 font-fraktur text-[clamp(40px,7vw,58px)] font-normal leading-none">{{ $shop->name }}</h1>
                <p class="m-0 tracking-[0.2em] text-bone-2">{{ mb_strtoupper($shop->category->name) }} · {{ mb_strtoupper($shop->commune->name) }}</p>
                @if ($shop->tagline)
                    <p class="m-0 text-bone-2">{{ $shop->tagline }}</p>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap gap-7">
            <div class="flex min-w-0 flex-[2_1_460px] flex-col gap-3.5">
                @if ($shop->description)
                    <p class="m-0 whitespace-pre-line">{{ $shop->description }}</p>
                @endif
                <x-site.tag>SUS PUBLICACIONES</x-site.tag>
                @forelse ($posts as $post)
                    <article class="card flex flex-col gap-2.5 p-4">
                        @if ($post->imageUrl())
                            <img src="{{ $post->imageUrl() }}" alt="Publicación de {{ $shop->name }}" loading="lazy" class="block max-h-[420px] w-full object-cover">
                        @endif
                        <p class="m-0 whitespace-pre-line text-[15px]">{{ $post->body }}</p>
                        <span class="text-[13px] text-muted">{{ $post->published_at?->format('d/m/Y') }} · compartido también en @frozenrites</span>
                    </article>
                @empty
                    <p class="empty-state">Esta tienda todavía no tiene publicaciones.</p>
                @endforelse
                {{ $posts->links('components.site.pagination') }}
            </div>

            @php
                $details = array_filter([
                    'Comuna' => e($shop->commune->name),
                    'Dirección' => $shop->address ? e($shop->address) : null,
                    'Horario' => $shop->opening_hours ? e($shop->opening_hours) : null,
                    'Instagram' => $shop->instagramUrl() ? '<a href="'.e($shop->instagramUrl()).'" target="_blank" rel="noopener">@'.e(ltrim($shop->instagram, '@ ')).'</a>' : null,
                    'WhatsApp' => $shop->whatsappUrl() ? '<a href="'.e($shop->whatsappUrl()).'" target="_blank" rel="noopener">'.e($shop->whatsapp).'</a>' : null,
                ]);
            @endphp
            <aside class="flex min-w-0 flex-[1_1_260px] flex-col gap-2 self-start border border-body p-[18px] text-[15px]">
                <x-site.tag>DATOS</x-site.tag>
                @foreach ($details as $label => $html)
                    <p class="m-0">{{ $label }}: {!! $html !!}</p>
                @endforeach
            </aside>
        </div>
    </section>
</x-layouts.site>
