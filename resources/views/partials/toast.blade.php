{{-- Toast / Flash Notifications Partial --}}
{{-- Supports: success (green), error (red), info (blue) --}}
{{-- RTL-friendly: positioned top-right (which is top-left visually in RTL) --}}
{{-- Auto-dismiss after 3 seconds --}}

@php
    $toasts = [];
    if (session('success')) {
        $toasts[] = ['type' => 'success', 'message' => session('success')];
    }
    if (session('error')) {
        $toasts[] = ['type' => 'error', 'message' => session('error')];
    }
    if (session('info')) {
        $toasts[] = ['type' => 'info', 'message' => session('info')];
    }
@endphp

@if(count($toasts) > 0)
<div
    x-data="{
        toasts: @js($toasts),
        removeToast(index) {
            this.toasts.splice(index, 1);
        },
        init() {
            setTimeout(() => {
                this.toasts = [];
            }, 3000);
        }
    }"
    class="fixed top-4 start-4 z-[9999] flex flex-col gap-3 max-w-sm w-full pointer-events-none"
    aria-live="polite"
    aria-atomic="true"
    x-cloak
>
    <template x-for="(toast, index) in toasts" :key="index">
        <div
            x-show="toasts.length > 0"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-[-10px]"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-[-10px]"
            :class="{
                'bg-green-50 border-green-400 text-green-800': toast.type === 'success',
                'bg-red-50 border-red-400 text-red-800': toast.type === 'error',
                'bg-blue-50 border-blue-400 text-blue-800': toast.type === 'info'
            }"
            class="flex items-start gap-3 border rounded-sm px-4 py-3 shadow-lg pointer-events-auto"
            role="alert"
        >
            {{-- Icon --}}
            <div class="flex-shrink-0 mt-0.5">
                <template x-if="toast.type === 'success'">
                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </template>
                <template x-if="toast.type === 'info'">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </template>
            </div>

            {{-- Message --}}
            <p class="flex-1 text-sm font-medium leading-relaxed" x-text="toast.message"></p>

            {{-- Close Button --}}
            <button
                @click="removeToast(index)"
                :class="{
                    'text-green-500 hover:text-green-700': toast.type === 'success',
                    'text-red-500 hover:text-red-700': toast.type === 'error',
                    'text-blue-500 hover:text-blue-700': toast.type === 'info'
                }"
                class="flex-shrink-0 focus:outline-none transition-colors duration-150"
                aria-label="إغلاق"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </template>
</div>
@endif
