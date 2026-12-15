@props([
    'title' => null,
])

<x-guest-layout :wide="true" :portal-background="true">
    <div class="auth-portal-card animate-page-enter">
        <section class="flex flex-col p-8 sm:p-10 lg:w-1/2 lg:p-12 lg:min-h-[640px]">
            <div class="flex max-w-full items-center gap-2.5 self-start sm:gap-3">
                <img
                    src="{{ asset('images/kemenkes-rs-ngoeerah-logo.png') }}"
                    alt="Kemenkes RS Ngoerah"
                    width="56"
                    height="56"
                    class="h-10 w-auto shrink-0 object-contain sm:h-11"
                    decoding="async"
                />
                <p class="min-w-0 text-xs font-semibold leading-snug text-rs-text-primary sm:text-sm">
                    <span class="text-rs-text-secondary/80" aria-hidden="true">|</span>
                    <span class="ml-2">RSUP Prof. dr. I.G.N.G. Ngoerah</span>
                </p>
            </div>

            <div class="flex w-full flex-1 flex-col items-center justify-center gap-6">
                <div class="flex w-full max-w-md flex-col gap-6">
                    @if (filled($title))
                        <h1 class="auth-portal-title">
                            {{ $title }}
                        </h1>
                    @endif

                    {{ $slot }}
                </div>
            </div>
        </section>

        <section class="hidden p-4 lg:flex lg:w-1/2">
            <div class="relative min-h-[320px] flex-1 overflow-hidden rounded-xl">
                <div
                    class="absolute inset-0 bg-cover bg-center"
                    style="background-image: url('https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80');"
                ></div>
                <div class="absolute inset-0 bg-gradient-to-br from-rs-primary/70 via-rs-primary-dark/50 to-rs-accent/60"></div>
            </div>
        </section>
    </div>
</x-guest-layout>
