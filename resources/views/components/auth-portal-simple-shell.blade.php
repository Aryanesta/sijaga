@props([
    'title' => null,
])

<x-guest-layout :wide="true" :portal-background="true">
    <div class="animate-page-enter mx-auto w-full max-w-md px-4 py-10 sm:py-12">
        <div class="auth-portal-simple-card flex flex-col gap-6">
            @if (filled($title))
                <h1 class="auth-portal-title">
                    {{ $title }}
                </h1>
            @endif

            {{ $slot }}
        </div>
    </div>
</x-guest-layout>
