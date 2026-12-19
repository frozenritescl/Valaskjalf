@props(['post', 'showImage' => true, 'showShopLink' => true])
@php($shop = $post->shop)
<article class="card flex flex-col gap-3 p-4">
    <div class="flex items-center gap-2.5">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-ink font-fraktur text-xl text-bone" aria-hidden="true">{{ $shop->initial() }}</span>
        <div class="flex min-w-0 flex-col">
            <span class="text-ink">{{ $shop->name }}</span>
            <span class="text-xs tracking-[0.1em] text-muted">{{ mb_strtoupper($shop->category->name) }} · {{ $shop->commune->name }}</span>
        </div>
    </div>
    @if ($showImage && $post->imageUrl())
        <img src="{{ $post->imageUrl() }}" alt="Publicación de {{ $shop->name }}" loading="lazy" class="block aspect-[4/3] w-full object-cover">
    @endif
    <p class="m-0 whitespace-pre-line text-[15px]">{{ $post->body }}</p>
    @if ($showShopLink)
        <a href="{{ route('tiendas.show', $shop) }}" class="btn btn-thin self-start">VER TIENDA</a>
    @endif
</article>
