/**
 * Global demo-bag store: the header badge reads `count`.
 * Pages call `setCount()` with the count returned by the server.
 */
export function registerBagStore(Alpine) {
    const initial = Number(document.body?.dataset.bagCount ?? 0) || 0;

    Alpine.store('bag', {
        count: initial,
        bump: false,
        setCount(count) {
            const next = Number(count) || 0;
            if (next === this.count) return;
            this.count = next;
            this.bump = false;
            requestAnimationFrame(() => {
                this.bump = true;
                setTimeout(() => (this.bump = false), 500);
            });
        },
    });
}
