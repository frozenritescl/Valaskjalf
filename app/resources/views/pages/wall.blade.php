<x-layouts.site :title="setting('wall_title', 'Muro')" :description="setting('wall_intro')">
    <section class="flex flex-col gap-[22px]">
        <x-site.page-header :title="setting('wall_title', 'Muro')" :intro="setting('wall_intro')" />

        @if ($posts->isNotEmpty())
            <div class="grid grid-cols-[repeat(auto-fill,minmax(min(310px,100%),1fr))] gap-5">
                @foreach ($posts as $post)
                    <x-site.post-card :post="$post" />
                @endforeach
            </div>
            {{ $posts->links('components.site.pagination') }}
        @else
            <div class="empty-state flex flex-col items-center gap-3">
                <span>Todavía no hay publicaciones en el muro.</span>
                <a href="{{ route('sumate') }}" class="btn btn-solid">SUMAR MI TIENDA</a>
            </div>
        @endif
    </section>
</x-layouts.site>
