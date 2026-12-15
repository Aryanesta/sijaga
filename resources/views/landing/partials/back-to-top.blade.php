<button
    type="button"
    x-show="showBackToTop"
    x-cloak
    @click="scrollToTop()"
    class="fixed bottom-6 right-6 z-40 flex h-12 w-12 items-center justify-center rounded-full bg-white border border-landing-highlight/20 shadow-lg shadow-landing-highlight/10 text-landing-highlight hover:bg-landing-highlight/10 transition"
    aria-label="Kembali ke atas"
>
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
    </svg>
</button>
