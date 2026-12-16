import { request } from '../lib/http';

const STORAGE_KEY = 't2.filters';
const DEFAULT_FILTERS = Object.freeze({
    query: '',
    category: 'all',
    size: 'all',
    color: 'all',
    price: 'all',
    availability: 'all',
});

function loadFilters() {
    try {
        const saved = JSON.parse(sessionStorage.getItem(STORAGE_KEY) || 'null');
        if (saved && typeof saved === 'object') {
            return { ...DEFAULT_FILTERS, ...pick(saved) };
        }
    } catch {
        /* storage unavailable: fall back to defaults */
    }
    return { ...DEFAULT_FILTERS };
}

function saveFilters(filters) {
    try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(filters));
    } catch {
        /* ignore */
    }
}

function pick(obj) {
    return Object.fromEntries(
        Object.keys(DEFAULT_FILTERS)
            .filter((k) => typeof obj[k] === 'string')
            .map((k) => [k, obj[k]]),
    );
}

/**
 * Collection page. Filtering, search and sorting run on the server
 * (GET /api/products); the page only shows/hides and orders the cards
 * that Blade already rendered.
 */
export default (config) => ({
    filters: loadFilters(),
    sort: 'default',
    panelOpen: false,
    visibleIds: [...config.ids],
    loading: false,
    error: false,
    controller: null,

    init() {
        if (this.isFiltered) {
            this.refresh();
        }
    },

    get isFiltered() {
        return Object.keys(DEFAULT_FILTERS).some((k) => this.filters[k] !== DEFAULT_FILTERS[k]);
    },

    get countText() {
        const n = new Intl.NumberFormat(config.locale).format(this.visibleIds.length);
        return config.countTemplate.replace('__N__', n);
    },

    isVisible(id) {
        return this.visibleIds.includes(id);
    },

    orderOf(id) {
        const index = this.visibleIds.indexOf(id);
        return index === -1 ? 999 : index;
    },

    setCategory(code) {
        this.filters.category = code;
        this.refresh();
    },

    clearAll() {
        this.filters = { ...DEFAULT_FILTERS };
        this.sort = 'default';
        this.refresh();
    },

    async refresh() {
        saveFilters(this.filters);

        this.controller?.abort();
        this.controller = new AbortController();

        const params = new URLSearchParams({
            q: this.filters.query.trim(),
            category: this.filters.category,
            size: this.filters.size,
            color: this.filters.color,
            price: this.filters.price,
            availability: this.filters.availability,
            sort: this.sort,
            per_page: String(config.perPage),
        });

        this.loading = true;
        try {
            const result = await request(`${config.endpoint}?${params}`, { signal: this.controller.signal });
            this.visibleIds = result.data.map((p) => p.id);
            this.error = false;
            this.loading = false;
        } catch (e) {
            if (e.name === 'AbortError') return;
            this.error = true;
            this.loading = false;
            if (e.status === 422) {
                // Stale or invalid saved filters: start clean.
                this.filters = { ...DEFAULT_FILTERS };
                saveFilters(this.filters);
            }
        }
    },
});
