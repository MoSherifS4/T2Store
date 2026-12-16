import Alpine from 'alpinejs';
import { registerBagStore } from './stores/bag';
import collection from './components/collection';
import productDetail from './components/product-detail';
import bag from './components/bag';

window.Alpine = Alpine;

registerBagStore(Alpine);
Alpine.data('collection', collection);
Alpine.data('productDetail', productDetail);
Alpine.data('bag', bag);

Alpine.start();
