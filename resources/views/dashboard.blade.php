<x-launcher-layout portal>
    <div class="animate-page-enter flex flex-col gap-8 lg:flex-row lg:items-start lg:gap-8">
        <div class="flex min-w-0 flex-1 flex-col">
            <div class="mb-6 flex justify-center">
                <img
                    src="{{ asset('images/kemenkes-rs-ngoeerah-logo.png') }}"
                    alt="Kemenkes RS Ngoerah"
                    width="80"
                    height="80"
                    class="h-[4.5rem] w-[4.5rem] sm:h-20 sm:w-20 object-contain"
                    decoding="async"
                />
            </div>

            <div @class([
                'grid gap-4 sm:gap-6',
                count($applications) === 1
                    ? 'grid-cols-1 max-w-xs'
                    : 'grid-cols-2 xl:grid-cols-4',
            ])>
                @foreach ($applications as $application)
                    <x-portal-module-card
                        :href="route($application['route'])"
                        :label="$application['label']"
                        :icon="$application['icon']"
                    />
                @endforeach
            </div>
        </div>

        <x-portal-profile-panel class="lg:sticky lg:top-6 xl:top-8 self-start" />
    </div>
</x-launcher-layout>
