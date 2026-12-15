@props([
    'itemId',
    'label',
])

<li class="rounded-xl border border-surgicare-brand-light/25 bg-white/80 px-3 py-2.5">
    <label
        class="flex w-full cursor-pointer items-start gap-3 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-80"
    >
        <input
            type="checkbox"
            class="mt-0.5 h-5 w-5 shrink-0 rounded border-surgicare-brand-light/40 text-surgicare-brand-mid focus:ring-surgicare-brand-mid/40"
            :checked="isChecked(@js($itemId))"
            :disabled="locked || readOnly"
            @change="toggle(@js($itemId), $event)"
        />
        <span class="text-sm text-rs-text-primary">{{ $label }}</span>
    </label>
</li>
