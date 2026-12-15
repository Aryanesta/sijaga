@props([
    'minWidth' => 1000,
])

<div {{ $attributes->class(['surgicare-glass-card surgicare-surface flex flex-col flex-1 min-h-0 overflow-hidden rounded-xl shadow-sm !p-0']) }}>
    <div class="flex flex-1 flex-col min-h-0 w-full overflow-x-auto overflow-y-auto">
        <table
            class="surgicare-dynamic-table w-full"
            style="min-width: {{ (int) $minWidth }}px"
        >
            @isset($colgroup)
                {{ $colgroup }}
            @endisset
            @isset($head)
                <thead class="surgicare-table-head text-rs-text-secondary">
                    {{ $head }}
                </thead>
            @endisset
            @isset($body)
                {{ $body }}
            @else
                {{ $slot }}
            @endisset
        </table>
    </div>
    @isset($footer)
        {{ $footer }}
    @endisset
</div>
