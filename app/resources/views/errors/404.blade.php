<x-layouts.site title="No encontrado">
    <section class="flex flex-col items-start gap-5 py-10">
        <span class="stamp px-6 py-2">
            <span class="text-xs tracking-[0.45em]">ERROR</span>
            <span class="font-fell text-[72px] leading-none">404</span>
        </span>
        <h1 class="page-title">Esto se perdió en la niebla</h1>
        <p class="m-0 max-w-[560px]">La página que buscas no existe o ya no está. Puede que el concierto ya haya pasado o que la tienda haya cambiado de dirección.</p>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('home') }}" class="btn btn-solid">VOLVER AL INICIO</a>
            <a href="{{ route('conciertos.index') }}" class="btn btn-outline">VER CONCIERTOS</a>
        </div>
    </section>
</x-layouts.site>
