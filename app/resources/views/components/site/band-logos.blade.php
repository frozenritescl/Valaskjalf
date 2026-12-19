@props(['concert', 'size' => 'md'])
@php($logos = $concert->logoUrls())
@if ($logos)
    <div {{ $attributes->class(['flex flex-wrap items-center', 'gap-1.5' => $size === 'sm', 'gap-2.5' => $size !== 'sm']) }}>
        @foreach ($logos as $logo)
            <img src="{{ $logo }}" alt="" loading="lazy" decoding="async"
                 @class([
                     'block w-auto object-contain',
                     'h-5 max-w-[64px]' => $size === 'sm',
                     'h-7 max-w-[96px]' => $size === 'md',
                     'h-12 max-w-[150px] sm:h-14' => $size === 'lg',
                 ])>
        @endforeach
    </div>
@endif
