{{-- Prev/next arrows for an hScroll() row (wide screens only; phones swipe). --}}
<button type="button" x-show="canPrev" x-cloak @click="move(-1)" aria-label="{{ __('messages.ui.previous') }}"
        class="hidden lg:inline-flex absolute z-10 start-1 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-paper/95 text-ink shadow-md items-center justify-center hover:bg-ink hover:text-paper transition">
    <svg class="w-5 h-5 ltr:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
</button>
<button type="button" x-show="canNext" x-cloak @click="move(1)" aria-label="{{ __('messages.ui.next') }}"
        class="hidden lg:inline-flex absolute z-10 end-1 top-1/2 -translate-y-1/2 w-10 h-10 rounded-full bg-paper/95 text-ink shadow-md items-center justify-center hover:bg-ink hover:text-paper transition">
    <svg class="w-5 h-5 ltr:rotate-180" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 5l-7 7 7 7"/></svg>
</button>
