@php
    $flashToasts = [];

    if (session('success')) {
        $flashToasts[] = ['type' => 'success', 'text' => session('success')];
    }

    if (session('error') && ! $errors->any()) {
        $flashToasts[] = ['type' => 'error', 'text' => session('error')];
    }

    if ($errors->has('conflict')) {
        $flashToasts[] = ['type' => 'warning', 'text' => $errors->first('conflict')];
    }
@endphp

<script>
    window.__spacehubToasts = @json($flashToasts);
</script>

<div
    x-data="toastHost"
    class="pointer-events-none fixed inset-x-0 top-[4.25rem] z-[100] flex flex-col items-stretch gap-3 px-4 sm:items-end sm:px-6 lg:top-20"
    aria-live="polite"
    aria-relevant="additions"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="sh-toast-enter"
            x-transition:enter-start="sh-toast-enter-start"
            x-transition:enter-end="sh-toast-enter-end"
            x-transition:leave="sh-toast-leave"
            x-transition:leave-start="sh-toast-leave-start"
            x-transition:leave-end="sh-toast-leave-end"
            class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl border px-4 py-3.5 shadow-lg ring-1 backdrop-blur-md"
            :class="{
                'border-emerald-200/80 bg-emerald-50/95 text-emerald-950 ring-emerald-900/5': toast.type === 'success',
                'border-red-200/80 bg-red-50/95 text-red-950 ring-red-900/5': toast.type === 'error',
                'border-amber-200/80 bg-amber-50/95 text-amber-950 ring-amber-900/5': toast.type === 'warning',
                'border-slate-200/80 bg-white/95 text-slate-900 ring-slate-900/5': toast.type === 'info',
            }"
            role="alert"
        >
            <span class="mt-0.5 shrink-0" aria-hidden="true">
                <template x-if="toast.type === 'success'">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </template>
                <template x-if="toast.type === 'error'">
                    <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                    </svg>
                </template>
                <template x-if="toast.type === 'warning'">
                    <svg class="h-5 w-5 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                    </svg>
                </template>
                <template x-if="toast.type === 'info'">
                    <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                    </svg>
                </template>
            </span>

            <p class="min-w-0 flex-1 text-sm font-medium leading-snug" x-text="toast.text"></p>

            <button
                type="button"
                class="shrink-0 rounded-md p-1 text-slate-500 transition hover:bg-black/5 hover:text-slate-800"
                @click="dismiss(toast.id)"
                aria-label="Dismiss notification"
            >
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>