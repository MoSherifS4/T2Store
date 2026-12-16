import { request } from '../lib/http';

/**
 * Bag page. Every change is sent to the server, which answers with the whole
 * recalculated bag (totals already formatted). The page never does money math.
 */
export default (config) => ({
    summary: config.summary,
    governorate: config.summary.governorate ?? '',
    payment: config.summary.payment_method,
    code: '',
    feedback: null,
    busy: false,
    error: false,

    get hasLines() {
        return this.summary.lines.length > 0;
    },

    line(key) {
        return this.summary.lines.find((l) => l.key === key);
    },

    has(key) {
        return Boolean(this.line(key));
    },

    quantity(key) {
        return this.line(key)?.quantity ?? 0;
    },

    lineTotal(key) {
        return this.line(key)?.line_total_formatted ?? '';
    },

    itemUrl(key) {
        return config.routes.item.replace('__KEY__', encodeURIComponent(key));
    },

    async send(url, method, body) {
        this.busy = true;
        this.error = false;
        try {
            const result = await request(url, { method, body });
            this.apply(result.data);
            return result;
        } catch (e) {
            if (e.status === 404 || e.status === 419) {
                // The line or the session no longer exists: show the real bag.
                window.location.reload();
            }
            throw e;
        } finally {
            this.busy = false;
        }
    },

    apply(data) {
        this.summary = data;
        this.governorate = data.governorate ?? '';
        this.payment = data.payment_method;
        this.$store.bag.setCount(data.count);
    },

    async changeQuantity(key, delta) {
        const next = this.quantity(key) + delta;
        if (next < 1) return;
        await this.send(this.itemUrl(key), 'PATCH', { quantity: next }).catch(() => (this.error = true));
    },

    async remove(key) {
        await this.send(this.itemUrl(key), 'DELETE').catch(() => (this.error = true));
    },

    async saveGovernorate() {
        await this.send(config.routes.preferences, 'PATCH', { governorate: this.governorate || null }).catch(
            () => (this.error = true),
        );
    },

    async savePayment() {
        await this.send(config.routes.preferences, 'PATCH', { payment: this.payment }).catch(() => (this.error = true));
    },

    async applyDiscount() {
        try {
            await this.send(config.routes.discount, 'POST', { code: this.code });
            this.feedback = { type: 'success', message: config.messages.applied };
        } catch (e) {
            if (e.status === 422) {
                this.feedback = { type: 'error', message: config.messages.invalid };
            } else {
                this.error = true;
            }
        }
    },

    async removeDiscount() {
        try {
            await this.send(config.routes.discount, 'DELETE');
            this.code = '';
            this.feedback = null;
        } catch {
            this.error = true;
        }
    },
});
