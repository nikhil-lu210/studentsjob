<?php # [BlazeVersion]:{v3} ?>
<div
    x-data="{
        toasts: [],
        timers: {},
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
            this.toasts.push({ id, message, open: true, seconds: 4, paused: false });
            this.timers[id] = setInterval(() => this.tick(id), 1000);
        },
        tick(id) {
            const toast = this.toasts.find((item) => item.id === id);
            if (! toast || toast.paused || ! toast.open) return;
            toast.seconds -= 1;
            if (toast.seconds <= 0) this.close(id);
        },
        pause(id) {
            const toast = this.toasts.find((item) => item.id === id);
            if (! toast || toast.paused) return;
            toast.paused = true;
            clearInterval(this.timers[id]);
        },
        close(id) {
            clearInterval(this.timers[id]);
            delete this.timers[id];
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
    class="pointer-events-none fixed z-[80] flex w-full max-w-sm flex-col gap-3"
    style="top: 4.75rem; right: 1.25rem;"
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
            @click="pause(toast.id)"
            class="pointer-events-auto overflow-hidden rounded-2xl border border-hairline bg-paper shadow-card"
        >
            <div class="flex items-start gap-3 px-4 pt-4">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-ink text-paper">
                    <svg class="h-3 w-3" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.2 7.2a1 1 0 0 1-1.4 0L3.3 9.1a1 1 0 1 1 1.4-1.4l4.1 4.1 6.5-6.5a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                    </svg>
                </span>
                <p class="min-w-0 flex-1 text-sm font-semibold leading-snug text-ink" x-text="toast.message"></p>
                <button
                    type="button"
                    class="shrink-0 rounded-md p-0.5 text-muted hover:text-ink"
                    @click.stop="close(toast.id)"
                    aria-label="<?php echo e(__('Dismiss')); ?>"
                >
                    <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M4.3 4.3a1 1 0 0 1 1.4 0L10 8.6l4.3-4.3a1 1 0 1 1 1.4 1.4L11.4 10l4.3 4.3a1 1 0 0 1-1.4 1.4L10 11.4l-4.3 4.3a1 1 0 0 1-1.4-1.4L8.6 10 4.3 5.7a1 1 0 0 1 0-1.4Z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
            <p class="px-4 pb-4 pt-2 text-xs leading-relaxed text-muted">
                <span x-show="! toast.paused">
                    <?php echo e(__('This message will close in')); ?>

                    <span x-text="toast.seconds"></span>
                    <span x-text="toast.seconds === 1 ? '<?php echo e(__('second')); ?>' : '<?php echo e(__('seconds')); ?>'"></span>.
                    <span class="text-ink underline underline-offset-2"><?php echo e(__('Click to stop.')); ?></span>
                </span>
                <span x-show="toast.paused"><?php echo e(__('Stays open until you close it.')); ?></span>
            </p>
            <div class="bg-subtle" style="height: 3px">
                <div
                    class="h-full bg-ink"
                    :style="'width:' + (toast.seconds / 4 * 100) + '%; transition: width 1s linear'"
                ></div>
            </div>
        </div>
    </template>
</div>
<?php /**PATH C:\laragon\www\studentsjob\resources\views/components/portal/toast.blade.php ENDPATH**/ ?>