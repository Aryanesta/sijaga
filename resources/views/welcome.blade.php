<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth landing-html">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Rumah Sakit') }} - Ekosistem Digital Pelayanan Bedah &amp; Keperawatan</title>

    <x-favicon />

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800,900&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body
    class="landing-page font-sans antialiased bg-landing-canvas text-landing-brand selection:bg-landing-brand selection:text-white relative min-h-screen overflow-x-hidden"
    x-data="landingPage()"
    x-init="init()"
    @scroll.window.passive="onScroll()"
>
    <x-landing-portal-ambient />

    <div class="relative z-10 flex min-h-screen flex-col">
        @include('landing.partials.header')

        <main class="flex-1">
            @include('landing.partials.hero')
            @include('landing.partials.features-dna')
            @include('landing.partials.care-path')
            @include('landing.partials.total-care')
        </main>

        @include('landing.partials.footer')
        @include('landing.partials.back-to-top')
    </div>
</body>
</html>
