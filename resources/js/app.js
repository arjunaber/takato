import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import intersect from '@alpinejs/intersect';

Alpine.plugin([collapse, intersect]);
window.Alpine = Alpine;
Alpine.start();
