<x-layouts.site :title="setting('concerts_title', 'Conciertos')" :description="setting('concerts_intro').' Próximos conciertos de metal en Chile.'">
    <section class="flex flex-col gap-[22px]">
        <x-site.page-header :title="setting('concerts_title', 'Conciertos')">
            @php
                $summary = match (true) {
                    $total === 0 => '',
                    $total === 1 => 'Hay una fecha anunciada',
                    default => "Hay {$total} fechas anunciadas",
                };
                if ($summary && $lastDate) {
                    $summary .= ' hasta '.\Illuminate\Support\Carbon::parse($lastDate)->locale('es')->translatedFormat('F \\d\\e Y');
                }
            @endphp
            <p class="m-0 max-w-[680px]">{{ setting('concerts_intro') }} {{ $summary ? $summary.'.' : '' }}</p>
        </x-site.page-header>

        @if ($total > 0 && ($months->count() > 1 || $cities->count() > 1))
            {{-- Plain GET form: works without JavaScript; the selects submit themselves when JS is on. --}}
            <form method="GET" action="{{ route('conciertos.index') }}" class="grid grid-cols-1 items-end gap-3 sm:grid-cols-[1fr_1fr_auto]" aria-label="Filtrar conciertos">
                <div class="flex flex-col gap-2">
                    <label for="filtro-mes" class="field-label">MES</label>
                    <select id="filtro-mes" name="mes" class="field" onchange="this.form.requestSubmit()">
                        <option value="">Todos los meses</option>
                        @foreach ($months as $value => $label)
                            <option value="{{ $value }}" @selected($month === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="filtro-ciudad" class="field-label">CIUDAD</label>
                    <select id="filtro-ciudad" name="ciudad" class="field" onchange="this.form.requestSubmit()">
                        <option value="">Todas las ciudades</option>
                        @foreach ($cities as $value)
                            <option value="{{ $value }}" @selected($city === $value)>{{ $value }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2.5">
                    <noscript><button type="submit" class="btn btn-solid">FILTRAR</button></noscript>
                    @if ($month || $city)
                        <a href="{{ route('conciertos.index') }}" class="btn btn-thin">LIMPIAR</a>
                    @endif
                </div>
            </form>
            @if ($month || $city)
                <p class="m-0 text-sm text-muted" role="status">{{ $concerts->total() === 1 ? '1 fecha' : $concerts->total().' fechas' }} con este filtro.</p>
            @endif
        @endif

        @if ($concerts->isNotEmpty())
            <div class="flex flex-col border-t-2 border-ink">
                @foreach ($concerts as $concert)
                    <x-site.concert-row :concert="$concert" />
                @endforeach
            </div>
            {{ $concerts->onEachSide(1)->links('components.site.pagination') }}
        @else
            <p class="empty-state">No hay conciertos anunciados por ahora. Vuelve pronto.</p>
        @endif
    </section>
</x-layouts.site>
