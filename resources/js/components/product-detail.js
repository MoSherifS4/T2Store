import { request } from '../lib/http';

/**
 * Product page: colour (recolours the drawing), front/back view, size,
 * add to demo bag, and copy details for an Instagram message.
 */
export default (config) => ({
    color: config.color,
    view: 'front',
    size: null,
    sizeError: false,
    adding: false,
    added: false,
    addError: false,
    copied: false,
    copyError: false,

    get palette() {
        return config.colors[this.color]?.style ?? '';
    },

    get colorName() {
        return config.colors[this.color]?.name ?? '';
    },

    get colorLabel() {
        return config.colorLabel.replace('__C__', this.colorName);
    },

    selectColor(code) {
        this.color = code;
        this.added = false;
        this.copied = false;
    },

    toggleSize(size) {
        this.size = this.size === size ? null : size;
        if (this.size) this.sizeError = false;
    },

    async add() {
        this.addError = false;

        if (!this.size) {
            this.sizeError = true;
            return;
        }

        this.adding = true;
        try {
            const result = await request(config.endpoint, {
                method: 'POST',
                body: { product_id: config.productId, size: this.size, color: this.color },
            });
            this.$store.bag.setCount(result.data.count);
            this.added = true;
        } catch (e) {
            if (e.status === 422 && e.body?.errors?.size) {
                this.sizeError = true;
            } else {
                this.addError = true;
            }
        } finally {
            this.adding = false;
        }
    },

    detailsText() {
        const c = config.copy;
        return [
            c.header,
            config.name,
            `${c.size}: ${this.size ?? c.notSelected}`,
            `${c.color}: ${this.colorName}`,
            window.location.href,
        ].join('\n');
    },

    async copy() {
        this.copyError = false;
        try {
            if (!navigator.clipboard?.writeText) throw new Error('Clipboard API unavailable');
            await navigator.clipboard.writeText(this.detailsText());
            this.copied = true;
        } catch {
            this.copied = false;
            this.copyError = true;
        }
    },
});
