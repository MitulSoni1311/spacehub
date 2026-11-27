const TOAST_DURATION_MS = 5500;

function scheduleDismiss(host, id) {
    window.setTimeout(() => host.dismiss(id), TOAST_DURATION_MS);
}

document.addEventListener('alpine:init', () => {
    Alpine.data('toastHost', () => ({
        toasts: [],

        init() {
            const initial = window.__spacehubToasts;

            if (! Array.isArray(initial)) {
                return;
            }

            for (const message of initial) {
                if (message?.text) {
                    this.push(message.type ?? 'info', message.text);
                }
            }
        },

        push(type, text) {
            const id = `${Date.now()}-${Math.random().toString(36).slice(2, 9)}`;

            this.toasts.push({
                id,
                type,
                text,
                visible: true,
            });

            scheduleDismiss(this, id);
        },

        dismiss(id) {
            const toast = this.toasts.find((item) => item.id === id);

            if (toast) {
                toast.visible = false;
            }

            window.setTimeout(() => {
                this.toasts = this.toasts.filter((item) => item.id !== id);
            }, 280);
        },
    }));
});