<?php # [BlazeVersion]:{v3} ?>
<div
    x-data="{
        toasts: [],
        last: '',
        lastAt: 0,
        read(payload) {
            if (! payload) return '';
            if (typeof payload === 'string') return payload;
            if (Array.isArray(payload)) return this.read(payload[0]);
            if (payload.message) return payload.message;
            if (payload.detail) return this.read(payload.detail);
            return '';
        },
        push(payload) {
            const message = this.read(payload);
            if (! message) return;
            const now = Date.now();
            if (message === this.last && now - this.lastAt < 400) return;
            this.last = message;
            this.lastAt = now;
            const id = now + Math.random();
            this.toasts.push({ id, message, open: true });
            setTimeout(() => this.close(id), 4500);
        },
        close(id) {
            const toast = this.toasts.find((item) => item.id === id);
            if (! toast || ! toast.open) return;
            toast.open = false;
            setTimeout(() => {
                this.toasts = this.toasts.filter((item) => item.id !== id);
            }, 180);
        },
    }"
    x-init="
        window.addEventListener('portal-toast', (event) => push(event.detail));
        const listen = () => Livewire.on('portal-toast', (payload) => push(payload));
        if (window.Livewire) listen();
        else document.addEventListener('livewire:init', listen, { once: true });
    "
    class="pointer-events-none fixed z-[80] flex w-full max-w-sm flex-col gap-2"
    style="top: 1rem; right: 1rem;"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-x-3 opacity-0"
            x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="pointer-events-auto flex items-start gap-3 rounded-xl bg-ink px-4 py-3 text-sm text-paper shadow-modal"
        >
            <p class="min-w-0 flex-1 leading-snug" x-text="toast.message"></p>
            <button
                type="button"
                class="shrink-0 rounded-md p-0.5 text-paper/70 hover:text-paper"
                @click="close(toast.id)"
                aria-label="<?php echo e(__('Dismiss')); ?>"
            >
                <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M4.3 4.3a1 1 0 0 1 1.4 0L10 8.6l4.3-4.3a1 1 0 1 1 1.4 1.4L11.4 10l4.3 4.3a1 1 0 0 1-1.4 1.4L10 11.4l-4.3 4.3a1 1 0 0 1-1.4-1.4L8.6 10 4.3 5.7a1 1 0 0 1 0-1.4Z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>
    </template>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/toast.blade.php ENDPATH**/ ?>