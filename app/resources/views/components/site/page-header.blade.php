@props(['title', 'kicker' => null, 'intro' => null])
<div class="flex flex-col gap-1.5">
    @if ($kicker)
        <p class="m-0 text-sm tracking-[0.4em]">{{ $kicker }}</p>
    @endif
    <h1 class="page-title">{{ $title }}</h1>
    @if ($intro)
        <p class="m-0 max-w-[720px]">{{ $intro }}</p>
    @endif
    {{ $slot }}
</div>
