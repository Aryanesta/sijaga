@props([
    'passwordError' => null,
    'confirmationError' => null,
    'passwordLabel' => 'Kata sandi baru',
    'confirmationLabel' => 'Konfirmasi kata sandi',
    'authPortalFields' => false,
])

@php
    $fieldInputClass = $authPortalFields
        ? 'auth-portal-input pr-11'
        : 'mt-1 w-full rounded-xl border border-rs-border px-3 py-2 pr-11';
    $fieldLabelClass = $authPortalFields
        ? 'auth-portal-label'
        : 'text-sm font-medium text-rs-text-primary';
@endphp

<div
    x-data="{
        password: '',
        passwordConfirmation: '',
        showPassword: false,
        showPasswordConfirmation: false,
        get passwordsMismatch() {
            return this.passwordConfirmation.length > 0 && this.password !== this.passwordConfirmation;
        },
        get passwordsMatch() {
            return this.passwordConfirmation.length > 0 && this.password === this.passwordConfirmation;
        },
    }"
    class="space-y-4"
>
    <div class="space-y-1">
        <label class="{{ $fieldLabelClass }}" for="password">{{ $passwordLabel }}</label>
        <div class="relative">
            <input
                id="password"
                name="password"
                :type="showPassword ? 'text' : 'password'"
                required
                autocomplete="new-password"
                x-model="password"
                class="{{ $fieldInputClass }}"
            />
            <button
                type="button"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-rs-text-secondary hover:text-rs-text-primary"
                @click="showPassword = !showPassword"
                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
            >
                <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="showPassword" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
            </button>
        </div>
        @if($passwordError)
            <x-input-error :messages="$passwordError" class="mt-1" />
        @endif
    </div>

    <div class="space-y-1">
        <label class="{{ $fieldLabelClass }}" for="password_confirmation">{{ $confirmationLabel }}</label>
        <div class="relative">
            <input
                id="password_confirmation"
                name="password_confirmation"
                :type="showPasswordConfirmation ? 'text' : 'password'"
                required
                autocomplete="new-password"
                x-model="passwordConfirmation"
                class="{{ $fieldInputClass }}"
            />
            <button
                type="button"
                class="absolute inset-y-0 right-0 flex items-center pr-3 text-rs-text-secondary hover:text-rs-text-primary"
                @click="showPasswordConfirmation = !showPasswordConfirmation"
                :aria-label="showPasswordConfirmation ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
            >
                <svg x-show="!showPasswordConfirmation" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                <svg x-show="showPasswordConfirmation" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
            </button>
        </div>
        <p x-show="passwordsMismatch" x-cloak class="mt-1 text-xs text-rs-emergency-dark">Konfirmasi kata sandi tidak cocok.</p>
        <p x-show="passwordsMatch" x-cloak class="mt-1 text-xs text-emerald-700">Kata sandi cocok.</p>
        @if($confirmationError)
            <x-input-error :messages="$confirmationError" class="mt-1" />
        @endif
    </div>
</div>
