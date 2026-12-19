@props(['title' => null, 'description' => null, 'image' => null])
@php
    $pageTitle = $title ? $title.' · Frozen Rites' : 'Frozen Rites · '.ucfirst(mb_strtolower(setting('site_tagline', 'Ritual diario')));
    $pageDescription = $description ?: setting('meta_description');
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:site_name" content="Frozen Rites">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_CL">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    @if ($image)
        <meta property="og:image" content="{{ $image }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    <meta name="theme-color" content="#3c3b39">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    @stack('head')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body>
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-10 focus:bg-bone focus:px-4 focus:py-2 focus:text-ink">Saltar al contenido</a>

    <div class="min-h-[100dvh] box-border sm:px-3.5 sm:py-5">
        <div class="sheet fr-frame mx-auto min-h-[100dvh] max-w-[1180px] px-3 pb-7 pt-3 sm:min-h-0 sm:px-[26px] sm:pt-[22px]">
            <x-site.header />

            <main id="contenido" class="px-0.5 pb-3 pt-6 sm:px-1.5 sm:pt-7">
                {{ $slot }}
            </main>

            <x-site.footer />
        </div>
    </div>

    <x-site.snow />
    <x-site.analytics />

    @livewireScripts
</body>
</html>
